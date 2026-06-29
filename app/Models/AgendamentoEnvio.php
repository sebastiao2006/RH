<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgendamentoEnvio extends Model
{
    protected $table = 'agendamentos_envio';

    protected $fillable = [
        'empresa_id',
        'tipo',
        'dia_envio',
        'hora_envio', // ← adiciona
        'email_destino',
        'formato',
        'ativo',
        'ultimo_envio',
        'ultimo_erro',
    ];

    protected $casts = [
        'ativo'        => 'boolean',
        'ultimo_envio' => 'datetime',
    ];

    /* ── Relações ── */

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    /* ── Helpers ── */

    /**
     * Devolve array de emails limpos
     */
    public function emailsArray(): array
    {
        return array_filter(
            array_map('trim', explode(',', $this->email_destino))
        );
    }

    /**
     * Verifica se deve ser executado hoje
     */
    public function deveExecutarHoje(): bool
    {
        return $this->ativo && (int) now()->format('j') === (int) $this->dia_envio;
    }
}