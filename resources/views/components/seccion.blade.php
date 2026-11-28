@props(['title' => null, 'note' => null, 'cifra' => null, 'cifraRotulo' => null])

{{--
    Una seccion de contenido. En la direccion "hemeroteca" no hay tarjetas: la jerarquia se
    hace con una REGLA fuerte arriba del titulo y con aire abajo, como en el papel.

    Existe como componente para que los titulos, la separacion y el peso tipografico sean
    iguales en las cinco paginas sin depender de que cada vista se acuerde.

    `cifra` (opcional): un número a la derecha del título («6 programados»). Sin ella, la
    sección se dibuja igual que siempre.
--}}
<section {{ $attributes->merge(['class' => 'sa-section']) }}>
    @if ($title && $cifra !== null)
        <div class="sa-section__cabeza">
            <h2 class="sa-section__title">{{ $title }}</h2>
            <p class="sa-section__cifra"><strong>{{ $cifra }}</strong> {{ $cifraRotulo }}</p>
        </div>
    @elseif ($title)
        <h2 class="sa-section__title">{{ $title }}</h2>
    @endif

    @if ($note)
        <p class="sa-section__note">{{ $note }}</p>
    @endif

    {{ $slot }}
</section>
