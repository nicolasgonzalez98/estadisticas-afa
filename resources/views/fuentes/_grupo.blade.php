{{--
    UN GRUPO DE /fuentes (2026-12-29): un desplegable por sitio, como /copas y /estadios, con un
    renglón por fuente. Lo usan `fuentes.index` y `/estilo`.

    ⚠️ EL AUTOR VA A LA VISTA, al lado del título (la licencia de RSSSF pide crédito «to the author»
    de cada página; la lección de Globopedia, CLAUDE.md). La licencia va como está guardada, sin
    comillas: las de RSSSF son textuales, las de Wikipedia y Partidos de la Roja son nuestras.
    Las fichas sueltas de un solo partido (la AUF) van juntas, con la fecha de cada partido.
--}}
@php [$una, $varias] = $grupo->unidad; @endphp
<details class="sa-desplegable" open>
    <summary class="sa-desplegable__head">
        <span class="sa-desplegable__chevron" aria-hidden="true"></span>
        <h2 class="sa-desplegable__titulo">@if ($grupo->completo)<abbr title="{{ $grupo->completo }}">{{ $grupo->nombre }}</abbr>@else{{ $grupo->nombre }}@endif</h2>
        <span class="sa-desplegable__cifra">
            {{-- En el celular, sólo los partidos: con las dos cifras, el nombre del grupo se partía en tres renglones. --}}
            <span @class(['sa-solo-ancho' => $grupo->partidos])><strong>{{ $grupo->fuentes }}</strong> {{ $grupo->fuentes === 1 ? $una : $varias }}</span>@if ($grupo->partidos)<span class="sa-solo-ancho"> · </span><strong>{{ $grupo->partidos }}</strong> {{ $grupo->partidos === 1 ? 'partido' : 'partidos' }}@endif
        </span>
    </summary>
    <ul class="sa-fuentes">
        @foreach ($grupo->filas as $f)
            <li class="sa-fuentes__fila">
                <div class="sa-fuentes__cabeza">
                    <p class="sa-fuentes__nombre">
                        @if ($f->url)
                            <a class="sa-fuentes__titulo" href="{{ $f->url }}" rel="nofollow noopener" target="_blank"><span class="sa-fuentes__texto">{{ $f->titulo }}</span><x-icono nombre="external-link" /><span class="sa-oculto"> (se abre en otra pestaña)</span></a>
                        @else
                            <span class="sa-fuentes__titulo">{{ $f->titulo }}</span>
                        @endif
                        @if ($f->autor)
                            <span class="sa-fuentes__autor">· por {{ $f->autor }}</span>
                        @endif
                    </p>
                    @if ($f->partidos)
                        <span class="sa-fuentes__cifra"><strong>{{ $f->partidos }}</strong> {{ $f->partidos === 1 ? 'partido' : 'partidos' }}</span>
                    @endif
                </div>

                @if ($f->campos || $f->ediciones->isNotEmpty())
                    <p class="sa-fuentes__detalle">
                        {{ $f->campos }}@if ($f->campos && $f->ediciones->isNotEmpty()) · @endif
                        @foreach ($f->ediciones as $edicion)
                            <a class="sa-enlace-sobrio" href="{{ route('copas.edicion', [$edicion->competition->slug, $edicion->year_start]) }}">{{ $edicion->label }}</a>@if (! $loop->last), @endif
                        @endforeach
                    </p>
                @endif

                @if ($f->fichas)
                    <ul class="sa-sources sa-fuentes__fichas">
                        @foreach ($f->fichas as $ficha)
                            <li class="sa-source">
                                <a href="{{ $ficha->url }}" rel="nofollow noopener" target="_blank" title="{{ $ficha->titulo }}"><span class="sa-oculto">Ficha del partido del </span>{{ $ficha->fecha }}<x-icono nombre="external-link" /><span class="sa-oculto"> (se abre en otra pestaña)</span></a>
                            </li>
                        @endforeach
                    </ul>
                @endif

                @if ($f->licencia)
                    <p class="sa-fuentes__licencia">Licencia: {{ $f->licencia }}@if ($f->revisada) · {{ $f->fichas ? 'Leídas' : 'Leída' }} {{ $f->revisada }}.@endif</p>
                @elseif ($f->revisada)
                    <p class="sa-fuentes__licencia">No {{ $f->fichas ? 'publican' : 'publica' }} aviso de licencia · {{ $f->fichas ? 'Revisadas' : 'Revisada' }} {{ $f->revisada }}.</p>
                @endif
            </li>
        @endforeach
    </ul>
</details>
