<?php

namespace App\Livewire\Produtos;

use App\Models\Produto;
use Livewire\Component;

class ProdutoIndex extends Component
{
    public function delete($id)
    {
        $produto = Produto::find($id);
        $this->authorize('delete', $produto);
        $produto->delete();

        session()->flash('status', 'Deletado com sucesso!');
        $this->redirect('produtos.produto-index');
    }

    public function render()
    {
        $produtos = Produto::all();
        return view('livewire.produtos.produto-index', compact('produtos'));
    }
}
