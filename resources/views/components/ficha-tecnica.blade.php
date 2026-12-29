@props(['titulo' => 'Ficha técnica', 'datos' => []])

{{--
    LA FICHA TÉCNICA AL COSTADO de una ficha (jugador, club, técnico).

    - `datos`: rótulo => valor. El valor puede ser texto, HtmlString (un enlace) o null: null dice
      «Sin dato», en el color de la duda (un dato que falta se dice, nunca se rellena).
    - slot: el pie (una línea chica: de dónde salen los datos, qué falta).
--}}
<aside {{ $attributes->merge(['class' => 'sa-ficha-tecnica']) }}>
    <h2 class="sa-ficha-tecnica__titulo">{{ $titulo }}</h2>
    <dl class="sa-ficha-tecnica__datos">
        @foreach ($datos as $rotulo => $valor)
            <div class="sa-ficha-tecnica__dato">
                <dt class="sa-ficha-tecnica__rotulo">{{ $rotulo }}</dt>
                @if ($valor === null || $valor === '')
                    <dd class="sa-ficha-tecnica__falta">Sin dato</dd>
                @else
                    <dd class="sa-ficha-tecnica__valor">{{ $valor }}</dd>
                @endif
            </div>
        @endforeach
    </dl>
    @if ($slot->isNotEmpty())
        <p class="sa-ficha-tecnica__pie">{{ $slot }}</p>
    @endif
</aside>
