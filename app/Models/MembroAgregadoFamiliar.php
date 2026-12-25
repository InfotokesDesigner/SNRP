<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembroAgregadoFamiliar extends Model
{
    use Auditable;

    protected $table = 'membros_agregados_familiares';

    protected $fillable = [
        'agregado_familiar_id',
        'pessoa_id',
        'parentesco',
        'data_entrada',
        'data_saida',
        'ativo',
        'observacao',
    ];

    protected $casts = [
        'data_entrada' => 'date',
        'data_saida' => 'date',
        'ativo' => 'boolean',
    ];

    /**
     * Define o módulo da auditoria.
     */
    public function getAuditoriaModulo(): string
    {
        return 'membros_agregados_familiares';
    }

    /**
     * Agregado familiar a que pertence.
     */
    public function agregadoFamiliar(): BelongsTo
    {
        return $this->belongsTo(
            AgregadoFamiliar::class,
            'agregado_familiar_id'
        );
    }

    /**
     * Pessoa associada ao agregado.
     */
    public function pessoa(): BelongsTo
    {
        return $this->belongsTo(
            Pessoa::class,
            'pessoa_id'
        );
    }
}