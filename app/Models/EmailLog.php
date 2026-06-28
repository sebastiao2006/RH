<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Builder;

class EmailLog extends Model
{
    protected $table = 'email_logs';

    protected $fillable = [
        'tipo',
        'destinatario_nome',
        'destinatario_email',
        'assunto',
        'corpo',
        'nome_anexo',
        'caminho_anexo',
        'referencia_type',
        'referencia_id',
        'status',
        'erro',
        'enviado_por',
        'enviado_em',
    ];

    protected $casts = [
        'enviado_em' => 'datetime',
    ];

    // ─── Rótulos legíveis ─────────────────────────────────────────────────────

    public static array $tiposLabel = [
        'recibo'       => 'Recibo de Vencimento',
        'folha_salario'=> 'Folha de Salário',
        'fatura'       => 'Fatura',
        'outro'        => 'Outro',
    ];

    public static array $statusLabel = [
        'enviado'  => 'Enviado',
        'falhou'   => 'Falhou',
        'pendente' => 'Pendente',
    ];

    public static array $statusCor = [
        'enviado'  => 'success',
        'falhou'   => 'danger',
        'pendente' => 'warning',
    ];

    // ─── Relações ─────────────────────────────────────────────────────────────

    public function referencia(): MorphTo
    {
        return $this->morphTo();
    }

    public function enviadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enviado_por');
    }

    // ─── Acessores ────────────────────────────────────────────────────────────

    public function getTipoLabelAttribute(): string
    {
        return self::$tiposLabel[$this->tipo] ?? ucfirst($this->tipo);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::$statusLabel[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusCorAttribute(): string
    {
        return self::$statusCor[$this->status] ?? 'secondary';
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeFiltrarTipo(Builder $query, ?string $tipo): Builder
    {
        return $tipo ? $query->where('tipo', $tipo) : $query;
    }

    public function scopeFiltrarStatus(Builder $query, ?string $status): Builder
    {
        return $status ? $query->where('status', $status) : $query;
    }

    public function scopePesquisar(Builder $query, ?string $termo): Builder
    {
        if (! $termo) return $query;

        return $query->where(function (Builder $q) use ($termo) {
            $q->where('destinatario_email', 'like', "%{$termo}%")
              ->orWhere('destinatario_nome',  'like', "%{$termo}%")
              ->orWhere('assunto',            'like', "%{$termo}%");
        });
    }

    // ─── Método auxiliar estático para registar envios ────────────────────────

    /**
     * Regista um email na caixa de email.
     *
     * @param  array  $dados
     * @return self
     */
    public static function registar(array $dados): self
    {
        return self::create(array_merge([
            'status'    => 'enviado',
            'enviado_em'=> now(),
            'enviado_por' => auth()->id(),
        ], $dados));
    }
}
