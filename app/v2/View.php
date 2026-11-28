<?php
declare(strict_types=1);

/**
 * Renderizador del tema v2. Se carga desde config.php solo cuando TEMA_V2=1.
 * Mantiene la firma y el comportamiento de app/core/View.php, pero prefiere la
 * vista de app/views/v2/ cuando existe; si no, usa la original.
 */
final class View
{
    public static function render(string $vista, array $datos = [], string $titulo = ''): void
    {
        extract($datos, EXTR_SKIP);

        $archivoVista = VISTAS_PATH . '/' . str_replace('/', '/', $vista) . '.php';
        $archivoV2 = VISTAS_PATH . '/v2/' . str_replace('/', '/', $vista) . '.php';
        if (is_file($archivoV2)) {
            $archivoVista = $archivoV2;
        }

        ob_start();
        include $archivoVista;
        $contenido = ob_get_clean();

        include VISTAS_PATH . '/layout.php';
    }
}
