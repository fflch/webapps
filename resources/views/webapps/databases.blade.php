@extends('main')
@section("content")
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="mb-0">{{ $webapp->dominio }}</h3>
            <span class="text-muted">Gerenciamento de bancos de dados</span>
        </div>
        <a href="{{ route('webapps.show', $webapp) }}" class="btn btn-outline-secondary">Voltar para o app</a>
    </div>

    <div class="card-body">
        <h5>Novo banco de dados</h5>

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
                        <button class="btn btn-success" type="submit">Criar banco</button>
                    </div>
                </div>
                <small class="form-text text-muted mt-n2">
                    O nome também será o usuário do banco. Nome sugerido; pode ser alterado antes de criar.
                    Começa com letra e usa apenas letras, números e _ (máx. 32 caracteres).
                </small>
            </form>
        @endif

        <hr class="my-4">

        <h5>Bancos da aplicação <span class="badge badge-secondary">{{ $webapp->appDatabases->count() }}</span></h5>

        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="thead-light">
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
                            <td class="align-middle"><code>{{ $database->name }}</code></td>
                            <td class="align-middle">{{ $database->driverLabel() }}</td>
                            <td class="align-middle">{{ $database->host() }}:{{ $database->port() }}</td>
                            <td class="align-middle">{{ $database->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="text-right">
                                <a class="btn btn-sm btn-primary" href="{{ route('appdatabases.show', $database) }}">Ver acesso</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Nenhum banco criado para esta aplicação.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
