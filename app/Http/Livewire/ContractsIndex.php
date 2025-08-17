<?php

namespace App\Http\Livewire;

use App\Models\Contract;
use Livewire\Component;

class ContractsIndex extends Component
{
    public function render()
    {
        return view('livewire.contracts-index', [
            'contracts' => Contract::where('archive', false)
                ->with(['user', 'category', 'company', 'assets', 'bills', 'comments'])
                ->orderBy('id', 'desc')
                ->get()
        ]);
    }

    public function removeContract($id)
    {
        Contract::where('id', $id)->delete();
        session()->put('success_message', 'Contract successfully deleted.');
        return redirect()->route('contract.index');
    }
}
