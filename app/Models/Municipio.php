<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Municipio extends Model
{
    protected $fillable = [
        'provincia_id',
        'codigo',
        'nome',
        'ativo',
    ];

    public function provincia(): BelongsTo
    {
        return $this->belongsTo(Provincia::class);
    }

    public function pessoasNaturais(): HasMany
    {
        return $this->hasMany(Pessoa::class, 'municipio_naturalidade_id');
    }

    public function pessoasResidentes(): HasMany
    {
        return $this->hasMany(Pessoa::class, 'municipio_residencia_id');
    }
}
