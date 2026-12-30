<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patrimonio extends Model
{
    use Auditable;

    protected $fillable = [
    'codigo',
    'tipo_patrimonio_id',
    'pessoa_id',
    'instituicao_id',
    'nome',
    'descricao',
    'forma_aquisicao',
    'descricao_aquisicao',
    'localizacao',
    'latitude',
    'longitude',
    'qr_code',
    'estado',
];

    public function getAuditoriaModulo(): string
    {
        return 'patrimonios';
    }

    public function tipoPatrimonio(): BelongsTo
    {
        return $this->belongsTo(TipoPatrimonio::class);
    }

    public function pessoa(): BelongsTo
    {
        return $this->belongsTo(Pessoa::class);
    }

    public function instituicao(): BelongsTo
    {
        return $this->belongsTo(Instituicao::class);
    }

    public function transferencias(): HasMany
    {
        return $this->hasMany(TransferenciaPatrimonial::class);
    }

    public function fotografias(): HasMany
    {
        return $this->hasMany(FotografiaPatrimonio::class);
    }

    public function titularidades(): HasMany
    {
        return $this->hasMany(TitularidadePatrimonial::class);
    }

    public function titularidadesAtivas(): HasMany
    {
        return $this->hasMany(TitularidadePatrimonial::class)
            ->where('ativo', true);
    }
}