<?php

namespace App\Livewire;

use App\Models\Funcionario;
use Livewire\Component;

class FuncionarioIndex extends Component
{
    public function render()
    {
        return view('livewire.funcionario-index', compact('funcionarios'));
    }

    public function delete($id)
    {
        
        Funcionario::find($id)->delete();
    }
}
