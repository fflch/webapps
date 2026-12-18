@extends('main')
@section('content')
    <x-page-header icon="fas fa-sliders-h" :title="'Variáveis de ' . $image->name" subtitle="Imagem Docker">
        <a class="btn btn-outline-secondary" href="{{ route('dockerimages.show', $image) }}"><i class="fas fa-arrow-left mr-1"></i> Voltar para a imagem</a>
    </x-page-header>

    <div class="row">
        <div class="col-lg-7">
            @include('dockerimages.partials.variables', ['image' => $image, 'variables' => $variables])
        </div>
    </div>
@endsection
