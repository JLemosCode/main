@props(['action', 'confirm' => 'Remover este item?'])
<form method="POST" action="{{ $action }}" class="inline" onsubmit="return confirm(@js($confirm))">
    @csrf @method('DELETE')
    <button class="adm-del">Remover</button>
</form>
