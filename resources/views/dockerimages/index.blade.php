@extends('main')
@section('content')
    <x-page-header icon="fab fa-docker" title="Imagens Docker" subtitle="Imagens disponíveis para os apps">
        <a class="btn btn-outline-success" href="{{ route('dockerimages.create') }}"><i class="fas fa-plus mr-1"></i> Nova imagem</a>
    </x-page-header>

    <x-section-card>
        @if ($docker_images->isEmpty())
            <div class="empty-state">
                <i class="fab fa-docker"></i>
                Nenhuma imagem cadastrada.
                <div class="mt-3"><a class="btn btn-outline-success" href="{{ route('dockerimages.create') }}">Cadastrar a primeira imagem</a></div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover table-card">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Imagem</th>
                            <th>Variáveis</th>
                            <th>Apps</th>
                            <th class="text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($docker_images as $image)
                            <tr>
                                <td><a href="{{ route('dockerimages.show', $image) }}" class="font-weight-bold text-body">{{ $image->name }}</a></td>
                                <td><code class="small">{{ $image->path }}</code></td>
                                <td><span class="badge badge-pill badge-info">{{ $image->image_variables_count }}</span></td>
                                <td><span class="badge badge-pill badge-secondary">{{ $image->apps_count }}</span></td>
                                <td class="text-right text-nowrap">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('dockerimages.show', $image) }}"><i class="fas fa-eye mr-1"></i> Ver</a>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('dockerimages.edit', $image) }}"><i class="fas fa-pen mr-1"></i> Editar</a>
                                    <form class="d-inline" method="post" action="{{ route('dockerimages.destroy', $image) }}"
                                        onsubmit="return confirm('Excluir a imagem {{ $image->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir"
                                            @disabled($image->apps_count > 0)
                                            @if ($image->apps_count > 0) data-toggle="tooltip" title="Usada por {{ $image->apps_count }} app(s)" @endif>
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-section-card>
@endsection
