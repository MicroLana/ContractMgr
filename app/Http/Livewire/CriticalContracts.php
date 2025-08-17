<?php

namespace App\Http\Livewire;

use App\Models\Contract;
use Livewire\Component;

class CriticalContracts extends Component
{
    public $contracts;

    public function mount($contracts)
    {
        $this->contracts = $contracts;
    }

    public function render()
    {
//        $contracts = Contract::with('company')
//            ->where('active', true)
//            ->orderBy('end_date')
//            ->simplePaginate(5);
        return view('livewire.critical-contracts', ['contracts' => $this->contracts]);
    }
}
