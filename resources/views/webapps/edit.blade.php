@extends('main')
@section('content')
    <x-page-header icon="fas fa-pen" :title="'Editar ' . $webapp->name" :subtitle="$webapp->dominio">
        <a class="btn btn-outline-secondary" href="{{ route('webapps.show', $webapp) }}"><i class="fas fa-arrow-left mr-1"></i> Voltar para o app</a>
    </x-page-header>

    <x-section-card>
        <div class="alert alert-light border small">
            <i class="fas fa-info-circle text-info mr-1"></i>
            Trocar a imagem recria as variáveis de ambiente do app a partir da nova imagem.
            Depois de salvar, use <b>Atualizar aplicação</b> para aplicar as mudanças no Portainer.
        </div>
        <form method="post" action="{{ route('webapps.update', $webapp) }}">
            @csrf
            @method('PUT')
            @include('webapps.partials.form')
        </form>
    </x-section-card>
@endsection
