<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FolhaSalario extends Model
{
    protected $table = 'folhas_salario'; // ← adicione esta linha

    protected $fillable = ['empresa_id', 'mes', 'gerado_em'];
    protected $casts    = ['gerado_em' => 'datetime'];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function itens()
    {
        return $this->hasMany(FolhaSalarioItem::class);
    }


}