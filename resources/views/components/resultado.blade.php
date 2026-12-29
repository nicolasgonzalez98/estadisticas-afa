@props(['letra'])

{{--
    CÓMO LE FUE A ARGENTINA, en palabras: Ganó, Empató, Perdió (`g`, `e`, `p`, como Game::outcome()).
    Sin resultado conocido no se dibuja nada: no saber no es empatar.
--}}
@php
    $texto = ['g' => 'Ganó', 'e' => 'Empató', 'p' => 'Perdió'][$letra] ?? null;
@endphp
@if ($texto)
    <span {{ $attributes->merge(['class' => 'sa-resultado sa-resultado--'.$letra]) }}>{{ $texto }}</span>
@endif
