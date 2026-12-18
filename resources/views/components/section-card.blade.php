{{--
    Cartão de seção no padrão do painel.
    <x-section-card icon="fas fa-database" color="primary" heading="...">
        <x-slot:badge>...</x-slot:badge>   (opcional, à direita do título)
        conteúdo
    </x-section-card>
    Sem heading, vira um cartão simples. Com hover, ganha o efeito de elevação.
--}}
{{-- "heading" e não "title": o tema compartilha $title com todas as views --}}
@props(['icon' => null, 'color' => 'primary', 'heading' => null, 'hover' => false])

<div {{ $attributes->merge(['class' => 'card shadow-sm resource-card' . ($hover ? ' hover-lift' : '')]) }}>
    <div class="card-body d-flex flex-column">
        @if ($heading)
            <div class="d-flex align-items-center mb-3">
                @if ($icon)
                    <span class="resource-icon bg-{{ $color }} text-white mr-2"><i class="{{ $icon }}"></i></span>
                @endif
                <h5 class="mb-0 mr-auto">{{ $heading }}</h5>
                {{ $badge ?? '' }}
            </div>
        @endif
        {{ $slot }}
    </div>
</div>
