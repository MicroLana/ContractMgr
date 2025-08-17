<?php

namespace App\Http\Controllers;

use App\Models\LoanReminder;
use App\Models\LoanRepayment;
use App\Models\Person;
use App\Models\StaffLoan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class StaffLoanController extends Controller
{
    public function index()
    {
        $staff_loans = StaffLoan::with('repayments')->get();
        return view('pages.loan.index', compact('staff_loans'));
    }

    public function create()
    {
        $people = Person::all();
        return view('pages.loan.create', compact('people'));
    }

    public function store(Request $request)
    {
        if (auth()->check()) {
            $staff_loan = StaffLoan::create([
                'user_id' => auth()->id(),
                'person_id' => $request->person,
                'loan_amount' => $request->loan_amount,
                'tenure' => $request->tenure,
                'description' => $request->description,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date
            ]);
            $amount = $request->loan_amount / $request->tenure;

            for ($count = 0; $count < $request->tenure; $count++) {
                $loan = LoanRepayment::create([
                    'staff_loan_id' => $staff_loan->id,
                    'amount' => $amount,
                    'due_date' => Carbon::parse($request->start_date)->addMonths($count)
                ]);

                // TODO: Create repayment invoice reminder
                LoanReminder::create([
                    'title' => 'Staff Loan Payment Reminder',
                    'description' => 'Reminder for staff loan invoice due today :-: Amount - ' . $amount,
                    'category' => 'Loan',
                    'amount' => $loan->amount,
                    'reminder_date' => $loan->due_date
                ]);
            }

            return to_route('loan.index')->with('success_message', 'Staff loan added successfully.');
        }
        abort(Response::HTTP_FORBIDDEN);
    }

    public function show(StaffLoan $loan)
    {
        return view('pages.loan.show', compact('loan'));
    }

    public function edit(StaffLoan $staff_loan)
    {
        return view('pages.loan.edit', compact('staff_loan'));
    }

    public function update(Request $request, StaffLoan $staff_loan)
    {
        if (auth()->check()) {
            DB::table('staff_loans')
                ->where('id', $staff_loan->id)
                ->update([
                    'person_id' => $request->person,
                    'loan_amount' => $request->loan_amount,
                    'tenure' => $request->tenure,
                    'description' => $request->description,
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date
                ]);

            return redirect()->route('loan.index')->with('success_message', 'Staff loan updated successfully.');
        }
        abort(Response::HTTP_FORBIDDEN);
    }

    public function destroy(StaffLoan $staff_loan)
    {
        if (auth()->check()) {
            $staff_loan->delete();

            return back()->with('success_message', 'Staff Loan deleted');
        }
        abort(Response::HTTP_FORBIDDEN);
    }
}
