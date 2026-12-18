@extends('main')
@section('content')
    <x-page-header icon="fab fa-docker" :title="$docker_image->name">
        <x-slot:subtitleSlot>
            <code>{{ $docker_image->path }}</code>
        </x-slot:subtitleSlot>

        <a class="btn btn-outline-secondary mr-2" href="{{ route('dockerimages.edit', $docker_image) }}"><i class="fas fa-pen mr-1"></i> Editar</a>
        <form method="post" action="{{ route('dockerimages.destroy', $docker_image) }}"
            onsubmit="return confirm('Excluir a imagem {{ $docker_image->name }}?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger" @disabled($docker_image->apps->isNotEmpty())
                title="{{ $docker_image->apps->isNotEmpty() ? 'Imagem usada por apps' : 'Excluir imagem' }}">
                <i class="fas fa-trash-alt mr-1"></i> Excluir
            </button>
        </form>
    </x-page-header>

    <div class="row">
        <div class="col-lg-7 mb-4">
            @include('dockerimages.partials.variables', ['image' => $docker_image, 'variables' => $docker_image->imageVariables])
        </div>
        <div class="col-lg-5 mb-4">
            <x-section-card icon="fas fa-cubes" color="secondary" heading="Apps que usam esta imagem">
                <x-slot:badge>
                    <span class="badge badge-pill badge-secondary">{{ $docker_image->apps->count() }}</span>
                </x-slot:badge>
                @forelse ($docker_image->apps as $app)
                    <a href="{{ route('webapps.show', $app) }}" class="d-flex justify-content-between align-items-center py-2 border-bottom text-body">
                        <span>{{ $app->name }}</span>
                        <span class="badge badge-light border">{{ $app->version }}</span>
                    </a>
                @empty
                    <div class="empty-state"><i class="fas fa-cubes"></i>Nenhum app usa esta imagem.</div>
                @endforelse
            </x-section-card>
        </div>
    </div>
@endsection
