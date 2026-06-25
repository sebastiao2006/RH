{{--
    ============================================================
    BOTÃO "ENVIAR FOLHA DE SALÁRIO"
    Adicione este snippet na view onde existe o botão "Gerar Folha de Salário".
    ============================================================
--}}

{{-- ── Mensagens de feedback (adicione UMA VEZ no topo da página, se ainda não existir) ── --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
    </div>
@endif

{{-- ── Botão "Enviar Folha de Salário" ── --}}
{{-- Coloque este formulário JUNTO ao botão "Gerar Folha de Salário" existente --}}
<form action="{{ route('empresa.enviar-folha', $empresa->id) }}" method="POST" class="d-inline">
    @csrf
    <button type="submit"
            class="btn btn-outline-primary"
            onclick="return confirm('Enviar a folha de salário por e-mail para {{ $empresa->email ?? 'e-mail não cadastrado' }}?')"
            @if(empty($empresa->email)) disabled title="A empresa não possui e-mail cadastrado" @endif>
        <i class="bi bi-envelope-arrow-up me-1"></i>
        Enviar Folha de Salário
    </button>
</form>