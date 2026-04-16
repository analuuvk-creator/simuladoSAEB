<?php

namespace App\Livewire\Usuarios;

use App\Models\Usuario;
use Livewire\Component;

class UsuarioIndex extends Component
{
    public function delete($id)
    {
        $usuario = Usuario::find($id);
        $this->authorize('delete', $usuario);
        $usuario->delete();

        session()->flash('status', 'Deletado com sucesso!');
        $this->redirect('usuarios.usuario-index');
    }

    public function render()
    {
        $usuarios = Usuario::all();
        return view('livewire.usuarios.usuario-index', compact('usuarios'));
    }
}
