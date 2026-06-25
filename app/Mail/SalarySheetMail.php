<?php

namespace App\Mail;

use App\Models\Empresa;
use App\Models\FolhaSalario;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SalarySheetMail extends Mailable
{
    use Queueable, SerializesModels;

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