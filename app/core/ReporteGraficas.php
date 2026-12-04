<?php
declare(strict_types=1);

/**
 * Genera las gráficas del reporte mensual reutilizando el módulo Python.
 *
 * El script `python/graficas_admin.py` lee la base configurada en `.env` y
 * devuelve las tres gráficas en base64. Aquí solo se ejecuta el proceso, se
 * valida la respuesta y se guarda una copia temporal para no repetir el
 * trabajo en cada visita al panel.
 */
final class ReporteGraficas
{
    private const SEGUNDOS_CACHE = 60;
    private const CLAVES = ['dias', 'productos', 'estados'];

    /**
     * @return array<string, string> Claves dias, productos y estados.
     */
    public static function generar(string $mes): array
    {
        if (!preg_match('/^\d{4}-\d{2}$/', $mes)) {
            return [];
        }

        $cache = self::rutaCache($mes);
        if ($cache !== null) {
            $guardadas = self::leerCache($cache);
            if ($guardadas !== []) {
                return $guardadas;
            }
        }

        $graficas = self::ejecutar($mes);
        if ($graficas !== [] && $cache !== null) {
            self::guardarCache($cache, $graficas);
        }

        return $graficas;
    }

    /**
     * @return array<string, string>
     */
    private static function ejecutar(string $mes): array
    {
        if (!function_exists('proc_open')) {
            error_log('ReporteGraficas: proc_open no disponible');
            return [];
        }

        $python = self::python();
        $script = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'python'
            . DIRECTORY_SEPARATOR . 'graficas_admin.py';
        
        error_log("ReporteGraficas: python=$python, script=$script");
        
        if ($python === null || !is_file($script)) {
            error_log("ReporteGraficas: python o script no encontrados: python=$python, script existe=" . (is_file($script) ? 'si' : 'no'));
            return [];
        }

        $descriptores = [
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];
        $tuberias = [];
        $proceso = @proc_open([$python, $script, '--mes', $mes], $descriptores, $tuberias);
        if (!is_resource($proceso)) {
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
                $error .= "\nSe agotó el tiempo de espera de las gráficas.";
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
                error_log('ReporteGraficas: ' . trim($error));
            }
            return [];
        }

        $datos = json_decode($salida, true);
        if (!is_array($datos) || !isset($datos['graficas']) || !is_array($datos['graficas'])) {
            error_log('ReporteGraficas: respuesta JSON inválida.');
            return [];
        }

        return self::normalizar($datos['graficas']);
    }

    /**
     * @param array<string, mixed> $graficas
     * @return array<string, string>
     */
    private static function normalizar(array $graficas): array
    {
        $limpias = [];
        foreach (self::CLAVES as $clave) {
            $valor = $graficas[$clave] ?? null;
            if (is_string($valor) && $valor !== '' && base64_decode($valor, true) !== false) {
                $limpias[$clave] = $valor;
            }
        }

        return $limpias;
    }

    private static function python(): ?string
    {
        // Primero intenta usar la constante PYTHON_BIN configurada
        if (defined('PYTHON_BIN') && is_string(PYTHON_BIN) && PYTHON_BIN !== '') {
            return PYTHON_BIN;
        }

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

        return PHP_OS_FAMILY === 'Windows' ? 'python' : 'python3';
    }

    private static function rutaCache(string $mes): ?string
    {
        $base = sys_get_temp_dir();
        if (!is_string($base) || $base === '') {
            return null;
        }

        return rtrim($base, '/\\') . DIRECTORY_SEPARATOR . 'sportvibes-reportes'
            . DIRECTORY_SEPARATOR . $mes . '.json';
    }

    /**
     * @return array<string, string>
     */
    private static function leerCache(string $ruta): array
    {
        if (!is_file($ruta)) {
            return [];
        }

        $edad = time() - (int) filemtime($ruta);
        if ($edad < 0 || $edad > self::SEGUNDOS_CACHE) {
            return [];
        }

        $contenido = @file_get_contents($ruta);
        if (!is_string($contenido) || $contenido === '') {
            return [];
        }

        $datos = json_decode($contenido, true);
        if (!is_array($datos)) {
            return [];
        }

        return self::normalizar($datos);
    }

    /**
     * @param array<string, string> $graficas
     */
    private static function guardarCache(string $ruta, array $graficas): void
    {
        $directorio = dirname($ruta);
        if (!is_dir($directorio)
            && !@mkdir($directorio, 0775, true)
            && !is_dir($directorio)
        ) {
            return;
        }

        $temporal = $ruta . '.' . bin2hex(random_bytes(4)) . '.tmp';
        if (@file_put_contents($temporal, json_encode($graficas)) === false) {
            return;
        }
        if (!@rename($temporal, $ruta)) {
            @unlink($temporal);
        }
    }
}
