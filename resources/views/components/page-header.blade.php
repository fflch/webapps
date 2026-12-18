{{--
    Cabeçalho de página no padrão do painel.
    <x-page-header icon="fas fa-cube" title="..." subtitle="...">
        <x-slot:badge>...</x-slot:badge>      (opcional, ao lado do título)
        <x-slot:subtitleSlot>...</x-slot:subtitleSlot>  (opcional, substitui subtitle)
        botões de ação (slot padrão)
    </x-page-header>
--}}
@props(['icon' => 'fas fa-cube', 'title', 'subtitle' => null])

<div class="card shadow-sm page-header mb-4">
    <div class="card-body d-flex flex-wrap align-items-center">
        <div class="page-icon mr-3 mb-2 mb-md-0"><i class="{{ $icon }}"></i></div>
        <div class="mr-auto mb-2 mb-md-0">
            <div class="d-flex align-items-center flex-wrap">
                <h2 class="h3 mb-0 mr-2">{{ $title }}</h2>
                {{ $badge ?? '' }}
            </div>
            @isset($subtitleSlot)
                {{ $subtitleSlot }}
            @elseif ($subtitle)
                <span class="text-muted">{{ $subtitle }}</span>
            @endisset
        </div>
        @if (trim($slot) !== '')
            <div class="d-flex flex-wrap align-items-center">{{ $slot }}</div>
        @endif
    </div>
</div>
