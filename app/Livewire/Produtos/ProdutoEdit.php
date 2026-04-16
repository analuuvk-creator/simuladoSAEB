<?php

namespace App\Livewire\Produtos;

use App\Models\Produto;
use Livewire\Component;

class ProdutoEdit extends Component
{
    public $nome_produto;
    public $valor;
    public $quantidade;
    public $especificacoes;
    public $produtoId;

    public function mount($id) {
        $produto = Produto::find($id);
        $produto->produtoId = $this->id;
        $produto->nome_produto = $this->nome_produto;
        $produto->valor = $this->valor;
        $produto->quantidade = $this->quantidade;
        $produto->especificacoes = $this->especificacoes;
    }

    public function update() {
        $produto = Produto::find();

        $produto->nome_produto = $this->nome_produto;
        $produto->valor = $this->valor;
        $produto->quantidade = $this->quantidade;
        $produto->especificacoes = $this->especificacoes;
        
        $produto->save();

        session()->flash('status', 'Atualizado com sucesso!');
        $this->redirect('produtos.produto-index');
    }

    public function render()
    {
        return view('livewire.produtos.produto-edit');
    }
}
