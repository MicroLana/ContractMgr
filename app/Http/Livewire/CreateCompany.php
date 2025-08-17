<?php

namespace App\Http\Livewire;

use App\Models\Company;
use Livewire\Component;

class CreateCompany extends Component
{
    public $name;
    public $telephone;
    public $email;
    public $address;

    protected $rules = [
        'name' => 'required|string',
        'telephone' => 'required',
        'email' => 'required|string',
        'address' => 'required'
    ];

    public function createCompany()
    {
        if (auth()->check()) {
            $this->validate();

            Company::create([
                'name' => $this->name,
                'telephone' => $this->telephone,
                'email' => $this->email,
                'address' => $this->address
            ]);

            $this->reset();

            return redirect()->route('contract.create');
        }
    }

    public function render()
    {
        return view('livewire.create-company');
    }

    public function getPreviousRouteName()
    {
        return app('router')->getRoutes()->match(app('request')->create(url()->previous()))->getName();
    }
}
