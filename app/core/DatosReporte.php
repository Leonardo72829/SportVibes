<?php
declare(strict_types=1);

/**
 * Datos del reporte mensual para las gráficas del panel.
 *
 * Ejecuta `python/graficas_datos.py`, que consulta la base configurada en
 * `.env` (SQLite en desarrollo, MySQL en el VPS) y devuelve un JSON con los
 * ingresos por día, el top 5 de productos y los pedidos por estado.
 *
 * La vista `app/views/v2/reportes_completo.php` dibuja las tres gráficas con
 * estos datos, así que aquí solo se valida y se normaliza la respuesta.
 */
final class DatosReporte
{
    private const SEGUNDOS_CACHE = 60;

    /**
     * @return array{
     *   mes: string,
     *   datos: array{
     *     dias: array{total: float, valores: array<int, float>, pico: ?array{dia: int, monto: float}, dias_en_mes: int},
     *     productos: list<array{nombre: string, unidades: int}>,
     *     estados: list<array{estado: string, etiqueta: string, count: int, color: string}>
     *   }
     * }|array{}
     */
    public static function obtener(string $mes): array
    {
        if (!preg_match('/^(\d{4})-(\d{2})$/', $mes, $partes)) {
            return [];
        }

        $anio = (int) $partes[1];
        $numeroMes = (int) $partes[2];
        if (!checkdate($numeroMes, 1, $anio)) {
            return [];
        }

        // Se guarda una copia de 60 segundos para no lanzar Python en cada
        // recarga del panel; el reporte de gráficas PNG usa la misma idea.
        $cache = self::rutaCache($mes);
        $guardado = $cache === null ? null : self::leerCache($cache);
        if ($guardado !== null) {
            return self::normalizar($guardado, $mes);
        }

        $datos = self::ejecutar($mes);
        if ($datos === []) {
            return [];
        }

        if ($cache !== null) {
            self::guardarCache($cache, $datos);
        }

        return self::normalizar($datos, $mes);
    }

    /**
     * @return array<string, mixed>|array{}
     */
    private static function ejecutar(string $mes): array
    {
        if (!function_exists('proc_open')) {
            error_log('DatosReporte: proc_open no disponible.');
            return [];
        }

        $python = self::python();
        $script = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'python'
            . DIRECTORY_SEPARATOR . 'graficas_datos.py';

        if ($python === null || !is_file($script)) {
            error_log('DatosReporte: no se encontró Python o el script graficas_datos.py.');
            return [];
        }

        $descriptores = [
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];
        $tuberias = [];
        $proceso = @proc_open([$python, $script, '--mes', $mes], $descriptores, $tuberias);
        if (!is_resource($proceso)) {
            error_log('DatosReporte: no se pudo iniciar el proceso de Python.');
            return [];
        }

        stream_set_blocking($tuberias[1], false);
        stream_set_blocking($tuberias[2], false);

        $salida = '';
        $error = '';
        $inicio = microtime(true);
        while (true) {
            $salida .= (string) stream_get_contents($tuberias[1]);
            $error .= (string) stream_get_contents($tuberias[2]);

            $estado = proc_get_status($proceso);
            if (!$estado['running']) {
                break;
            }
            if (microtime(true) - $inicio > 20) {
                proc_terminate($proceso);
                $error .= "\nSe agotó el tiempo de espera de los datos.";
                break;
            }
            usleep(20000);
        }

        $salida .= (string) stream_get_contents($tuberias[1]);
        $error .= (string) stream_get_contents($tuberias[2]);
        fclose($tuberias[1]);
        fclose($tuberias[2]);
        $codigo = proc_close($proceso);

        if ($codigo !== 0 || $salida === '') {
            if ($error !== '') {
                error_log('DatosReporte: ' . trim($error));
            }
            return [];
        }

        // El script imprime UTF-8; se descartan bytes inválidos si el entorno
        // cambia la codificación de la consola.
        if (function_exists('mb_convert_encoding')) {
            $salida = mb_convert_encoding($salida, 'UTF-8', 'UTF-8');
        }

        $datos = json_decode($salida, true);
        if (!is_array($datos) || !is_array($datos['datos'] ?? null)) {
            error_log('DatosReporte: respuesta JSON inválida.');
            return [];
        }

        return $datos;
    }

    /**
     * Asegura la forma y los tipos que consume la vista.
     *
     * @param array<string, mixed> $datos
     * @return array{mes: string, datos: array{dias: array{total: float, valores: array<int, float>, pico: ?array{dia: int, monto: float}, dias_en_mes: int}, productos: list<array{nombre: string, unidades: int}>, estados: list<array{estado: string, etiqueta: string, count: int, color: string}>}}
     */
    private static function normalizar(array $datos, string $mes): array
    {
        $dias = is_array($datos['datos']['dias'] ?? null) ? $datos['datos']['dias'] : [];

        $valores = [];
        if (is_array($dias['valores'] ?? null)) {
            foreach ($dias['valores'] as $dia => $monto) {
                $numero = (int) $dia;
                if ($numero >= 1 && $numero <= 31) {
                    $valores[$numero] = round((float) $monto, 2);
                }
            }
            ksort($valores);
        }

        $pico = null;
        if (is_array($dias['pico'] ?? null) && isset($dias['pico']['dia'])) {
            $pico = [
                'dia' => (int) $dias['pico']['dia'],
                'monto' => round((float) ($dias['pico']['monto'] ?? 0), 2),
            ];
        }

        $productos = [];
        foreach (is_array($datos['datos']['productos'] ?? null) ? $datos['datos']['productos'] : [] as $producto) {
            if (!is_array($producto) || !isset($producto['nombre'])) {
                continue;
            }
            $productos[] = [
                'nombre' => (string) $producto['nombre'],
                'unidades' => (int) ($producto['unidades'] ?? 0),
            ];
        }

        $estados = [];
        foreach (is_array($datos['datos']['estados'] ?? null) ? $datos['datos']['estados'] : [] as $estado) {
            if (!is_array($estado) || !isset($estado['estado'])) {
                continue;
            }
            $nombre = (string) $estado['estado'];
            $estados[] = [
                'estado' => $nombre,
                'etiqueta' => (string) ($estado['etiqueta'] ?? ucfirst(str_replace('_', ' ', $nombre))),
                'count' => (int) ($estado['count'] ?? 0),
                'color' => (string) ($estado['color'] ?? 'outline'),
            ];
        }

        return [
            'mes' => $mes,
            'datos' => [
                'dias' => [
                    'total' => round((float) ($dias['total'] ?? array_sum($valores)), 2),
                    'valores' => $valores,
                    'pico' => $pico,
                    'dias_en_mes' => (int) ($dias['dias_en_mes'] ?? date('t', strtotime($mes . '-01'))),
                ],
                'productos' => $productos,
                'estados' => $estados,
            ],
        ];
    }

    /** Ruta del archivo de caché del mes, o null si no se puede usar el temporal. */
    private static function rutaCache(string $mes): ?string
    {
        $base = sys_get_temp_dir();
        if ($base === '') {
            return null;
        }

        $directorio = $base . DIRECTORY_SEPARATOR . 'sportvibes-datos-reporte';
        if (!is_dir($directorio) && !@mkdir($directorio, 0700, true) && !is_dir($directorio)) {
            return null;
        }

        return $directorio . DIRECTORY_SEPARATOR . $mes . '.json';
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function leerCache(string $ruta): ?array
    {
        if (!is_file($ruta)) {
            return null;
        }

        $edad = time() - (int) @filemtime($ruta);
        if ($edad < 0 || $edad > self::SEGUNDOS_CACHE) {
            return null;
        }

        $contenido = @file_get_contents($ruta);
        $datos = is_string($contenido) && $contenido !== '' ? json_decode($contenido, true) : null;

        return is_array($datos) && is_array($datos['datos'] ?? null) ? $datos : null;
    }

    /**
     * @param array<string, mixed> $datos
     */
    private static function guardarCache(string $ruta, array $datos): void
    {
        $json = json_encode($datos, JSON_UNESCAPED_UNICODE);
        if (is_string($json)) {
            @file_put_contents($ruta, $json, LOCK_EX);
        }
    }

    private static function python(): ?string
    {
        // Primero intentar con PYTHON_BIN de config
        if (defined('PYTHON_BIN') && is_string(PYTHON_BIN) && PYTHON_BIN !== '') {
            if (is_file(PYTHON_BIN)) {
                return PYTHON_BIN;
            }
        }

        // Luego intentar con venv local
        $raiz = dirname(__DIR__, 2);
        $candidatos = [
            $raiz . DIRECTORY_SEPARATOR . 'python' . DIRECTORY_SEPARATOR . 'venv'
                . DIRECTORY_SEPARATOR . 'Scripts' . DIRECTORY_SEPARATOR . 'python.exe',
            $raiz . DIRECTORY_SEPARATOR . 'python' . DIRECTORY_SEPARATOR . 'venv'
                . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'python',
        ];
        foreach ($candidatos as $ruta) {
            if (is_file($ruta)) {
                return $ruta;
            }
        }

        // Finalmente intentar con 'python' o 'python3' del PATH
        return PHP_OS_FAMILY === 'Windows' ? 'python' : 'python3';
    }
}
