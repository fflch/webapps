{{-- Campo somente leitura com valor oculto, botão de mostrar e de copiar. Parâmetros: id, value, size (opcional: sm) --}}
<div class="input-group {{ ($size ?? null) ? 'input-group-' . $size : '' }}">
    <input type="password" readonly class="form-control secret" id="{{ $id }}" value="{{ $value }}">
    <div class="input-group-append">
        <button type="button" class="btn btn-outline-secondary" title="Mostrar/ocultar"
            onclick="const i = document.getElementById('{{ $id }}'); i.type = i.type === 'password' ? 'text' : 'password'; this.firstElementChild.classList.toggle('fa-eye'); this.firstElementChild.classList.toggle('fa-eye-slash');">
            <i class="fas fa-eye"></i>
        </button>
        @include('partials.copy-button', ['target' => $id])
    </div>
</div>
