@props(['titulo', 'kicker' => null, 'cifras' => [], 'foto' => false, 'textoFoto' => 'Sin foto'])

{{--
    LA CABECERA DE UNA FICHA (jugador, rival, club, técnico): la franja azul noche con la raya
    celeste, de lado a lado (✔ Nico, 2026-12-28: la opción C del artifact).

    - `cifras`: lista de [valor, rótulo] («19», «partidos oficiales»). Van en línea, grandes.
    - `foto`: deja el lugar de la foto. Sin foto cargada dice «Sin foto», nunca una silueta inventada.
    - slot `bajada`: una línea debajo del nombre («Representó a: …»).
--}}
<section {{ $attributes->merge(['class' => 'sa-cabecera']) }}>
    <div class="sa-cabecera__adentro">
        @if ($foto)
            <div class="sa-cabecera__foto">{{ $textoFoto }}</div>
        @endif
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
