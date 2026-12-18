{{-- Gestão das variáveis de ambiente que a imagem declara. Espera $image e $variables. --}}
<x-section-card icon="fas fa-sliders-h" color="info" heading="Variáveis de ambiente">
    <x-slot:badge>
        <span class="badge badge-pill badge-info">{{ $variables->count() }}</span>
    </x-slot:badge>

    <form class="mb-3" method="post" action="{{ route('imageVariable.store') }}">
        @csrf
        <input type="hidden" name="image_id" value="{{ $image->id }}">
        <div class="input-group">
            <input class="form-control secret @error('name') is-invalid @enderror" type="text" name="name"
                value="{{ old('name') }}" placeholder="NOME_DA_VARIAVEL" aria-label="Nome da variável" required>
            <div class="input-group-append">
                <button class="btn btn-outline-success" type="submit"><i class="fas fa-plus mr-1"></i> Adicionar</button>
            </div>
        </div>
        <small class="form-text text-muted">A variável é adicionada a todos os apps que usam esta imagem.</small>
    </form>

    @if ($variables->isEmpty())
        <div class="empty-state"><i class="fas fa-sliders-h"></i>Nenhuma variável declarada.</div>
    @else
        <ul class="list-group list-group-flush">
            @foreach ($variables as $variable)
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <code>{{ $variable->name }}</code>
                    <form action="{{ route('imageVariable.destroy', $variable) }}" method="post"
                        onsubmit="return confirm('Remover a variável {{ $variable->name }}? Os valores dela nos apps também serão apagados.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Remover"><i class="fas fa-trash-alt"></i></button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</x-section-card>
