@props(['paginator', 'label' => 'partidos', 'folios' => false])

{{--
    PAGINACION. Anterior / Siguiente y "página X de Y", nada mas.

    No se usa `$paginator->links()`: la vista que trae Laravel viene con clases de Tailwind y
    este sitio no tiene paso de build (se sirve el CSS tal cual desde Hostinger compartido).
    Meter markup ajeno al Design System por una lista de paginas seria la primera grieta.

    Numeros de pagina no hay POR DEFECTO y a proposito: `/partidos/todos` tiene ~100 paginas, y
    ahi la tira de numeros ocupa mas que el contenido y nadie salta a la 57. Lo que sirve es
    saber DONDE esta uno y poder seguir.

    ⭐ `folios` los enciende, y existe para el registro de jugadores (10 paginas, donde saltar a
    la 7 SI tiene sentido y la referencia los muestra). Es una prop y no un componente nuevo:
    la paginacion es la misma, cambia si vale la pena listar las paginas. La ventana es corta —
    primera, las de al lado de la actual, ultima — porque una tira larga vuelve al mismo
    problema que la decision original evitaba.
--}}
@php
    $ventana = [];

    if ($folios && $paginator->hasPages()) {
        $ultima = $paginator->lastPage();
        $actual = $paginator->currentPage();

        $numeros = collect(range(max(1, $actual - 2), min($ultima, $actual + 2)))
            ->push(1)->push($ultima)->unique()->sort()->values();

        $anterior = null;

        foreach ($numeros as $n) {
            // El salto entre 1 y 5 se dice con puntos suspensivos: sin ellos, «1 5 6 7» parece
            // que faltan paginas por un error.
            if ($anterior !== null && $n - $anterior > 1) {
                $ventana[] = null;
            }

            $ventana[] = $n;
            $anterior = $n;
        }
    }
@endphp
@if ($paginator->hasPages())
    {{-- ✔ Nico (2026-10-11): dónde está uno a la izquierda y los controles juntos a la derecha
         (anterior · folios · siguiente). Adentro de un recuadro, es su pie. En el celu las flechas
         quedan sin texto (el rótulo sigue en `aria-label`). --}}
    <nav class="sa-paginacion" aria-label="Paginación de {{ $label }}">
        <p class="sa-paginacion__pos">
            @if ($ventana === [])
                Página <strong>{{ $paginator->currentPage() }}</strong> de {{ $paginator->lastPage() }}
                <span class="sa-paginacion__total">({{ number_format($paginator->total(), 0, ',', '.') }} {{ $label }})</span>
            @else
                Mostrando <strong>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong>
                de {{ number_format($paginator->total(), 0, ',', '.') }} {{ $label }}
            @endif
        </p>

        <div class="sa-paginacion__controles">
            @if ($paginator->onFirstPage())
                <span class="sa-paginacion__link is-off" aria-disabled="true">
                    <x-icono nombre="chevron-left" /><span class="sa-paginacion__texto">Anterior</span>
                </span>
            @else
                <a class="sa-paginacion__link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Página anterior">
                    <x-icono nombre="chevron-left" /><span class="sa-paginacion__texto">Anterior</span>
                </a>
            @endif

            @if ($ventana !== [])
                <span class="sa-paginacion__folios">
                    @foreach ($ventana as $n)
                        @if ($n === null)
                            <span class="sa-paginacion__salto" aria-hidden="true">…</span>
                        @elseif ($n === $paginator->currentPage())
                            <span class="sa-paginacion__folio is-active" aria-current="page">{{ $n }}</span>
                        @else
                            <a class="sa-paginacion__folio" href="{{ $paginator->url($n) }}"
                               aria-label="Ir a la página {{ $n }}">{{ $n }}</a>
                        @endif
                    @endforeach
                </span>
            @endif

            @if ($paginator->hasMorePages())
                <a class="sa-paginacion__link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Página siguiente">
                    <span class="sa-paginacion__texto">Siguiente</span><x-icono nombre="chevron-right" />
                </a>
            @else
                <span class="sa-paginacion__link is-off" aria-disabled="true">
                    <span class="sa-paginacion__texto">Siguiente</span><x-icono nombre="chevron-right" />
                </span>
            @endif
        </div>
    </nav>
@endif
