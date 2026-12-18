{{-- Formulário de app (criação e edição). Espera $webapp e $docker_images. --}}
<div class="form-row">
    <div class="form-group col-md-6">
        <label for="name">Nome</label>
        <div class="input-group">
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                value="{{ old('name', $webapp->name) }}" placeholder="meusite" required>
            <div class="input-group-append"><span class="input-group-text">.fflch.usp.br</span></div>
        </div>
        <small class="form-text text-muted">Define o domínio da aplicação.</small>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="image_id">Imagem Docker</label>
        <select class="form-control @error('image_id') is-invalid @enderror" name="image_id" id="image_id" required>
            <option value="">Selecione a imagem</option>
            @foreach ($docker_images as $image)
                <option value="{{ $image->id }}" @selected(old('image_id', $webapp->image_id) == $image->id)>
                    {{ $image->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-2">
        <label for="version">Versão</label>
        <input class="form-control @error('version') is-invalid @enderror" type="text" id="version" name="version"
            value="{{ old('version', $webapp->version) }}" placeholder="1.0.0" required>
    </div>
</div>

<div class="form-group">
    <label for="justificativa">Justificativa</label>
    <textarea class="form-control @error('justificativa') is-invalid @enderror" id="justificativa" name="justificativa"
        rows="3" required>{{ old('justificativa', $webapp->justificativa) }}</textarea>
</div>

<div class="d-flex">
    <button class="btn btn-outline-success mr-2" type="submit"><i class="fas fa-check mr-1"></i> Salvar</button>
    <a class="btn btn-outline-secondary" href="{{ $webapp->exists ? route('webapps.show', $webapp) : route('webapps.index') }}">Cancelar</a>
</div>
