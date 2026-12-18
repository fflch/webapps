@extends('main')
@section('content')
    <x-page-header icon="fas fa-plus" title="Nova imagem" subtitle="Cadastro de imagem Docker">
        <a class="btn btn-outline-secondary" href="{{ route('dockerimages.index') }}"><i class="fas fa-arrow-left mr-1"></i> Voltar</a>
    </x-page-header>

    <x-section-card>
        <form action="{{ route('dockerimages.store') }}" method="post">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="name">Nome</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                        value="{{ old('name') }}" placeholder="sites" required>
                </div>
                <div class="form-group col-md-5">
                    <label for="path">Imagem Docker</label>
                    <input type="text" class="form-control secret @error('path') is-invalid @enderror" id="path" name="path"
                        value="{{ old('path') }}" placeholder="ghcr.io/fflch/sites" required>
                    <small class="form-text text-muted">Sem a tag: a versão é definida em cada app.</small>
                </div>
            </div>
            <button type="submit" class="btn btn-outline-success mr-2"><i class="fas fa-check mr-1"></i> Salvar</button>
            <a class="btn btn-outline-secondary" href="{{ route('dockerimages.index') }}">Cancelar</a>
        </form>
    </x-section-card>
@endsection
