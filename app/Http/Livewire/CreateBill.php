<?php

namespace App\Http\Livewire;

use App\Models\Contract;
use Livewire\Component;

class CreateBill extends Component
{
    public $contract;
    public $billsArray = [
        ['contract_id' => '', 'title' => '', 'invoice_number' => '', 'amount' => '', 'start_date' => '', 'end_date' => '', 'due_date' => '' ]
    ];

    public function mount(Contract $contract)
    {
        $this->contract = $contract;
        $this->billsArray = [
            []
        ];
    }

    public function addBillToArray()
    {
        $this->billsArray[] = ['contract_id' => '', 'title' => '', 'invoice_number' => '', 'amount' => '', 'start_date' => '', 'end_date' => '', 'due_date' => '' ];
    }

    public function removeBillFromArray($index)
    {
        unset($this->billsArray[$index]);
        $this->billsArray = array_values($this->billsArray);
    }

    public function render()
    {
        return view('livewire.create-bill');
    }
}
