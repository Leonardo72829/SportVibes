<?php
/**
 * Encuadre de la espalda en el estudio 3D (tema v2).
 *
 * Las fotos de espalda vienen del mismo lienzo (750 × 1000) pero la prenda no
 * ocupa siempre el mismo alto: entre el 59,7 % y el 84 %. El frente, en cambio,
 * está normalizado al 84 % en todos los productos, así que al girar la prenda la
 * espalda se veía más chica en algunos equipos. Cada valor escala la cara
 * trasera para que la prenda mida el mismo alto que el frente.
 *
 * Se calculó midiendo la caja opaca de cada archivo
 * (`public/assets/img/v2/espaldas/espalda-<slug>.webp`) y dividiendo 84 entre
 * ese porcentaje. El texto de personalización se contrarresta en el CSS para
 * conservar su tamaño absoluto. Si cambia una foto, se vuelve a medir su caja y
 * se ajusta el valor.
 */
return [
    'america-local' => 1.11,
    'cruz-azul-visitante' => 1.08,
    'liverpool-local' => 1.00,
    'bayern-munich-local' => 1.07,
    'psg-local' => 1.02,
    'inter-local' => 1.06,
    'flamengo-local' => 1.00,
    'aston-villa-local' => 1.04,
    'geng-esports' => 1.41,
    'leviatan-esports' => 1.05,
    'manchester-city-visitante' => 1.21,
    'santos-laguna-local' => 1.06,
    'dortmund-local' => 1.19,
    'stuttgart-local' => 1.09,
    'lens-local' => 1.29,
    'lyon-local' => 1.03,
    'milan-visitante' => 1.24,
    'roma-local' => 1.05,
    'fluminense-local' => 1.02,
    'bahia-local' => 1.04,
    'faze-clan-esports' => 1.11,
    'barcelona-local' => 1.11,
    'betis-local' => 1.00,
    'real-madrid-visitante' => 1.00,
];
