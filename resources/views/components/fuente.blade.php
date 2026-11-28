@props(['source'])

{{--
    LA CITA, igual en todas las páginas (copiada de Archivo Quemero).

    ⚠️ EL AUTOR NO ES DECORACIÓN: la licencia de RSSSF pide crédito «to the author» de cada página
    (Pelayes, Ciullini, Tabeira), así que va siempre al lado del vínculo, visible (la lección de
    Globopedia, CLAUDE.md). Lo que respalda en esta página va en el slot.
--}}
<li {{ $attributes->merge(['class' => 'sa-source']) }}>
    @if ($source->url)
        <a class="sa-source__title" href="{{ $source->url }}" rel="nofollow noopener" target="_blank">{{ $source->title }}<x-icono nombre="external-link" /><span class="sa-oculto"> (se abre en otra pestaña)</span></a>
    @else
        <span class="sa-source__title">{{ $source->title }}</span>
    @endif

    @if ($source->credit())
        <span class="sa-source__note">· por {{ $source->credit() }}</span>
    @endif

    {{ $slot }}
</li>
