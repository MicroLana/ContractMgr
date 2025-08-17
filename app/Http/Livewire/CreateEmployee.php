<?php

namespace App\Http\Livewire;

use App\Models\Employee;
use App\Models\Person;
use App\Models\Reminder;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Date;
use Livewire\Component;

class CreateEmployee extends Component
{
    public $person;
    public $category;
    public $position;
    public $value;
    public $startDate;
    public $endDate;

    protected $rules = [
        'category' => 'required|string|max:255',
        'position' => 'required|string',
        'value' => 'required',
        'startDate' => 'required|date',
        'endDate' => 'required|date'
    ];

    public function reminder($category, $date)
    {
        switch ($category){
            case 'ATTACHMENT':
                return Carbon::parse($date)->subDays(30);
            case 'SPECIAL_REQUEST':
                return Carbon::parse($date)->subDays(14);
            case 'GAP_YEAR':
                return Carbon::parse($date)->subDays(30);
            case 'GRADUATE_TRAINEE':
                return Carbon::parse($date)->subDays(65);
            case 'FIXED_TERM':
                return Carbon::parse($date)->subDays(30);
        }
        return Carbon::parse($date)->subDays(90);
    }

    public function createEmployeeContract()
    {
        if (auth()->check()) {
            $this->validate();

            Employee::create([
                'user_id' => auth()->id(),
                'person_id' => $this->person,
                'category' => $this->category,
                'position' => $this->position,
                'value' => $this->value,
                'reminder_date' => $this->reminder($this->category, $this->endDate),
                'start_date' => $this->startDate,
                'end_date' => $this->endDate
            ]);

            $person = Person::where('id', $this->person)->first();

            Reminder::create([
                'name' => 'Contract Expiry: ' . $person->firstname . ' ' . $person->lastname,
                'description' => 'The contract for employee:  ' . $person->firstname . ' ' . $person->lastname . ' is about to expire!',
                'category' => 'Contract',
                'days' => $this->reminder($this->category, $this->endDate)->diffInDays(Carbon::parse($this->endDate)),
                'url' => 'http://localhost:8000/contracts',
                'reminder_date' => $this->reminder($this->category, $this->endDate)
            ]);

            $this->reset();

            return redirect()->route('employee.index');
        }
        abort(Response::HTTP_FORBIDDEN);
    }

    public function render()
    {
        $people = Person::all();
        return view('livewire.create-employee', compact('people'));
    }
}
