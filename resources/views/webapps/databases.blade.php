@extends('main')
@section("content")
<x-page-header icon="fas fa-database" title="Bancos de dados" :subtitle="$webapp->dominio">
    <a href="{{ route('webapps.show', $webapp) }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i> Voltar para o app</a>
</x-page-header>

<x-section-card class="mb-4" icon="fas fa-plus" color="success" heading="Novo banco de dados">

        @if (empty($drivers))
            <div class="alert alert-warning">
                Nenhum servidor de banco configurado. Defina <code>GWDB_URL</code>, <code>GWDB_TOKEN</code>
                e o host de cada tipo (ex.: <code>GWDB_MARIADB_HOST</code>) no <code>.env</code>.
            </div>
        @else
            <form action="{{ route('appdatabases.store', $webapp) }}" method="post">
                @csrf
                <div class="form-row align-items-end">
                    <div class="form-group col-md-2">
                        <label for="name">Nome do banco</label>
                        <input class="form-control @error('name') is-invalid @enderror" type="text" id="name" name="name"
                            maxlength="32" required pattern="[a-zA-Z][a-zA-Z0-9_]*"
                            value="{{ old('name', $suggestedName) }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label for="driver">Tipo de banco</label>
                        <select class="form-control @error('driver') is-invalid @enderror" id="driver" name="driver" required>
                            <option value="">Selecione o tipo</option>
                            @foreach ($drivers as $driver => $info)
                                <option value="{{ $driver }}" title="{{ $info['host'] }}:{{ $info['port'] }}" @selected(old('driver') == $driver)>
                                    {{ $info['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-auto">
                        <button class="btn btn-outline-success" type="submit">Criar banco</button>
                    </div>
                </div>
                <small class="form-text text-muted mt-n2">
                    O nome também será o usuário do banco. Nome sugerido; pode ser alterado antes de criar.
                    Começa com letra e usa apenas letras, números e _ (máx. 32 caracteres).
                </small>
            </form>
        @endif
</x-section-card>

<x-section-card icon="fas fa-database" color="primary" heading="Bancos da aplicação">
    <x-slot:badge>
        <span class="badge badge-pill badge-primary">{{ $webapp->appDatabases->count() }}</span>
    </x-slot:badge>
        <div class="table-responsive">
            <table class="table table-hover table-card">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Tipo</th>
                        <th>Host</th>
                        <th>Criado em</th>
                        <th class="text-right">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($webapp->appDatabases as $database)
                        <tr>
                            <td><code>{{ $database->name }}</code></td>
                            <td><span class="badge badge-light border">{{ $database->driverLabel() }}</span></td>
                            <td class="secret">{{ $database->host() }}:{{ $database->port() }}</td>
                            <td>{{ $database->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="text-right">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('appdatabases.show', $database) }}"><i class="fas fa-key mr-1"></i> Ver acesso</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state"><i class="fas fa-database"></i>Nenhum banco criado para esta aplicação.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
</x-section-card>
@endsection
