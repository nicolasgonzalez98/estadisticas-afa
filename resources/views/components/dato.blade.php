@props(['value' => null, 'empty' => 'sin dato', 'suffix' => null])

{{--
    UN DATO QUE PUEDE NO EXISTIR. El componente central del archivo.

    Si el valor es NULL, la pagina DICE "sin dato". Nunca 0, nunca "-", nunca vacio:
    un 0 de publico significa que no fue nadie a la cancha, y "sin dato" significa que no
    lo sabemos. Son cosas distintas y el sitio no las confunde.

    Existe como componente justamente para que no se pueda mentir por descuido: antes esto
    estaba repetido a mano en cada vista con un `?? 'sin dato'` y una clase suelta.
--}}
@php
    $isEmpty = $value === null || $value === '';
@endphp

@if ($isEmpty)
    <span {{ $attributes->merge(['class' => 'sa-empty']) }}>{{ $empty }}</span>
@else
    <span {{ $attributes }}>{{ $value }}{{ $suffix }}</span>
@endif
