<?php

namespace App\Http\Livewire;

use App\Models\Employee;
use Livewire\Component;

class EmployeesIndex extends Component
{
    public function render()
    {
        return view('livewire.employees-index', [
            'employees' => Employee::with('user', 'person')
                ->orderBy('id', 'desc')
                ->get()
        ]);
    }
}
