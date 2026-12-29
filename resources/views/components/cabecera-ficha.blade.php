@props(['titulo', 'kicker' => null, 'cifras' => []])

{{--
    LA CABECERA DE UNA FICHA (jugador, rival; después club y técnico): la franja azul noche de lado a
    lado (✔ Nico, 2026-12-28: la opción C del artifact).

    ✔ Nico (2026-12-28, con la revisión de Archivo Quemero): más liviana. Sin la raya celeste de abajo
    (la única raya gruesa de la pantalla es la de la barra del sitio) y sin lugar para la foto: sin foto
    no se dibuja nada («Sin foto», no). Las cifras van acá y no se repiten abajo (nada de fila «Total»).

    - `cifras`: lista de [valor, rótulo] («19», «partidos oficiales»). Van en línea, grandes.
    - slot `bajada`: una línea debajo del nombre («Representó a: …»).
--}}
<section {{ $attributes->merge(['class' => 'sa-cabecera']) }}>
    <div class="sa-cabecera__adentro">
        <div class="sa-cabecera__texto">
            @if ($kicker)
                <p class="sa-cabecera__kicker">{{ $kicker }}</p>
            @endif
            <h1 class="sa-cabecera__titulo">{{ $titulo }}</h1>
            @isset($bajada)
                <p class="sa-cabecera__bajada">{{ $bajada }}</p>
            @endisset
            @if ($cifras !== [])
                <dl class="sa-cabecera__cifras">
                    @foreach ($cifras as [$valor, $rotulo])
                        <div class="sa-cabecera__cifra">
                            <dt class="sa-cabecera__rotulo">{{ $rotulo }}</dt>
                            <dd class="sa-cabecera__n">{{ $valor }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif
        </div>
    </div>
</section>
