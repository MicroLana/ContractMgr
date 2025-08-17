<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class PersonController extends Controller
{

    public function index()
    {
        $people = Person::all();
        return view('pages.people.index', compact('people'));
    }


    public function create()
    {
        return view('pages.people.create');
    }


    public function store(Request $request)
    {

        if (auth()->check()) {
            Person::create([
                'user_id' => auth()->id(),
                'employee_code' => $request->employee_code,
                'firstname' => $request->firstname,
                'middle_name' => $request->middle_name,
                'lastname' => $request->lastname,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'department' => $request->department,
                'address' => $request->address
            ]);

            return redirect()->route('person.index');
        }
        abort(Response::HTTP_FORBIDDEN);
    }


    public function show(Person $person)
    {
        return view('pages.people.show', compact('person'));
    }


    public function edit(Person $person)
    {
        return view('pages.people.edit', compact('person'));
    }


    public function update(Request $request, Person $person)
    {
        if (auth()->check()) {
            DB::table('people')
                ->where('id', $person->id)
                ->update([
                    'employee_code' => $request->employee_code,
                    'firstname' => $request->firstname,
                    'middle_name' => $request->middle_name,
                    'lastname' => $request->lastname,
                    'mobile' => $request->mobile,
                    'email' => $request->email,
                    'department' => $request->department,
                    'address' => $request->address
                ]);

            return redirect()->route('person.index')->with('success_message', 'Employee updated successfully.');
        }
        abort(Response::HTTP_FORBIDDEN);
    }


    public function destroy(Person $person)
    {
        if (auth()->check()) {
            $person->delete();

            return redirect()->route('person.index')->with('success_message', 'Employee Deleted');
        }
        abort(Response::HTTP_FORBIDDEN);
    }
}
