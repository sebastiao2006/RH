<?php

namespace App\Mail;

use App\Models\Recibo;
use App\Models\Funcionario;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public Recibo $recibo;
    public Funcionario $funcionario;
    public string $caminho;

    public function __construct(Recibo $recibo, Funcionario $funcionario, string $caminho)
    {
        $this->recibo      = $recibo;
        $this->funcionario = $funcionario;
        $this->caminho     = $caminho;
    }

    public function build(): self
    {
        $nomeAnexo = 'recibo-' . $this->funcionario->nome
                   . '-' . $this->recibo->mes->format('Y-m') . '.pdf';

        return $this
            ->subject('Recibo de Vencimento – ' . $this->recibo->mes->translatedFormat('F Y'))
            ->html(
                'Prezado(a) ' . $this->funcionario->nome . ',<br><br>' .
                'Segue em anexo o seu recibo de vencimento referente a <strong>' .
                $this->recibo->mes->translatedFormat('F Y') . '</strong>.<br><br>Cumprimentos.'
            )
            ->attach($this->caminho, [
                'as'   => $nomeAnexo,
                'mime' => 'application/pdf',
            ]);
    }
}