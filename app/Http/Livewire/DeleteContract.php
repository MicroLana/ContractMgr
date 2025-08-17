<?php

namespace App\Http\Livewire;

use App\Models\Contract;
use Livewire\Component;

class DeleteContract extends Component
{
    public $contract;

    public function mount($contract)
    {
        $this->contract = $contract;
    }

    public function deleteContract($id)
    {
        $contract = Contract::where('id', $id)->first();
        $contract->assets()->delete();
        $contract->bills()->delete();
        $contract->delete();
        redirect()->route('contract.index');
    }

    public function render()
    {
        return view('livewire.delete-contract', [
            'contract' => $this->contract
        ]);
    }
}
