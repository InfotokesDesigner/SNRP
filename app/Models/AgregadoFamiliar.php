<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AgregadoFamiliar extends Model
{
    use Auditable;

    protected $table = 'agregados_familiares';

    protected $fillable = [
        'codigo',
        'nome',
        'responsavel_id',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    /**
     * Define o módulo da auditoria.
     */
    public function getAuditoriaModulo(): string
    {
        return 'agregados_familiares';
    }

    /**
     * Responsável pelo agregado familiar.
     */
    public function responsavel(): BelongsTo
    {
        return $this->belongsTo(
            Pessoa::class,
            'responsavel_id'
        );
    }

    /**
     * Histórico de membros do agregado.
     */
    public function membros(): HasMany
    {
        return $this->hasMany(
            MembroAgregadoFamiliar::class,
            'agregado_familiar_id'
        );
    }

    /**
     * Pessoas que pertencem actualmente ao agregado.
     */
    public function pessoas(): BelongsToMany
    {
        return $this->belongsToMany(
            Pessoa::class,
            'membros_agregados_familiares',
            'agregado_familiar_id',
            'pessoa_id'
        )
        ->withPivot([
            'parentesco',
            'data_entrada',
            'data_saida',
            'ativo',
            'observacao',
        ])
        ->withTimestamps()
        ->wherePivot('ativo', true);
    }

    public function titularidadesPatrimoniais(): HasMany
{
    return $this->hasMany(TitularidadePatrimonial::class);
}

public function titularidadesAtivas(): HasMany
{
    return $this->hasMany(TitularidadePatrimonial::class)
        ->where('ativo', true);
}
}