@props(['title' => 'Todavía sin datos'])

{{--
    ESTADO VACIO DE PRIMERA CLASE. No es un error: es la mitad del archivo.

    Un estado vacio de este sitio tiene que decir DOS cosas: que falta, y como se podria
    conseguir. Lo segundo es lo que engancha con la Fase 6 (aportes de la comunidad), que
    despues del relevamiento de fuentes subio de prioridad: para el bache de 1931-1989, un
    hincha con el diario de su abuelo vale mas que cualquier scraper.
--}}
<div {{ $attributes->merge(['class' => 'sa-vacio']) }}>
    <p class="sa-vacio__title">{{ $title }}</p>
    <div class="sa-vacio__body">{{ $slot }}</div>
</div>
