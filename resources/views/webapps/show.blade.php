@extends('main')

@section('content')
    @php
        $publicado = (bool) $webapp->stack;
        $variaveis = $webapp->appVariables;
        $variaveisPreenchidas = $variaveis->filter(fn ($v) => filled($v->value))->count();
        $bucket = $webapp->Bucket;
    @endphp

    <x-page-header icon="fas fa-cube" :title="$webapp->name">
        <x-slot:badge>
            @include('webapps.partials.status', ['webapp' => $webapp])
        </x-slot:badge>
        <x-slot:subtitleSlot>
            <a href="https://{{ $webapp->dominio }}" target="_blank" rel="noopener" class="text-muted">
                {{ $webapp->dominio }} <i class="fas fa-external-link-alt fa-xs"></i>
            </a>
        </x-slot:subtitleSlot>

        <a class="btn btn-outline-secondary mr-2" href="{{ route('webapps.edit', $webapp) }}">
            <i class="fas fa-pen mr-1"></i> Editar
        </a>
        @if ($publicado)
            <form method="post" action="{{ route('portainer.update', $webapp) }}"
                onsubmit="return confirm('Atualizar a aplicação no Portainer com a imagem, versão e variáveis atuais?')">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-primary"><i class="fas fa-sync-alt mr-1"></i> Atualizar aplicação</button>
            </form>
        @else
            <form method="post" action="{{ route('portainer.store', $webapp) }}"
                onsubmit="return confirm('Publicar a aplicação no Portainer?')">
                @csrf
                <button type="submit" class="btn btn-outline-success"><i class="fas fa-rocket mr-1"></i> Publicar aplicação</button>
            </form>
        @endif
    </x-page-header>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <x-section-card class="h-100" icon="fas fa-info-circle" color="secondary" heading="Detalhes" hover>
                <div class="mb-3">
                    <div class="detail-label">Solicitante</div>
                    <div class="detail-value"><i class="fas fa-user text-muted mr-1"></i>{{ $webapp->user->name }}</div>
                </div>
                <div class="mb-3">
                    <div class="detail-label">Criado em</div>
                    <div class="detail-value">{{ $webapp->created_at?->format('d/m/Y H:i') }}</div>
                </div>
                @if ($publicado)
                    <div class="mb-3">
                        <div class="detail-label">Stack no Portainer</div>
                        <div class="detail-value">#{{ $webapp->stack }}</div>
                    </div>
                @endif
                <div>
                    <div class="detail-label">Justificativa</div>
                    <p class="mb-0 text-secondary">{{ $webapp->justificativa }}</p>
                </div>
            </x-section-card>
        </div>

        <div class="col-lg-8">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <x-section-card class="h-100" icon="fas fa-database" color="primary" heading="Bancos de dados" hover>
                        <x-slot:badge>
                            <span class="badge badge-pill badge-primary">{{ $webapp->appDatabases->count() }}</span>
                        </x-slot:badge>
                        @forelse ($webapp->appDatabases->take(4) as $database)
                            <a href="{{ route('appdatabases.show', $database) }}"
                                class="d-flex justify-content-between align-items-center py-1 border-bottom text-body">
                                <code>{{ $database->name }}</code>
                                <span class="badge badge-light border">{{ $database->driverLabel() }}</span>
                            </a>
                        @empty
                            <p class="text-muted mb-0">Nenhum banco criado.</p>
                        @endforelse
                        @if ($webapp->appDatabases->count() > 4)
                            <small class="text-muted mt-1">e mais {{ $webapp->appDatabases->count() - 4 }}…</small>
                        @endif
                        <div class="mt-auto pt-3">
                            <a href="{{ route('webapps.databases', $webapp) }}" class="btn btn-outline-primary btn-block">
                                Gerenciar bancos de dados
                            </a>
                        </div>
                    </x-section-card>
                </div>

                <div class="col-md-6 mb-4">
                    <x-section-card class="h-100" icon="fas fa-archive" color="warning" heading="Bucket S3" hover>
                        @if ($bucket)
                            <x-slot:badge>
                                <span class="badge badge-pill badge-success">Criado</span>
                            </x-slot:badge>
                            <div class="mb-2">
                                <div class="detail-label">Nome</div>
                                <div class="secret">{{ $bucket->bucket_name }}</div>
                            </div>
                            <div class="mb-2">
                                <div class="detail-label">Key ID</div>
                                <div class="secret">{{ $bucket->key_id }}</div>
                            </div>
                            <div>
                                <div class="detail-label">Key Secret</div>
                                @include('partials.secret-input', ['id' => 'bucket-secret', 'value' => $bucket->key_secret, 'size' => 'sm'])
                            </div>
                        @else
                            <p class="text-muted">Armazenamento de arquivos para a aplicação, com credenciais próprias.</p>
                            <form class="mt-auto" action="{{ route('bucket.store', $webapp) }}" method="post">
                                @csrf
                                <button type="submit" class="btn btn-warning btn-block text-white">Criar bucket</button>
                            </form>
                        @endif
                    </x-section-card>
                </div>

                <div class="col-md-6 mb-4">
                    <x-section-card class="h-100" icon="fas fa-sliders-h" color="info" heading="Variáveis de ambiente" hover>
                        @if ($variaveis->isEmpty())
                            <p class="text-muted">A imagem não declara variáveis.</p>
                        @else
                            @php($percentual = round($variaveisPreenchidas / $variaveis->count() * 100))
                            <p class="mb-1"><b>{{ $variaveisPreenchidas }}</b> de {{ $variaveis->count() }} preenchidas</p>
                            <div class="progress mb-2" style="height: .4rem">
                                <div class="progress-bar {{ $percentual == 100 ? 'bg-success' : 'bg-info' }}"
                                    style="width: {{ $percentual }}%"></div>
                            </div>
                        @endif
                        <div class="mt-auto pt-3">
                            <a class="btn btn-outline-info btn-block" href="{{ route('appVariable.show', $webapp) }}">
                                Configurar variáveis
                            </a>
                        </div>
                    </x-section-card>
                </div>

                <div class="col-md-6 mb-4">
                    <x-section-card class="h-100" icon="fab fa-docker" color="dark" heading="Imagem Docker" hover>
                        <div class="mb-2">
                            <div class="detail-label">Imagem</div>
                            <div class="detail-value">
                                <a href="{{ route('dockerimages.show', $webapp->dockerImage) }}" class="text-body">{{ $webapp->dockerImage->name }}</a>
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="detail-label">Versão</div>
                            <span class="badge badge-light border">{{ $webapp->version }}</span>
                        </div>
                        <code class="small">{{ $webapp->dockerImage->path }}:{{ $webapp->version }}</code>
                        <div class="mt-auto pt-3">
                            <a class="btn btn-outline-dark btn-block" href="{{ route('webapps.edit', $webapp) }}">
                                Alterar imagem ou versão
                            </a>
                        </div>
                    </x-section-card>
                </div>
            </div>
        </div>
    </div>
@endsection
