{{--
    ============================================================
    BOTÃO "ENVIAR RECIBO"
    Adicione este snippet na view onde existe o botão "Gerar Recibo".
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

{{-- ── Botão "Enviar Recibo" ── --}}
{{-- Coloque este formulário JUNTO ao botão "Gerar Recibo" existente --}}
@php
    $emailFuncionario = $funcionario->email ?? $funcionario->empresa->email ?? null;
@endphp

<form action="{{ route('funcionario.enviar-recibo', $funcionario->id) }}" method="POST" class="d-inline">
    @csrf
    <button type="submit"
            class="btn btn-outline-success"
            onclick="return confirm('Enviar o recibo por e-mail para {{ $emailFuncionario ?? 'e-mail não cadastrado' }}?')"
            @if(empty($emailFuncionario)) disabled title="O funcionário não possui e-mail cadastrado" @endif>
        <i class="bi bi-envelope-arrow-up me-1"></i>
        Enviar Recibo
    </button>
</form>