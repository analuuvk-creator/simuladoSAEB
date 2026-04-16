<?php

namespace App\Livewire\Usuarios;

use App\Models\Usuario;
use Livewire\Component;

class UsuarioCreate extends Component
{
    public $nome;
    public $email;
    public $telefone;

    public function store()
    {
        $usuario = Usuario::create([
            'nome' => $this->nome,
            'email' => $this->email,
            'telefone' => $this->telefone
        ]);

        return response()->json($usuario);

        session()->flash('status', 'Cadastrado com sucesso!');
        $this->redirect('usuarios.usuario-index');
    }

    public function render()
    {
        return view('livewire.usuarios.usuario-create');
    }
}
