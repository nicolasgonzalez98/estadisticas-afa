@extends('layouts.site')

@section('title', 'Estadísticas Selección Argentina')

@section('content')

    {{-- LA PORTADA, primera versión: la «tapa de diario» de Archivo Quemero (línea de fecha, nombre
         en titular entre dos reglas dobles) sin las cifras, porque todavía no hay datos. Las cifras
         y los accesos a cada sección se suman en el chunk 1.2, cuando se boceta la portada. --}}
    <header class="sa-portada">
        <p class="sa-portada__linea">
            <span>Archivo de las selecciones argentinas</span>
            <span class="sa-portada__lugar">Cada dato, con su fuente</span>
        </p>
        <div class="sa-portada__cabecera">
            <h1 class="sa-portada__nombre">Estadísticas <span class="sa-portada__acento">Selección Argentina</span></h1>
        </div>
    </header>

    <x-vacio title="Todavía no hay partidos cargados">
        El sitio se está armando: primero las páginas, después los partidos. El primer bloque va a ser
        la Copa América de 1916 a 1923, con la fuente de cada dato.
    </x-vacio>

@endsection
