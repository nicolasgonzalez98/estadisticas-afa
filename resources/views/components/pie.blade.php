{{--
    EL PIE DEL SITIO. Misma forma que el de Archivo Quemero: marca y aviso a la izquierda, enlaces y
    autor a la derecha.

    Lo más importante que dice es el aviso de SITIO NO OFICIAL: el sitio no puede parecer de la AFA
    (sin escudo ni logo, ver `CLAUDE.md`). El crédito visible a los autores de las fuentes se suma
    cuando entre el primer dato (la lección de Archivo Quemero: el crédito va a la vista).
    Los enlaces de la derecha son sólo las páginas que ya existen.
--}}
@php
    $enlaces = collect(\App\Support\NavPrincipal::grupos())
        ->flatMap(fn ($g) => $g['items'] ?? [$g])
        ->filter(fn ($e) => $e['href'] !== null)
        ->values();
    $github = config('seleccion.github');
    $autor = config('seleccion.autor');
@endphp
<footer class="sa-pie">
    <div class="sa-pie__adentro">
        <div class="sa-pie__izq">
            <a class="sa-pie__marca" href="/"><span>Estadísticas <span class="sa-pie__acento">Selección Argentina</span></span></a>
            <p class="sa-pie__aviso">Sitio no oficial, sin relación con la Asociación del Fútbol Argentino (AFA) ni con ninguna federación. Cada dato lleva su fuente.</p>
        </div>

        <div class="sa-pie__der">
            @if ($enlaces->isNotEmpty())
                <nav aria-label="Pie del sitio">
                    <ul class="sa-pie__links">
                        @foreach ($enlaces as $enlace)
                            <li><a href="{{ $enlace['href'] }}">{{ $enlace['title'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif
            @if ($github && $autor)
                <p class="sa-pie__autor">
                    Idea y desarrollo por
                    <a href="{{ $github }}" target="_blank" rel="noopener author">
                        <x-icono nombre="brand-github" class="sa-icono" /><span>{{ $autor }}</span><span class="sa-oculto"> (GitHub, se abre en una pestaña nueva)</span>
                    </a>
                </p>
            @endif
        </div>
    </div>
</footer>
