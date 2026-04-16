<?php

namespace App\Livewire\Usuarios;

use App\Models\Usuario;
use Livewire\Component;

class UsuarioEdit extends Component
{
    public $nome;
    public $email;
    public $telefone;
    public $usuarioId;

    public function mount($id) {
        $usuario = Usuario::find($id);
        $usuario->usuarioId = $this->id;
        $usuario->nome = $this->nome;
        $usuario->email = $this->email;
        $usuario->telefone = $this->telefone;
    }

    public function update() {
        $usuario = Usuario::find();

        $usuario->nome = $this->nome;
        $usuario->email = $this->email;
        $usuario->telefone = $this->telefone;
        
        $usuario->save();

        session()->flash('status', 'Atualizado com sucesso!');
        $this->redirect('usuarios.usuario-index');
    }

    public function render()
    {
        return view('livewire.usuarios.usuario-edit');
    }
}
