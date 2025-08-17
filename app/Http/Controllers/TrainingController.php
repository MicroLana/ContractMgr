<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Training;
use App\Models\TrainingReminder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TrainingController extends Controller
{

    public function index()
    {
        $trainings = Training::with('user', 'person')->get();
        return view('pages.training.index', compact('trainings'));
    }


    public function create()
    {
        $people = Person::with('user')->get();
        return view('pages.training.create', compact('people'));
    }


    public function store(Request $request)
    {
        if (auth()->check()) {
            $training = Training::create([
                'user_id' => auth()->id(),
                'person_id' => $request->person,
                'title' => $request->title,
                'training_cost' => $request->training_cost,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'description' => $request->description
            ]);
            // TODO: edit days to remind users when its time for training
            $reminders = [7, 3];

            foreach ($reminders as $reminder) {
                $message = $reminder < 7
                    ?
                    'Notification :: Training review for '. $training->person->firstname .': ' . $training->title .'is due on ' . Carbon::parse($training->end_date)->addDays($reminder)
                    :
                    'Notification :: Training review presentation for '. $training->person->firstname .': ' . $training->title . ' is due today.';
                TrainingReminder::create([
                    'name' => 'Training Review - '. $training->person->firstname.' '. $training->person->firstname  .': ' . $training->title,
                    'description' => $message,
                    'days' => $reminder,
                    'review_date' => Carbon::parse($training->end_date)->addDays($reminder)
                ]);
            }

            return to_route('training.index')->with('success_message', 'Training event added successfully.');
        }
        abort(Response::HTTP_FORBIDDEN);
    }


    public function show(Training $training)
    {
//        $prescription = Prescription::with('prescription_medications', 'user')
//        ->whereHas('patient', function ($query) use ($search) {
//            $query->where('patient_name', 'like', '%'.$search.'%');
//        })->get();
        return view('pages.training.show', compact('training'));
    }


    public function edit(Training $training)
    {
        //
    }


    public function update(Request $request, Training $training)
    {
        //
    }


    public function destroy(Training $training)
    {
        //
    }
}
