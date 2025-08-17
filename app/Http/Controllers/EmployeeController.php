<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('pages.employee.index', [
            'employees' => Employee::all()
        ]);
    }


    public function create()
    {
        return view('pages.employee.create');
    }


    public function store(Request $request)
    {
        //
    }


    public function show(Employee $employee)
    {
        return view('pages.employee.show', [
            'employee' => $employee
        ]);
    }


    public function edit(Employee $employee)
    {
        return view('pages.employee.edit', compact('employee'));
    }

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
    public function update(Request $request, Employee $employee)
    {
        if (auth()->check()) {
            DB::table('employees')
                ->where('id', $employee->id)
                ->update([
                    'person_id' => $request->person,
                    'category' => $request->category,
                    'position' => $request->position,
                    'value' => $request->value,
                    'reminder_date' => $this->reminder($request->category, $request->end_date),
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date
                ]);

            return to_route('employee.index')->with('success_message', 'Contract updated');
        }
        abort(Response::HTTP_FORBIDDEN);
    }


    public function destroy(Employee $employee)
    {
        if (auth()->check()) {
            $employee->delete();

            return to_route('employee.index')->with('success_message', 'Contract deleted');
        }
        abort(Response::HTTP_FORBIDDEN);
    }
}
