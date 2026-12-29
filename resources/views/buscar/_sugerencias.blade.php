{{--
    LAS SUGERENCIAS DE LA BARRA (1.8 del plan, 2026-12-29). `buscador.js` pide este pedacito a
    `/buscar/sugerencias?q=` y lo pone debajo del campo. Es un `listbox` (el campo es su `combobox`):
    cada renglón es una opción que se elige con las flechas y Enter, agrupada por tipo; la última
    lleva a /buscar con todos. Lo usan también `/estilo`, con datos de ejemplo y otro `prefijo` para
    que los id no se repitan (el de la barra es el que nombra `aria-controls`).
--}}
@php $prefijo ??= 'sa-sug'; @endphp
@if ($q !== null)
    <div role="listbox" id="{{ $prefijo === 'sa-sug' ? 'sa-buscador-lista' : $prefijo.'-lista' }}" aria-label="Sugerencias" data-total="{{ $total }}">
        @forelse ($grupos as $grupo)
            <div class="sa-buscador__grupo" role="group" aria-labelledby="{{ $prefijo }}-{{ $grupo->clave }}">
                <p class="sa-buscador__rotulo" id="{{ $prefijo }}-{{ $grupo->clave }}">{{ $grupo->titulo }}</p>
                @foreach ($grupo->items as $item)
                    <a class="sa-buscador__opcion" role="option" aria-selected="false" tabindex="-1"
                       id="{{ $prefijo }}-{{ $grupo->clave }}-{{ $loop->index }}" href="{{ $item->url }}">
                        <span class="sa-buscador__nombre">@if ($item->bandera)<x-bandera :codigo="$item->bandera" />@endif{{ $item->nombre }}</span>
                        @if ($item->detalle)
                            <span class="sa-buscador__detalle">{{ $item->detalle }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        @empty
            <p class="sa-buscador__vacio" role="option" aria-disabled="true" aria-selected="false" id="{{ $prefijo }}-vacio">Nada coincide con «{{ $q }}».</p>
        @endforelse
        @if ($grupos->isNotEmpty())
            <a class="sa-buscador__opcion sa-buscador__todos" role="option" aria-selected="false" tabindex="-1"
               id="{{ $prefijo }}-todos" href="{{ route('buscar', ['q' => $q]) }}">Ver {{ $total === 1 ? 'el resultado' : 'los '.$total.' resultados' }} →</a>
        @endif
    </div>
@endif
