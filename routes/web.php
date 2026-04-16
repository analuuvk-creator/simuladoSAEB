<?php

use App\Livewire\Produtos\ProdutoCreate;
use App\Livewire\Produtos\ProdutoEdit;
use App\Livewire\Produtos\ProdutoIndex;
use App\Livewire\Usuarios\UsuarioCreate;
use App\Livewire\Usuarios\UsuarioEdit;
use Illuminate\Support\Facades\Route;

Route::get('/usuario/create', UsuarioCreate::class)->name('usuario.create');
Route::get('/usuario/edit', UsuarioEdit::class)->name('usuario.edit');
Route::get('/usuario/index', UsuarioCreate::class)->name('usuario.index');

Route::get('/produto/create', ProdutoCreate::class)->name('produto.create');
Route::get('/produto/create', ProdutoEdit::class)->name('produto.create');
Route::get('/produto/create', ProdutoIndex::class)->name('produto.create');