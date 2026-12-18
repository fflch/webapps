{{-- Botão que copia o valor do campo #target. Parâmetro: target --}}
<button type="button" class="btn btn-outline-secondary" title="Copiar"
    onclick="const b = this; navigator.clipboard.writeText(document.getElementById('{{ $target }}').value).then(() => { b.innerHTML = '<i class=&quot;fas fa-check text-success&quot;></i>'; setTimeout(() => b.innerHTML = '<i class=&quot;far fa-copy&quot;></i>', 1500); });">
    <i class="far fa-copy"></i>
</button>
