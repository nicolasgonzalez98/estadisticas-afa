@props(['codigo'])

{{--
    LA BANDERA DE UN PAÍS — o nada, cuando no la tenemos.

    ⭐ Es la costura de las banderas, mismo criterio que `<x-escudo>`: el día que se sume un país
    a `Paises::NOMBRES` sin bajar su SVG, esto no rompe nada — se sigue viendo el nombre del país
    solo, como hasta ahora.

    ⚠️ `aria-hidden` SIEMPRE: es decorativa y el nombre del país va escrito al lado, en texto. Una
    bandera sin su nombre sería adivinar el país por el dibujo — hay banderas parecidas (Rumania y
    Chad, por ejemplo) y este archivo no comunica sólo con un color o un ícono.

    ⚠️ NO es un componente que reemplace `Paises::nombre()`: sólo agrega el dibujo antes. El texto
    lo sigue escribiendo quien la usa.
--}}
@php
    $archivo = App\Support\Banderas::de($codigo);
@endphp

@if ($archivo)
    <img {{ $attributes->merge(['class' => 'sa-bandera']) }} aria-hidden="true"
         src="{{ $archivo }}" alt="" width="20" height="15" loading="lazy">
@endif
