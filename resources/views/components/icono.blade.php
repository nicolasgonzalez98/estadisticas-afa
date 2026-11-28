@props(['nombre'])

{{--
    UN ÍCONO DE TABLER, EN LÍNEA (✔ Nico, 2026-09-30: «¿no hay una librería más linda?» que los
    emoji de la cronología). Los SVG viven en `resources/svg/tabler/` (MIT, ver el LEEME ahí) y
    los prepara `App\Support\Iconos`.

    Va en línea y no como <img> para que herede `currentColor`: el mismo archivo se tiñe de
    amarillo o de rojo según la tarjeta, sin un SVG por color. Es decorativo (`aria-hidden`):
    quien lo usa escribe al lado qué pasó en texto. Sin archivo, no dibuja nada.
--}}
{!! App\Support\Iconos::svg($nombre, (string) $attributes->get('class')) !!}
