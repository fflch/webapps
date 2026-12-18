@extends('main')
@section('content')
    @php($marcador = '{' . '{dbpassword:' . $database->name . '}' . '}')

    <x-page-header icon="fas fa-key" :title="$database->name" :subtitle="'Banco ' . $database->driverLabel() . ' do app ' . $database->App->name">
        <a href="{{ route('webapps.databases', $database->App) }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i> Bancos do app</a>
    </x-page-header>

    <div class="row">
        <div class="col-lg-7 mb-4">
            <x-section-card icon="fas fa-plug" color="primary" heading="Dados de acesso">
                @foreach ([
                    'Host' => $database->host(),
                    'Porta' => $database->port(),
                    'Banco' => $database->name,
                    'Usuário' => $database->username,
                ] as $label => $valor)
                    @php($campo = 'db-' . Str::slug($label))
                    <div class="form-group">
                        <div class="detail-label">{{ $label }}</div>
                        <div class="input-group">
                            <input readonly type="text" class="form-control secret" id="{{ $campo }}" value="{{ $valor }}">
                            <div class="input-group-append">@include('partials.copy-button', ['target' => $campo])</div>
                        </div>
                    </div>
                @endforeach
                <div class="form-group">
                    <div class="detail-label">Senha</div>
                    @include('partials.secret-input', ['id' => 'db-password', 'value' => $database->password])
                </div>
                <form method="post" action="{{ route('appdatabases.password', $database) }}"
                    onsubmit="return confirm('Gerar uma nova senha? A aplicação precisará ser atualizada para usá-la.')">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-outline-warning"><i class="fas fa-redo mr-1"></i> Gerar nova senha</button>
                </form>
            </x-section-card>
        </div>

        <div class="col-lg-5 mb-4">
            <x-section-card icon="fas fa-sliders-h" color="info" heading="Uso nas variáveis">
                <p class="small text-muted">
                    Em vez de copiar os valores, use os marcadores nas variáveis de ambiente do app.
                    Eles são preenchidos na hora de publicar:
                </p>
                <ul class="list-unstyled small">
                    @foreach (['dbhost', 'dbport', 'dbname', 'dbuser', 'dbpassword'] as $m)
                        <li class="border-bottom py-1"><code>{{ '{' . '{' . $m . '}' . '}' }}</code></li>
                    @endforeach
                </ul>
                <p class="small text-muted mb-3">Para escolher este banco entre vários: <code>{{ $marcador }}</code></p>
                <a class="btn btn-outline-info btn-block mt-auto" href="{{ route('appVariable.show', $database->App) }}">Configurar variáveis</a>
            </x-section-card>
        </div>
    </div>
@endsection
