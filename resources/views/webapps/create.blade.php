@extends('main')
@section('content')
    <x-page-header icon="fas fa-plus" title="Novo app" subtitle="Solicitação de uma nova aplicação">
        <a class="btn btn-outline-secondary" href="{{ route('webapps.index') }}"><i class="fas fa-arrow-left mr-1"></i> Voltar</a>
    </x-page-header>

    <x-section-card>
        <form method="post" action="{{ route('webapps.store') }}">
            @csrf
            @include('webapps.partials.form')
        </form>
    </x-section-card>
@endsection
