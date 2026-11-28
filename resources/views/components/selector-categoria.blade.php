@props(['categorias', 'actual', 'ruta'])

{{--
    EL SELECTOR DE CATEGORÍA (docs/mapa-del-sitio.md, ✔ Nico 2026-11-13): Mayor · Olímpica ·
    Sub-20…, como filtro de cada listado. Componente compartido: lo van a usar todos los listados.

    - Sólo muestra las categorías que tienen datos en esa página. Si hay una sola, no se muestra.
    - Son enlaces y no un formulario: cada categoría tiene su propia dirección, y anda sin JS.
    - La Mayor no lleva parámetro (`?categoria=` sólo para las demás).

    `ruta`: una función que recibe los parámetros de la URL y devuelve el enlace.
--}}
@if (count($categorias) > 1)
    <div class="sa-controles">
    <div class="sa-campo">
        <span class="sa-label" id="sa-categoria">Categoría</span>
        <div class="sa-toggle" role="group" aria-labelledby="sa-categoria">
            @foreach ($categorias as $categoria)
                @php $elegida = $categoria === $actual; @endphp
                <a href="{{ $ruta($categoria === App\Enums\Category::Mayor ? [] : ['categoria' => $categoria->slug()]) }}"
                   class="sa-toggle__opcion {{ $elegida ? 'is-active' : '' }}"
                   @if ($elegida) aria-current="true" @endif>{{ $categoria->label() }}</a>
            @endforeach
        </div>
    </div>
    </div>
@endif
