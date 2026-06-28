<?php

namespace App\Mail;

use App\Models\Empresa;
use App\Models\FolhaSalario;
use App\Traits\RegistaEmailLog;          // ← novo
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SalarySheetMail extends Mailable
{
    use Queueable, SerializesModels, RegistaEmailLog;  // ← adicionado RegistaEmailLog

    // ── Propriedades do log (lidas pelo trait) ──────────────────────────────
    protected string $logTipo = 'folha_salario';

    public Empresa      $empresa;
    public FolhaSalario $folha;
    public string       $caminho;

    public function __construct(Empresa $empresa, FolhaSalario $folha, string $caminho)
    {
        $this->empresa = $empresa;
        $this->folha   = $folha;
        $this->caminho = $caminho;
    }

    public function build(): self
    {
        return $this
            ->subject('Folha de Salário — ' . $this->empresa->nome)
            ->view('emails.salary_sheet')
            ->attach($this->caminho, [
                'as'   => 'folha-salario-' . $this->empresa->nome . '.pdf',
                'mime' => 'application/pdf',
            ]);
    }
}

/*
|──────────────────────────────────────────────────────────────────────────────
| EXEMPLO DE USO NO CONTROLLER (ex: FolhaSalarioController)
|──────────────────────────────────────────────────────────────────────────────
|
|   use App\Mail\SalarySheetMail;
|
|   $mailable = new SalarySheetMail($empresa, $folha, $caminhoPdf);
|
|   try {
|       $mailable->enviarERegistar(
|           destinatarioEmail: $empresa->email,
|           destinatarioNome:  $empresa->nome,
|           referencia:        $folha,
|       );
|
|       return back()->with('sucesso', 'Folha de salário enviada!');
|
|   } catch (\Throwable $e) {
|       return back()->with('erro', 'Falha no envio: ' . $e->getMessage());
|   }
|
*/
