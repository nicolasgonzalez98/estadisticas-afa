@props(['cobertura' => null])

{{--
    SOBRE QUÉ ESTÁ CONTADA UNA LISTA DE GOLEADORES, cuando no llega al total de goles de Argentina
    (en Archivo Quemero hay un test que falla si la lista aparece sin decirlo). La usan `<x-goleadores>`
    (la edición de una copa) y la tabla de /goleadores.

    - `cobertura`: ['goles' => los del marcador, 'conAutor' => los que suma la lista, 'enContra' => los
      en contra a favor]. Null cuando la lista es un recorte (una búsqueda): ahí no se compara.
    - Que falten autores es una advertencia (`is-alerta`); que haya goles en contra, sólo una nota.
      Si la cuenta cierra, no dice nada.
--}}
@php
    $faltan = $cobertura ? max(0, $cobertura['goles'] - $cobertura['conAutor'] - $cobertura['enContra']) : 0;
    $partes = $cobertura ? array_filter([
        $cobertura['enContra'] ? $cobertura['enContra'].' '.($cobertura['enContra'] === 1 ? 'fue' : 'fueron').' en contra' : null,
        $faltan ? 'de '.$faltan.' falta el autor' : null,
    ]) : [];
@endphp
@if ($partes !== [])
    <div class="sa-recuadro__margen">
        <p @class(['sa-footnote', 'is-alerta' => $faltan > 0])>
            La lista suma {{ $cobertura['conAutor'] }} de los {{ $cobertura['goles'] }} goles de Argentina: {{ implode(' y ', $partes) }}.
        </p>
    </div>
@endif
