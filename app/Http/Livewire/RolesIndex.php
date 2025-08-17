<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Spatie\Permission\Models\Role;

class RolesIndex extends Component
{
    public function render()
    {
        return view('livewire.roles-index', [
            'roles' => Role::whereNotIn('name', ['administrator'])->get()
        ]);
    }
}
