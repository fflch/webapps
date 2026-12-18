@extends('main')
@section('content')
    <x-page-header icon="fas fa-pen" :title="'Editar ' . $docker_image->name" subtitle="Imagem Docker">
        <a class="btn btn-outline-secondary" href="{{ route('dockerimages.show', $docker_image) }}"><i class="fas fa-arrow-left mr-1"></i> Voltar</a>
    </x-page-header>

    <x-section-card>
        <form action="{{ route('dockerimages.update', $docker_image) }}" method="post">
            @csrf
            @method('PATCH')
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="name">Nome</label>
                    <input type="text" class="form-control" id="name" value="{{ $docker_image->name }}" disabled>
                </div>
                <div class="form-group col-md-5">
                    <label for="path">Imagem Docker</label>
                    <input type="text" class="form-control secret @error('path') is-invalid @enderror" id="path" name="path"
                        value="{{ old('path', $docker_image->path) }}" placeholder="ghcr.io/fflch/sites" required>
                    <small class="form-text text-muted">Sem a tag: a versão é definida em cada app.</small>
                </div>
            </div>
            <button type="submit" class="btn btn-outline-success mr-2"><i class="fas fa-check mr-1"></i> Salvar</button>
            <a class="btn btn-outline-secondary" href="{{ route('dockerimages.show', $docker_image) }}">Cancelar</a>
        </form>
    </x-section-card>
@endsection
