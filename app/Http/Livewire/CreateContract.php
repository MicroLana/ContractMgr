<?php

namespace App\Http\Livewire;

use App\Jobs\NotifyContractCreation;
use App\Models\Category;
use App\Models\Company;
use App\Models\Contract;
use App\Models\Reminder;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Livewire\Component;

class CreateContract extends Component
{
    public $title;
    public $category;
    public $company;
    public $description;
    public $contractNumber;
    public $value;
    public $startDate;
    public $endDate;
    public $reference_number;

    public $rules = [
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'contractNumber' => 'required|string',
        'value' => 'required|numeric',
        'startDate' => 'required|date',
        'endDate' => 'required|date|after:startDate'
    ];

    public function createContract()
    {
        if (auth()->check()) {
            $this->validate();

            $contract = Contract::create([
                'user_id' => auth()->id(),
                'category_id' => $this->category,
                'company_id' => $this->company,
                'title' => $this->title,
                'description' => $this->description,
                'contract_number' => $this->contractNumber,
                'value' => $this->value,
                'status' => 'new',
                'start_date' => $this->startDate,
                'end_date' => $this->endDate,
                'reference_number' => $this->reference_number
            ]);

            $days = [90, 60, 30, 14, 7, 0];

            foreach ($days as $day)
            {
                $message = $day < 1
                    ?
                    'This message serves to notify you that contract with title: ' . $this->title .'Y has expired.'
                    :
                    'This message serves to notify you that you contract with title : ' . $this->title . ' : is will expire in ' . $day . ' days!';
                Reminder::create([
                    'name' => 'Contract Expiry: ' . $this->title,
                    'description' => $message,
                    'days' => $day,
                    'category' => 'Contract',
                    'url' => 'http://localhost:8000/contracts',
                    'reminder_date' => $this->reminder($this->endDate, $day)
                ]);
            }

            $users = User::all();

//            NotifyContractCreation::dispatch($contract, $users);

//            session()->flash('success_message', 'Contract was added successfully');
            $this->reset();

//            return redirect()->route('contract.index');
            return to_route('contract.index')->with('success_message', 'Contract was added successfully.');
        }

        abort(Response::HTTP_FORBIDDEN);
    }

    public function render()
    {
        return view('livewire.create-contract', [
            'categories' => Category::where('active', true)->get(),
            'companies' => Company::all()
        ]);
    }

    public function reminder($date, $days)
    {
        return Carbon::parse($date)->subDays($days);
    }
}
