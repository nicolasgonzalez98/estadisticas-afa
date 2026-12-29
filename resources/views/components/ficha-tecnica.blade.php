@props(['titulo' => 'Ficha técnica', 'datos' => [], 'juntarFaltantes' => false])

{{--
    LA FICHA TÉCNICA de una ficha (jugador, rival, edición): una banda a lo ancho, justo debajo de la
    cabecera, con los datos en columnas (✔ Nico, 2026-12-29: al costado dejaba un hueco enorme cuando
    había muchos partidos; en el celular ya se veía así, arriba de todo).

    - `titulo`: vacío (`titulo=""`) para una banda sin título (la edición de una copa, ✔ Nico, 2026-12-29: «borrá ese
      título»); entonces conviene pasarle un `aria-label`.
    - `datos`: rótulo => valor. El valor puede ser texto, HtmlString (un enlace) o null (no lo
      sabemos: un dato que falta se dice, nunca se rellena). Un dato que no corresponde (el apodo de
      quien no tuvo) no se pasa.
    - `juntarFaltantes` (✔ Nico, 2026-12-28): las filas sin dato no se dibujan y van todas juntas al
      final, en una sola «Sin dato: nacimiento, fallecimiento y puesto», como en la ficha del partido.
      Sin la prop, cada fila vacía dice «Sin dato».
    - slot `destacado`: algo que va adelante de los datos, en la misma banda (la tarjeta del campeón
      en la edición de una copa).
    - slot: el pie (una línea chica: de dónde salen los datos, o la nota de un partido). Sin datos, la
      banda es sólo el pie.
--}}
@php
    $vacio = fn ($v) => $v === null || $v === '';
    $faltan = $juntarFaltantes ? collect($datos)->filter($vacio)->keys() : collect();
    $filas = $juntarFaltantes ? collect($datos)->reject($vacio) : collect($datos);
@endphp
<aside {{ $attributes->merge(['class' => 'sa-ficha-tecnica']) }}>
    @if (filled($titulo))
        <h2 class="sa-ficha-tecnica__titulo">{{ $titulo }}</h2>
    @endif
    @if ($filas->isNotEmpty() || $faltan->isNotEmpty() || isset($destacado))
    <div class="sa-ficha-tecnica__cuerpo">
        @isset($destacado)
            {{ $destacado }}
        @endisset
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
    </div>
    @endif
    @if ($slot->isNotEmpty())
        <p class="sa-ficha-tecnica__pie">{{ $slot }}</p>
    @endif
</aside>
