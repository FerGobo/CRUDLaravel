<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    use HasFactory;

    protected $table = 'produtos';

    protected $fillable = [
        'fornecedor_id',
        'nome',
        'codigo_sku',
        'descricao',
        'categoria',
        'preco_custo',
        'preco_venda',
        'estoque',
        'estoque_minimo',
        'ativo',
    ];

    protected $casts = [
        'ativo'          => 'boolean',
        'preco_custo'    => 'decimal:2',
        'preco_venda'    => 'decimal:2',
        'estoque'        => 'integer',
        'estoque_minimo' => 'integer',
    ];
    public function fornecedor()
    {
        return $this->belongsTo(Fornecedor::class, 'fornecedor_id');
    }

    public function getEstoqueBaixoAttribute(): bool
    {
        return $this->estoque <= $this->estoque_minimo;
    }

    public function getMargemLucroAttribute(): float
    {
        if ($this->preco_custo == 0) return 0;
        return round((($this->preco_venda - $this->preco_custo) / $this->preco_custo) * 100, 2);
    }
}
