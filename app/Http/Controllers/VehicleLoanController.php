<?php

namespace App\Http\Controllers;

use App\Models\LoanReminder;
use App\Models\Person;
use App\Models\VehicleLoan;
use App\Models\VehicleRepayment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class VehicleLoanController extends Controller
{

    public function index()
    {
        $vehicle_loans = VehicleLoan::all();
        return view('pages.vehicle.index', compact('vehicle_loans'));
    }


    public function create()
    {
        $people = Person::all();
        return view('pages.vehicle.create', compact('people'));
    }


    public function store(Request $request)
    {
        $end_date = Carbon::parse($request->start_date)->addMonths($request->tenure);
        if (auth()->check()) {
            $vehicle = VehicleLoan::create([
                'user_id' => auth()->id(),
                'person_id' => $request->person,
                'loan_amount' => $request->loan_amount,
                'registration' => $request->registration,
                'engine_number' => $request->engine_number,
                'chassis_number' => $request->chassis_number,
                'tenure' => $request->tenure,
                'start_date' => $request->start_date,
                'end_date' => $end_date
            ]);
            $monthly = $request->loan_amount / $request->tenure;

            for ($count = 0; $count < $request->tenure; $count++) {
                $loan = VehicleRepayment::create([
                    'vehicle_loan_id' => $vehicle->id,
                    'amount' => $monthly,
                    'due_date' => Carbon::parse($request->start_date)->addMonths($count)
                ]);

                LoanReminder::create([
                    'title' => 'Vehicle Loan Payment Reminder',
                    'description' => 'Reminder for vehicle loan payment invoice due today :-: Amount - ' . $monthly,
                    'category' => 'Vehicle',
                    'amount' => $loan->amount,
                    'reminder_date' => $loan->due_date
                ]);
            }

            return to_route('vehicle.index')->with('success_message', 'Vehicle loan added successfully.');
        }
        abort(Response::HTTP_FORBIDDEN);
    }


    public function show(VehicleLoan $vehicleLoan)
    {
        return view('pages.vehicle.show', compact('vehicleLoan'));
    }


    public function edit(VehicleLoan $vehicleLoan)
    {
        //
    }


    public function update(Request $request, VehicleLoan $vehicleLoan)
    {
        //
    }


    public function destroy(VehicleLoan $vehicleLoan)
    {
        $vehicleLoan->delete();

        return back()->with('success_message', 'Vehicle loan contract deleted.');
    }
}
