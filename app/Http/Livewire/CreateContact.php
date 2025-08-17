<?php

namespace App\Http\Livewire;

use App\Models\Company;
use Livewire\Component;

class CreateContact extends Component
{
    public $company;
    public $contactsArray = [
        ['company_id' => '', 'firstname' => '', 'lastname' => '', 'email' => '', 'phone' => '']
    ];

    public function mount(Company $company)
    {
        $this->company = $company;
        $this->contactsArray = [
            []
        ];
    }

    public function addContactToArray()
    {
        $this->contactsArray[] = ['company_id' => '', 'firstname' => '', 'lastname' => '', 'email' => '', 'phone' => ''];
    }

    public function removeContactFromArray($index)
    {
        unset($this->contactsArray[$index]);
        $this->contactsArray = array_values($this->contactsArray);
    }

    public function render()
    {
        return view('livewire.create-contact', [
            'company' => $this->company,
            'contactsArray' => $this->contactsArray
        ]);
    }
}
