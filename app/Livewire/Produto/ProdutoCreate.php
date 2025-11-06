<?php

namespace App\Livewire\Produto;

use Livewire\Component;

class ProdutoCreate extends Component
{
    public $nome;
    public $quantidade;
    public $valor;

    protected $rules = [
        'name' => 'required',
        'quantidade' => 'required|integer',
        'valor' => 'required|decimal'
    ];

    protected $messages = [
        'name.required' => 'Campo Obrigatório',
        'quantidade.required' => 'Campo Obrigatório',
        'quantidade.integer' => 'O campo é necessario com um número inteiro',
        'valor.required' => 'Campo Obrigatório',
        'valor.decimal' => 'O número deve estar em decimal'
    ];

    public function store(){
        $this->validate();

        ProdutoCreate::create([
            'nome' => $this->nome,
            'quantidade' => $this->quantidade,
            'valor' => $this->valor,
        ]);

        session()->flash('success', 'Cadastrado');
    }

    public function render()
    {
        return view('livewire.produto.produto-create');
    }
}
