<?php

namespace App\Livewire\Produtos;

use App\Models\Produto;
use Livewire\Component;

class ProdutoCreate extends Component
{
    public $nome_produto;
    public $valor;
    public $quantidade;
    public $especificacoes;

    public function store()
    {
        $produto = Produto::create([
            'nome_produto' => $this->nome_produto,
            'valor' => $this->valor,
            'quantidade' => $this->quantidade,
            'especificacoes' => $this->especificacoes
        ]);

        return response()->json($produto);

        session()->flash('status', 'Cadastrado com sucesso!');
        $this->redirect('produtos.produto-index');
    }
    
    public function render()
    {
        return view('livewire.produtos.produto-create');
    }
}
