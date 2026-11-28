@props(['team'])

{{--
    LA MARCA DE UN EQUIPO al lado de su nombre. Es la costura, como en Archivo Quemero.

    - Una selección lleva la bandera de su país (si la tenemos).
    - Un club o un combinado no lleva nada: los escudos de clubes son marcas de cada club y, por
      ahora, se muestra sólo el nombre (dudas §6). Sin elemento, la fila de partido centra el nombre
      sola (`.sa-fixture__equipo:not(:has(> .sa-escudo))`).

    `aria-hidden`: el nombre va escrito al lado.
--}}
@php
    $bandera = ($team?->kind === App\Models\Team::SELECCION) ? App\Support\Banderas::de($team->country) : null;
@endphp

@if ($bandera)
    <img {{ $attributes->merge(['class' => 'sa-escudo is-imagen is-bandera']) }} aria-hidden="true"
         src="{{ $bandera }}" alt="" width="34" height="26" loading="lazy" title="{{ $team->name }}">
@endif
