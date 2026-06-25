<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class PaymentReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $funcionario;
    public $recibo;
    public string $pdfPath;

    /**
     * Create a new message instance.
     */
    public function __construct($funcionario, $recibo, string $pdfPath)
    {
        $this->funcionario = $funcionario;
        $this->recibo      = $recibo;
        $this->pdfPath     = $pdfPath;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Recibo de Pagamento — ' . $this->funcionario->nome,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.payment_receipt',
            with: [
                'funcionario' => $this->funcionario,
                'recibo'      => $this->recibo,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->pdfPath)
                ->as('recibo_pagamento_' . $this->funcionario->nome . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}