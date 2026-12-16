@extends('main')
@section('content')
    <div class="card">
        <div class="card-header">
            <h1 class="card-text">{{ $webapp->name }}</h1>
        </div>
        <div class="card-body">
            <b>Domínio: </b>
            <p>{{ $webapp->dominio }}</p>
            <b>Imagem:</b>
            <p>{{ $webapp->dockerImage->name }}</p>
            <b>Versão:</b>
            <p>{{ $webapp->version }}</p>
            <b>Justificativa:</b>
            <p class="card-text">{{ $webapp->justificativa }}</p>
            <b>Solicitante: </b>
            <p>{{ $webapp->user->name }}</p>
        </div>

        <div class="card-body d-flex justify-content-center">
            <div class="card w-25 mr-4">
                <div class="card-header">
                    <p class="mb-0">
                        <b>Banco de Dados</b>
                    </p>
                </div>
                <div class="card-body d-flex flex-column">
                    <a href="{{ route('webapps.databases', $webapp) }}" class="btn btn-primary">Gerenciar bancos de
                        dados</a>
                    <br>
                </div>
            </div>
            <div class="card w-25 mr-4">
                <div class="card-header">
                    <p class="mb-0">
                        <b>Bucket</b>
                    </p>
                </div>
                <div class="card-body d-flex flex-column">
                  @isset ($webapp->Bucket->key_id)
                        <p>Nome: {{ $webapp->Bucket->bucket_name}} </p>
                        <p>Key Id: {{ $webapp->Bucket->key_id}} </p>
                        <p>Key Secret: {{ $webapp->Bucket->key_secret}} </p>
                    @else
                    <form class="d-flex flex-column" action="{{ route('bucket.store', $webapp->id) }}" method="post">
                            @csrf
                            @method('POST')
                            <button type="submit" class="btn btn-primary">Criar Bucket</button>
                        </form>
                    @endif
                    <br>
                </div>
            </div>
            <div class="card w-25">
                <div class="card-header">
                    <p class="mb-0">
                        <b>Aplicação</b>
                    </p>
                </div>
                <div class="card-body d-flex flex-column">
                    <a class="btn btn-primary mb-3" href="/webapps/{{ $webapp->id }}/edit">Alterar imagem docker</a>
                    <a class="btn btn-primary mb-3" href="{{ route('appVariable.show', $webapp->id) }}">Configurar
                        variáveis de
                        ambiente</a>
                    @if ($webapp->stack)
                        <form method="post" action="{{ route('portainer.update', $webapp) }}" class="d-flex flex-column"
                            onsubmit="return confirm('Atualizar a aplicação no Portainer com a imagem, versão e variáveis atuais?')">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-primary">Atualizar aplicação</button>
                        </form>
                    @else
                        <form method="post" action="{{ route('portainer.store', $webapp) }}" class="d-flex flex-column"
                            onsubmit="return confirm('Publicar a aplicação no Portainer?')">
                            @csrf
                            <button type="submit" class="btn btn-primary">Publicar aplicação</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
