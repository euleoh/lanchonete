<?php

use App\Livewire\ClienteCreate;
use App\Livewire\ClienteEdit;
use App\Livewire\ClienteIndex;
use App\Livewire\FuncionarioCreate;
use App\Livewire\FuncionarioEdit;
use App\Livewire\FuncionarioIndex;
use App\Livewire\ProdutoCreate;
use Illuminate\Support\Facades\Route;

Route::get('cliente/create', ClienteCreate::class)-> name('Cliente.create');

Route::get('produto/create', ProdutoCreate::class)-> name('Produto.create');

Route::get('funcionario/create', FuncionarioCreate::class)-> name('Funcionario.create');

Route::get('cliente/index', ClienteIndex::class)-> name('Cliente.index');

Route::get('cliente/editar/{id}', ClienteEdit::class)-> name('Cliente.editar');

Route::get('funcionario/index', FuncionarioIndex::class)-> name('Funcionario.index');

Route::get('funcionario/editar', FuncionarioEdit::class)-> name('Funcionario.editar');
