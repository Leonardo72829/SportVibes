# Fuentes de las imágenes de producto

Las 24 playeras y sus 24 espaldas se guardan localmente en `public/assets/img/` y se sirven desde el proyecto; no se enlazan de forma remota. Las carpetas entregadas por el usuario (`Imagenes Sportvibes/` y `Logos sportvibes/`) son solo entradas: no se versionan y el sitio nunca apunta a `referencia/`.

El 2026-11-27 se normalizaron las 18 imágenes entregadas y se conservaron Liverpool, PSG e Inter. El 2026-11-30 el usuario pidió sustituir cuatro frentes y añadir La Liga:

- Flamengo conserva su producto (id 7) pero estrena foto.
- Borussia Dortmund Visitante pasa a **Dortmund Local** (id 13).
- Bayer Leverkusen Local pasa a **Stuttgart Local** (id 14).
- Palmeiras Visitante pasa a **Bahia Local** (id 20).
- Se añaden **Barcelona Local**, **Betis Local** y **Real Madrid Visitante** para La Liga (ids 22–24).

| # | Producto | Liga | Variante | Frente local | Espalda local | Origen entregado |
|---|---|---|---|---|---|---|
| 1 | Camiseta América Local | Liga MX | local | `camiseta-america-local.webp` | `espaldas/espalda-america-local.webp` | `America Local.webp` / `Espalda/America.webp` |
| 2 | Camiseta Cruz Azul Visitante | Liga MX | visitante | `camiseta-cruz-azul-visitante.webp` | `espaldas/espalda-cruz-azul-visitante.webp` | `Cruz Azul visitante.webp` / `Espalda/Cruz Azul.webp` |
| 3 | Camiseta Liverpool Local | Premier League | local | `camiseta-liverpool-local.webp` | `espaldas/espalda-liverpool-local.webp` | FootyLogos / `Espalda/Liverpool.webp` |
| 4 | Camiseta Bayern Múnich Local | Bundesliga | local | `camiseta-bayern-munich-local.webp` | `espaldas/espalda-bayern-munich-local.webp` | `Bayern Munich Local.webp` / `Espalda/Bayern Munich.webp` |
| 5 | Camiseta PSG Local | Ligue 1 | local | `camiseta-psg-local.webp` | `espaldas/espalda-psg-local.webp` | FootyLogos / `Espalda/Psg.webp` |
| 6 | Camiseta Inter de Milán Local | Serie A | local | `camiseta-inter-local.webp` | `espaldas/espalda-inter-local.webp` | FootyLogos / `Espalda/Inter de milan.webp` |
| 7 | Camiseta Flamengo Local | Brasil A | local | `camiseta-flamengo-local.webp` | `espaldas/espalda-flamengo-local.webp` | `Flamengo Local.webp` / `Espalda/Flamengo.webp` |
| 8 | Camiseta Aston Villa Local | Premier League | local | `camiseta-aston-villa-local.webp` | `espaldas/espalda-aston-villa-local.webp` | `Aston Villa Local.webp` / `Espalda/Aston Villa.webp` |
| 9 | Jersey Gen.G Esports | Esports | única | `camiseta-geng-esports.webp` | `espaldas/espalda-geng-esports.webp` | `Geng Esports.webp` / `Espalda/Gen.g.webp` |
| 10 | Jersey Leviatán Esports | Esports | única | `camiseta-leviatan-esports.png` | `espaldas/espalda-leviatan-esports.webp` | `Leviatan Esports.png` / `Espalda/Leviathan.png` |
| 11 | Camiseta Manchester City Visitante | Premier League | visitante | `camiseta-manchester-city-visitante.webp` | `espaldas/espalda-manchester-city-visitante.webp` | `Manchester City Visitante.webp` / `Espalda/Manchester City.webp` |
| 12 | Camiseta Santos Laguna Local | Liga MX | local | `camiseta-santos-laguna-local.webp` | `espaldas/espalda-santos-laguna-local.webp` | `Santos Laguna Local.webp` / `Espalda/Santos Laguna.webp` |
| 13 | Camiseta Borussia Dortmund Local | Bundesliga | local | `camiseta-dortmund-local.webp` | `espaldas/espalda-dortmund-local.webp` | `Dortmund Local.webp` / `Espalda/Dortmund.webp` |
| 14 | Camiseta Stuttgart Local | Bundesliga | local | `camiseta-stuttgart-local.png` | `espaldas/espalda-stuttgart-local.webp` | `Stuttgart Local.png` / `Espalda/Stuttgart.webp` |
| 15 | Camiseta RC Lens Local | Ligue 1 | local | `camiseta-lens-local.png` | `espaldas/espalda-lens-local.webp` | `Lens Local.png` / `Espalda/Lens.webp` |
| 16 | Camiseta Olympique Lyonnais Local | Ligue 1 | local | `camiseta-lyon-local.webp` | `espaldas/espalda-lyon-local.webp` | `Lyon Local.webp` / `Espalda/Lyon.webp` |
| 17 | Camiseta AC Milan Visitante | Serie A | visitante | `camiseta-milan-visitante.webp` | `espaldas/espalda-milan-visitante.webp` | `Milan Visitante.webp` / `Espalda/Milan.webp` |
| 18 | Camiseta AS Roma Local | Serie A | local | `camiseta-roma-local.webp` | `espaldas/espalda-roma-local.webp` | `Roma Local.webp` / `Espalda/Roma.webp` |
| 19 | Camiseta Fluminense Local | Brasil A | local | `camiseta-fluminense-local.webp` | `espaldas/espalda-fluminense-local.webp` | `Fluminense Local.webp` / `Espalda/Fluminense.webp` |
| 20 | Camiseta Bahia Local | Brasil A | local | `camiseta-bahia-local.webp` | `espaldas/espalda-bahia-local.webp` | `Bahia Local.webp` / `Espalda/Bahia.webp` |
| 21 | Jersey Faze Clan | Esports | única | `camiseta-faze-clan-esports.webp` | `espaldas/espalda-faze-clan-esports.webp` | `Faze Clan Esports.webp` / `Espalda/Faze Clan.png` |
| 22 | Camiseta Barcelona Local | La Liga | local | `camiseta-barcelona-local.png` | `espaldas/espalda-barcelona-local.webp` | `Barcelona Local.png` / `Espalda/Barcelona.webp` |
| 23 | Camiseta Betis Local | La Liga | local | `camiseta-betis-local.webp` | `espaldas/espalda-betis-local.webp` | `Betis Local.webp` / `Espalda/Betis.webp` |
| 24 | Camiseta Real Madrid Visitante | La Liga | visitante | `camiseta-real-madrid-visitante.webp` | `espaldas/espalda-real-madrid-visitante.webp` | `Real Madrid Visitante.webp` / `Espalda/Real Madrid.webp` |

## Normalización aplicada

`database/herramientas/normalizar_imagenes.php` solo escribe en `public/assets/img/v2/` y nunca modifica los originales:

- **Frentes:** recorte por canal alfa, centrado en un lienzo transparente de **1000 × 1000** y prenda al 84 % como máximo.
- **Espaldas:** mismo recorte en lienzo de **750 × 1000** (proporción `3 / 4` de `.espalda-v2`), para que nombre y dorsal caigan siempre en la misma zona.
- **Ampliación controlada:** Inter, Liverpool y PSG se escalan con Lanczos3 separable hasta 2×; el archivo `public/assets/img/v2/baja-resolucion.txt` deja constancia de que el proceso no inventa detalle.
- **Formato:** WebP con canal alfa y JPEG/PNG originales conservados en `public/assets/img/`.

## Validación aplicada

- **MIME:** `image/webp` o `image/png`, comprobado con `finfo_file()` antes de copiar.
- **Canal alfa:** confirmado en los 48 archivos de frente y espalda; las copias v2 mantienen transparencia.
- **Esquinas:** las cuatro esquinas de cada imagen original tienen alfa `127` en GD (transparente); el centro de la prenda es opaco.
- **Tamaño visual:** las 24 copias v2 de frente miden 1000 × 1000 y las 24 de espalda, 750 × 1000. El CSS usa `object-fit: contain`, sin estirar ni recortar.

## Logos de liga

Los ocho logos se copiaron sin modificar desde `Logos sportvibes/` a `public/assets/img/ligas/`: `liga-mx.png`, `premier-league.png`, `bundesliga.png`, `ligue-1.png`, `serie-a.png`, `brasil-a.png`, `la-liga.png` y `esports.webp`. `logo_liga_v2()` los resuelve por `slug_v2($nombre)` y cae al texto cuando no hay archivo.

## Ligas de los equipos Esports

Gen.G compite en **LCK** (Corea del Sur); Leviatán compite en **CBLOL/LTA South** (América del Sur); Faze Clan es una organización multijuego y su franquicia de Call of Duty compite en la **Call of Duty League** como FaZe Vegas. En el catálogo de SportVibes los tres se agrupan en la liga comercial **Esports**, con una sola playera cada uno (`productos.variante = 'unica'`) y la insignia **ESPORTS** en la esquina inferior derecha en lugar de LOCAL/VISITANTE.

> Aviso: las imágenes de clubes y equipos pueden estar protegidas por derechos de autor. Se incluyen con fines de demostración académica del proyecto. Para uso comercial, sustitúyelas por imágenes propias o licenciadas y actualiza este archivo.
