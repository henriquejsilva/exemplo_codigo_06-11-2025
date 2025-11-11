<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movimentacao extends Model
{
     use HasFactory;

    protected $fillable = [
        'produto_id',
        'tipo',
        'preco',
        'quantidade',
        'data_movimentacao'
    ];

    public function produto(){
        return $this->belongsTo(ProdutoCreate::class);
    }
}
