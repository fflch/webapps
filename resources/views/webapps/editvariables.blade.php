@extends('main')
@section('content')
    @php($marcadores = ['dbhost' => 'host', 'dbport' => 'porta', 'dbname' => 'nome do banco', 'dbuser' => 'usuário', 'dbpassword' => 'senha', 'dbdriver' => 'tipo'])

    <x-page-header icon="fas fa-sliders-h" title="Variáveis de ambiente" :subtitle="$webapp->dominio">
        <a class="btn btn-outline-secondary" href="{{ route('webapps.show', $webapp) }}"><i class="fas fa-arrow-left mr-1"></i> Voltar para o app</a>
    </x-page-header>

    @unless ($hasAllVariables)
        <div class="alert alert-warning d-flex align-items-center">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <span class="mr-auto">A imagem tem variáveis novas que ainda não estão neste app.</span>
            <a class="btn btn-sm btn-warning" href="{{ route('appVariable.refresh', $webapp) }}">Trazer variáveis novas</a>
        </div>
    @endunless

    <div class="row">
        <div class="col-lg-8 mb-4">
            <x-section-card icon="fas fa-list" color="info" heading="Valores">
                @if ($webapp->appVariables->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-sliders-h"></i>
                        A imagem deste app não declara variáveis.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-card">
                            <thead>
                                <tr>
                                    <th style="width: 35%">Variável</th>
                                    <th>Valor</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($webapp->appVariables as $variable)
                                    <tr>
                                        <td>
                                            <code>{{ $variable->imageVariable->name }}</code>
                                            @if (blank($variable->value))
                                                <span class="badge badge-warning ml-1">vazia</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form method="post" action="{{ route('appVariable.update', $variable) }}">
                                                @csrf
                                                @method('PUT')
                                                <div class="input-group">
                                                    <input aria-label="{{ $variable->imageVariable->name }}" name="value" type="text"
                                                        class="form-control secret" value="{{ $variable->value }}">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-success" type="submit">
                                                            <i class="fas fa-check mr-1"></i> Salvar
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-section-card>
        </div>

        <div class="col-lg-4 mb-4">
            <x-section-card icon="fas fa-database" color="primary" heading="Dados de banco">
                <p class="small text-muted">
                    Use um destes marcadores como valor para preencher com os dados do banco do app
                    na hora de publicar:
                </p>
                <ul class="list-unstyled small mb-3">
                    @foreach ($marcadores as $marcador => $descricao)
                        <li class="d-flex justify-content-between border-bottom py-1">
                            <code>{{ '{' . '{' . $marcador . '}' . '}' }}</code>
                            <span class="text-muted">{{ $descricao }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="small text-muted mb-0">
                    Sem nome, usa o primeiro banco do app. Para escolher outro, informe o nome:
                    <code>{{ '{' . '{dbpassword:nome_do_banco}' . '}' }}</code>.
                </p>
            </x-section-card>
        </div>
    </div>
@endsection
