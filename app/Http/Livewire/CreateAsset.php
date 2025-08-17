<?php

namespace App\Http\Livewire;

use App\Models\Contract;
use Livewire\Component;

class CreateAsset extends Component
{
    public $contract;
    public $assetsArray = [
        ['contract_id' => '', 'name' => '', 'type' => '', 'model' => '', 'serial_number' => '', 'support_type' => '']
    ];

    public function mount(Contract $contract)
    {
        $this->contract = $contract;
        $this->assetsArray = [
            []
        ];
    }

    public function addAssetToArray()
    {
        $this->assetsArray[] = ['contract_id' => '', 'type' => '', 'name' => '', 'model' => '', 'serial_number' => '', 'support_type' => ''];
    }

    public function removeAssetFromArray($index)
    {
        unset($this->assetsArray[$index]);
        $this->assetsArray = array_values($this->assetsArray);
    }

    public function render()
    {
        return view('livewire.create-asset', [
            'contract' => $this->contract,
            'assetsArray' => $this->assetsArray
        ]);
    }
}
