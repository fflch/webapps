@extends('main')

@section('content')
    <x-page-header icon="fas fa-cubes" title="Webapps" subtitle="Solicitação, provisionamento e publicação de aplicações da FFLCH">
        @if ($resumo)
            <a class="btn btn-outline-success" href="{{ route('webapps.create') }}"><i class="fas fa-plus mr-1"></i> Novo app</a>
        @endif
    </x-page-header>

    @if (! $resumo)
        <x-section-card>
            <div class="empty-state">
                <i class="fas fa-lock"></i>
                @auth
                    Seu usuário não tem acesso ao painel. Fale com a equipe da STI.
                @else
                    Entre com a sua Senha Única para acessar o painel.
                    <div class="mt-3"><a class="btn btn-primary" href="{{ url('login') }}"><i class="fas fa-sign-in-alt mr-1"></i> Entrar</a></div>
                @endauth
            </div>
        </x-section-card>
    @else
        <div class="row">
            @foreach ([
                ['Apps', $resumo['apps'], 'fas fa-cubes', 'secondary', route('webapps.index'), $resumo['publicados'] . ' publicado(s)'],
                ['Bancos de dados', $resumo['bancos'], 'fas fa-database', 'primary', null, 'em todos os apps'],
                ['Buckets S3', $resumo['buckets'], 'fas fa-archive', 'warning', null, 'em todos os apps'],
                ['Imagens Docker', $resumo['imagens'], 'fab fa-docker', 'dark', route('dockerimages.index'), 'disponíveis'],
            ] as [$titulo, $total, $icone, $cor, $link, $legenda])
                <div class="col-sm-6 col-lg-3 mb-4">
                    <x-section-card class="h-100" hover>
                        <div class="d-flex align-items-center">
                            <span class="resource-icon bg-{{ $cor }} text-white mr-3"><i class="{{ $icone }}"></i></span>
                            <div>
                                <div class="detail-label">{{ $titulo }}</div>
                                <div class="h3 mb-0">{{ $total }}</div>
                                <small class="text-muted">{{ $legenda }}</small>
                            </div>
                        </div>
                        @if ($link)
                            <a href="{{ $link }}" class="stretched-link"></a>
                        @endif
                    </x-section-card>
                </div>
            @endforeach
        </div>

        <x-section-card icon="fas fa-clock" color="info" heading="Apps recentes">
            <x-slot:badge>
                <a href="{{ route('webapps.index') }}" class="small">Ver todos</a>
            </x-slot:badge>
            @forelse ($resumo['recentes'] as $webapp)
                <a href="{{ route('webapps.show', $webapp) }}" class="d-flex justify-content-between align-items-center py-2 border-bottom text-body">
                    <span>
                        <b>{{ $webapp->name }}</b>
                        <small class="text-muted ml-2">{{ $webapp->dockerImage?->name }} {{ $webapp->version }}</small>
                    </span>
                    @include('webapps.partials.status', ['webapp' => $webapp])
                </a>
            @empty
                <div class="empty-state"><i class="fas fa-cubes"></i>Nenhum app cadastrado.</div>
            @endforelse
        </x-section-card>
    @endif
@endsection
