<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Spatie\Permission\Models\Permission;

class PermissionsIndex extends Component
{
    public function render()
    {
        return view('livewire.permissions-index',  [
            'permissions' => Permission::all()
        ]);
    }
}
