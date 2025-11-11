<?php

namespace App\Livewire\Produto;

use Livewire\Component;

class ProdutoIndex extends Component
{

    public $search = '';
    
    public function render()
    {
        $produtos = ProdutoIndex::where('nome', 'like', '%'.$this->search.'%')->get();
        return view('livewire.produto.produto-index');
    }

    public function delete($Id){
        $produtos = ProdutoIndex::find($Id);

        if($produtos){
            $produtos->delete();
            session()->flash('success', 'Excuído');
        }
    }
}
