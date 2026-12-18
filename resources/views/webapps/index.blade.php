@extends('main')
@section('content')
    <x-page-header icon="fas fa-cubes" title="Apps" subtitle="Aplicações cadastradas no painel">
        <a class="btn btn-outline-success" href="{{ route('webapps.create') }}"><i class="fas fa-plus mr-1"></i> Novo app</a>
    </x-page-header>

    <x-section-card>
        @if ($webapps->isEmpty())
            <div class="empty-state">
                <i class="fas fa-cubes"></i>
                Nenhum app cadastrado.
                <div class="mt-3"><a class="btn btn-outline-success" href="{{ route('webapps.create') }}">Cadastrar o primeiro app</a></div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover table-card">
                    <thead>
                        <tr>
                            <th>App</th>
                            <th>Imagem</th>
                            <th>Situação</th>
                            <th>Recursos</th>
                            <th class="text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($webapps as $webapp)
                            <tr>
                                <td>
                                    <a href="{{ route('webapps.show', $webapp) }}" class="font-weight-bold text-body">{{ $webapp->name }}</a>
                                    <div class="small text-muted">{{ $webapp->dominio }}</div>
                                </td>
                                <td>
                                    {{ $webapp->dockerImage?->name }}
                                    <div><span class="badge badge-light border">{{ $webapp->version }}</span></div>
                                </td>
                                <td>@include('webapps.partials.status', ['webapp' => $webapp])</td>
                                <td class="text-nowrap">
                                    <span class="mr-3 {{ $webapp->app_databases_count ? '' : 'text-muted' }}" title="Bancos de dados">
                                        <i class="fas fa-database {{ $webapp->app_databases_count ? 'text-primary' : '' }}"></i>
                                        {{ $webapp->app_databases_count }}
                                    </span>
                                    <span class="{{ $webapp->Bucket ? '' : 'text-muted' }}" title="{{ $webapp->Bucket ? 'Bucket criado' : 'Sem bucket' }}">
                                        <i class="fas fa-archive {{ $webapp->Bucket ? 'text-warning' : '' }}"></i>
                                        {{ $webapp->Bucket ? 'sim' : 'não' }}
                                    </span>
                                </td>
                                <td class="text-right text-nowrap">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('webapps.show', $webapp) }}">
                                        <i class="fas fa-eye mr-1"></i> Ver
                                    </a>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('webapps.edit', $webapp) }}">
                                        <i class="fas fa-pen mr-1"></i> Editar
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-section-card>
@endsection
