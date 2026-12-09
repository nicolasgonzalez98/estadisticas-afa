@props(['team'])

{{--
    LA MARCA DE UN EQUIPO al lado de su nombre. Es la costura, como en Archivo Quemero.

    - Una selección o un combinado lleva la bandera de su país, si el equipo tiene país y tenemos la
      bandera (✔ Nico, 2026-12-09: «poné las banderas de los países»). El país de un combinado es el
      de donde es el combinado («Liga de Valparaíso»: Chile), no el de la cancha.
    - Un club no lleva nada: los escudos de clubes son marcas de cada club y, por ahora, se muestra
      sólo el nombre (dudas §6). Sin elemento, la fila de partido centra el nombre sola
      (`.sa-fixture__equipo:not(:has(> .sa-escudo))`).

    `aria-hidden`: el nombre va escrito al lado.
--}}
@php
    $bandera = in_array($team?->kind, [App\Models\Team::SELECCION, App\Models\Team::COMBINADO], true)
        ? App\Support\Banderas::de($team->country)
        : null;
@endphp

@if ($bandera)
    <img {{ $attributes->merge(['class' => 'sa-escudo is-imagen is-bandera']) }} aria-hidden="true"
         src="{{ $bandera }}" alt="" width="34" height="26" loading="lazy" title="{{ $team->name }}">
@endif
