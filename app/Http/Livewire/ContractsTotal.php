<?php

namespace App\Http\Livewire;

use Livewire\Component;

class ContractsTotal extends Component
{
    public $contracts;

    public function mount($contracts)
    {
        $this->contracts = $contracts;
    }

    public function render()
    {
        return view('livewire.contracts-total', [
            'contracts' => $this->contracts
        ]);
    }
}
