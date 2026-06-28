<?php

namespace App\Traits;

use App\Models\EmailLog;
use Throwable;

/**
 * Trait RegistaEmailLog
 *
 * Adiciona este trait a qualquer Mailable para que o envio
 * seja automaticamente registado na tabela email_logs.
 *
 * Uso mínimo numa classe Mailable:
 *
 *   use App\Traits\RegistaEmailLog;
 *
 *   class PaymentReceiptMail extends Mailable
 *   {
 *       use Queueable, SerializesModels, RegistaEmailLog;
 *
 *       // Defina estas propriedades para preencher o log:
 *       protected string $logTipo          = 'recibo';
 *       protected ?string $logDestinatarioNome = null; // opcional
 *
 *       // Se quiser ligar a um modelo (Recibo, FolhaSalario…):
 *       protected ?Model $logReferencia    = null;
 *   }
 *
 * E no controller, em vez de Mail::to(...)->send(...)
 * use Mail::to(...)->sendERegistar(...):
 *
 *   $mailable->enviarERegistar(
 *       destinatarioEmail: $funcionario->email,
 *       destinatarioNome:  $funcionario->nome,
 *       referencia:        $recibo,    // opcional
 *   );
 */
trait RegistaEmailLog
{
    /**
     * Envia o Mailable e regista o resultado na caixa de email.
     *
     * @param  string       $destinatarioEmail
     * @param  string|null  $destinatarioNome
     * @param  \Illuminate\Database\Eloquent\Model|null  $referencia
     * @return EmailLog
     */
    public function enviarERegistar(
        string $destinatarioEmail,
        ?string $destinatarioNome = null,
        ?\Illuminate\Database\Eloquent\Model $referencia = null
    ): EmailLog {
        // Constrói o mailable para poder ler assunto e corpo
        $built = $this->build();

        $assunto   = $built->subject ?? '';
        $nomeAnexo = null;
        $caminho   = null;

        if (! empty($built->attachments)) {
            $primeiro  = $built->attachments[0];
            $caminho   = $primeiro['file']    ?? null;
            $nomeAnexo = $primeiro['options']['as'] ?? ($caminho ? basename($caminho) : null);
        }

        $tipo = property_exists($this, 'logTipo') ? $this->logTipo : 'outro';

        // Corpo em texto/html
        $corpo = null;
        if (property_exists($built, 'html') && $built->html) {
            $corpo = $built->html;
        } elseif ($built->view) {
            try {
                $corpo = view($built->view, $built->buildViewData())->render();
            } catch (Throwable) {
                $corpo = null;
            }
        }

        $dadosLog = [
            'tipo'               => $tipo,
            'destinatario_email' => $destinatarioEmail,
            'destinatario_nome'  => $destinatarioNome,
            'assunto'            => $assunto,
            'corpo'              => $corpo,
            'nome_anexo'         => $nomeAnexo,
            'caminho_anexo'      => $caminho,
            'status'             => 'pendente',
            'enviado_por'        => auth()->id(),
        ];

        if ($referencia) {
            $dadosLog['referencia_type'] = get_class($referencia);
            $dadosLog['referencia_id']   = $referencia->getKey();
        }

        $log = EmailLog::create($dadosLog);

        try {
            \Illuminate\Support\Facades\Mail::to($destinatarioEmail, $destinatarioNome)
                ->send($this);

            $log->update(['status' => 'enviado', 'enviado_em' => now()]);
        } catch (Throwable $e) {
            $log->update([
                'status' => 'falhou',
                'erro'   => $e->getMessage(),
            ]);

            throw $e; // Re-lança para que o controller possa tratar
        }

        return $log;
    }
}
