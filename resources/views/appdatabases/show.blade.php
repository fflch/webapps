@extends('main')
@section('content')
    @php($marcador = '{' . '{dbpassword:' . $database->name . '}' . '}')
    <div class="card p-4">
        <div>
            <h5>Banco <b>{{ $database->name }}</b> da aplicação
                <a href="{{ route('webapps.databases', $database->App) }}">{{ $database->App->name }}</a></h5>
            <p>Use estes dados nas variáveis de ambiente da aplicação, ou os marcadores
                <code>@{{dbhost}}</code>, <code>@{{dbport}}</code>, <code>@{{dbname}}</code>,
                <code>@{{dbuser}}</code> e <code>@{{dbpassword}}</code>
                (para escolher este banco entre vários: <code>{{ $marcador }}</code>).</p>
        </div>
        <div class="col-md-6 px-0 mb-2">
            @foreach ([
                'Tipo' => $database->driverLabel(),
                'Host' => $database->host(),
                'Porta' => $database->port(),
                'Banco' => $database->name,
                'Usuário' => $database->username,
            ] as $label => $valor)
                <div class="input-group mb-2">
                    <span class="input-group-text" style="min-width: 7rem">{{ $label }}</span>
                    <input readonly type="text" class="form-control" value="{{ $valor }}">
                </div>
            @endforeach
            <div class="input-group mb-2">
                <span class="input-group-text" style="min-width: 7rem">Senha</span>
                <input readonly type="password" id="db-password" class="form-control" value="{{ $database->password }}">
                <button type="button" class="btn btn-outline-secondary"
                    onclick="const i = document.getElementById('db-password'); const v = i.type === 'password'; i.type = v ? 'text' : 'password'; this.textContent = v ? 'Ocultar' : 'Ver senha';">Ver senha</button>
            </div>
        </div>
        <form method="post" action="{{ route('appdatabases.password', $database) }}"
            onsubmit="return confirm('Gerar uma nova senha? A aplicação precisará ser atualizada para usá-la.')">
            @csrf
            @method('PUT')
            <button type="submit" class="btn btn-warning">Gerar nova senha</button>
        </form>
    </div>
@endsection
