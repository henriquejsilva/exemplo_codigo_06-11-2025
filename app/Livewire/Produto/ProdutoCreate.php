<?php

namespace App\Livewire\Produto;

use App\Models\ProdutoCreate as ModelsProdutoCreate;
use Livewire\Component;

class ProdutoCreate extends Component
{
    public $nome;
    public $quantidade;
    public $valor;
    public $descricao;
    public $preco;
    public $quantidade_minima;

    public function store(){

        ModelsProdutoCreate::create([
            'nome' => $this->nome,
            'quantidade' => $this->quantidade,
            'valor' => $this->valor,
            'descricao' => $this->descricao,
            'preco' => $this->preco,
            'quantidade_minima' => $this->quantidade_minima
        ]);

        session()->flash('success', 'Cadastrado');
    }

    public function render()
    {
        return view('livewire.produto.produto-create');
    }
}
