<?php
namespace App\Models;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function patrimonios(): HasMany
    {
        return $this->hasMany(Patrimonio::class);
    }

    public function transferenciasComoAnterior(): HasMany
    {
        return $this->hasMany(
            TransferenciaPatrimonial::class,
            'proprietario_anterior_id'
        );
    }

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
        return $this->belongsTo(Municipio::class, 'municipio_naturalidade_id');
    }

    /**
     * Município de residência.
     */
    public function municipioResidencia(): BelongsTo
    {
        return $this->belongsTo(Municipio::class, 'municipio_residencia_id');
    }

    /**
     * Cônjuge associado à pessoa.
     */
    public function conjuge(): BelongsTo
    {
        return $this->belongsTo(Pessoa::class, 'conjuge_id');
    }

    /**
     * Pessoas que indicaram esta pessoa como cônjuge.
     */
    public function pessoasQueMeTemComoConjuge(): HasMany
    {
        return $this->hasMany(Pessoa::class, 'conjuge_id');
    }
}
