<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pessoa extends Model
{
    use Auditable;

    protected $fillable = [
        'user_id',
        'codigo_cidadao',
        'nome_completo',
        'bi',
        'nif',
        'data_nascimento',
        'sexo',
        'telefone',
        'email',
        'morada',
        'fotografia',
        'ativo',

        // Dados complementares
        'nacionalidade',
        'estado_civil',
        'profissao',
        'nome_contacto_urgencia',
        'telefone_contacto_urgencia',
        'conjuge_id',

        // Localização
        'municipio_naturalidade_id',
        'municipio_residencia_id',
    ];

    /**
     * Utilizador associado à pessoa.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Patrimónios da pessoa.
     */
    public function patrimonios(): HasMany
    {
        return $this->hasMany(Patrimonio::class);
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
    /**
     * Transferências em que foi o proprietário anterior.
     */
    public function transferenciasComoAnterior(): HasMany
    {
        return $this->hasMany(
            TransferenciaPatrimonial::class,
            'proprietario_anterior_id'
        );
    }

    /**
     * Transferências em que foi o novo proprietário.
     */
    public function transferenciasComoNovo(): HasMany
    {
        return $this->hasMany(
            TransferenciaPatrimonial::class,
            'novo_proprietario_id'
        );
    }

    /**
     * Município de naturalidade.
     */
    public function municipioNaturalidade(): BelongsTo
    {
        return $this->belongsTo(
            Municipio::class,
            'municipio_naturalidade_id'
        );
    }

    /**
     * Município de residência.
     */
    public function municipioResidencia(): BelongsTo
    {
        return $this->belongsTo(
            Municipio::class,
            'municipio_residencia_id'
        );
    }

    /**
     * Cônjuge associado à pessoa.
     */
    public function conjuge(): BelongsTo
    {
        return $this->belongsTo(
            Pessoa::class,
            'conjuge_id'
        );
    }

    /**
     * Pessoas que indicaram esta pessoa como cônjuge.
     */
    public function pessoasQueMeTemComoConjuge(): HasMany
    {
        return $this->hasMany(
            Pessoa::class,
            'conjuge_id'
        );
    }

    /**
     * Histórico de associações aos agregados familiares.
     */
    public function membrosAgregados(): HasMany
    {
        return $this->hasMany(
            MembroAgregadoFamiliar::class,
            'pessoa_id'
        );
    }

    /**
     * Agregados familiares aos quais pertence actualmente.
     */
    public function agregadosFamiliares(): BelongsToMany
    {
        return $this->belongsToMany(
            AgregadoFamiliar::class,
            'membros_agregados_familiares',
            'pessoa_id',
            'agregado_familiar_id'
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
}