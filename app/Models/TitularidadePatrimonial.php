<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TitularidadePatrimonial extends Model
{
    use Auditable;

    protected $table = 'titularidades_patrimoniais';

    protected $fillable = [
        'patrimonio_id',
        'pessoa_id',
        'agregado_familiar_id',
        'percentagem',
        'titular_principal',
        'data_inicio',
        'data_fim',
        'ativo',
        'observacao',
    ];

    protected $casts = [
        'percentagem' => 'decimal:2',
        'titular_principal' => 'boolean',
        'data_inicio' => 'date',
        'data_fim' => 'date',
        'ativo' => 'boolean',
    ];

    public function getAuditoriaModulo(): string
    {
        return 'titularidades_patrimoniais';
    }

    public function patrimonio(): BelongsTo
    {
        return $this->belongsTo(Patrimonio::class);
    }

    public function pessoa(): BelongsTo
    {
        return $this->belongsTo(Pessoa::class);
    }

    public function agregadoFamiliar(): BelongsTo
    {
        return $this->belongsTo(AgregadoFamiliar::class);
    }
}