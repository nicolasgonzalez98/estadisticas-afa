@props(['titulo' => 'Ficha técnica', 'datos' => [], 'juntarFaltantes' => false])

{{--
    LA FICHA TÉCNICA AL COSTADO de una ficha (jugador, rival, edición).

    - `datos`: rótulo => valor. El valor puede ser texto, HtmlString (un enlace) o null (no lo
      sabemos: un dato que falta se dice, nunca se rellena). Un dato que no corresponde (el apodo de
      quien no tuvo) no se pasa.
    - `juntarFaltantes` (✔ Nico, 2026-12-28, para la ficha del jugador): las filas sin dato no se
      dibujan y van todas juntas al final, en una sola fila «Sin dato: nacimiento, fallecimiento y
      puesto», como en la ficha del partido. Sin la prop, cada fila vacía dice «Sin dato» (el rival y
      la edición, hasta su tanda).
    - slot: el pie (una línea chica: de dónde salen los datos).
--}}
@php
    $vacio = fn ($v) => $v === null || $v === '';
    $faltan = $juntarFaltantes ? collect($datos)->filter($vacio)->keys() : collect();
    $filas = $juntarFaltantes ? collect($datos)->reject($vacio) : collect($datos);
@endphp
<aside {{ $attributes->merge(['class' => 'sa-ficha-tecnica']) }}>
    <h2 class="sa-ficha-tecnica__titulo">{{ $titulo }}</h2>
    <dl class="sa-ficha-tecnica__datos">
        @foreach ($filas as $rotulo => $valor)
            <div class="sa-ficha-tecnica__dato">
                <dt class="sa-ficha-tecnica__rotulo">{{ $rotulo }}</dt>
                @if ($vacio($valor))
                    <dd class="sa-ficha-tecnica__falta">Sin dato</dd>
                @else
                    <dd class="sa-ficha-tecnica__valor">{{ $valor }}</dd>
                @endif
            </div>
        @endforeach
        @if ($faltan->isNotEmpty())
            <div class="sa-ficha-tecnica__dato">
                <dt class="sa-ficha-tecnica__rotulo">Sin dato</dt>
                <dd class="sa-ficha-tecnica__falta">{{ Illuminate\Support\Str::ucfirst(Illuminate\Support\Str::lower($faltan->join(', ', ' y '))) }}</dd>
            </div>
        @endif
    </dl>
    @if ($slot->isNotEmpty())
        <p class="sa-ficha-tecnica__pie">{{ $slot }}</p>
    @endif
</aside>
