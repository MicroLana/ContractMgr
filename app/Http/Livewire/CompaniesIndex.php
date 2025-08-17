<?php

namespace App\Http\Livewire;

use App\Models\Company;
use Livewire\Component;

class CompaniesIndex extends Component
{
    public function render()
    {
        return view('livewire.companies-index', [
            'companies' => Company::with('contacts', 'contracts')
                ->orderBy('id', 'desc')
                ->get()
        ]);
    }
}
