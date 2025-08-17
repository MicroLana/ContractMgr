<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Contract;
use App\Models\Reminder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class BillController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }


    public function create(Contract $contract)
    {
        return view('pages.bill.create', [
            'contract' => $contract
        ]);
    }


    public function store(Request $request)
    {
        // todo: check if bills are being saved
        if (auth()->check()) {
            foreach ($request->billsArray as $bill) {
                Bill::create([
                    'user_id' => auth()->id(),
                    'contract_id' => $bill['contract_id'],
                    'title' => $bill['title'],
                    'invoice_number' => $bill['invoice_number'],
                    'amount' => $bill['amount'],
                    'start_date' => $bill['start_date'],
                    'end_date' => $bill['end_date'],
                    'payment_status' => 'pending',
                    'due_date' => $bill['due_date'],
                ]);

                $contract = Contract::where('id', $bill['contract_id'])->first();

                Reminder::create([
                    'name' => 'Invoice Customer: ' . $bill['title'],
                    'description' => 'You must send an invoice to your customer for a contract billing: ' . ucwords($contract->title) . ' for support payments schedules!',
                    'days' => 14,
                    'category' => 'Invoice',
                    'url' => '',
                    'reminder_date' => Carbon::parse($bill['end_date'])->subDays(14)
                ]);
            }

            session()->flash('success_message', 'Bills successfully created.');

            return redirect()->route('contract.index');
        }
        abort(Response::HTTP_FORBIDDEN);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Bill  $bill
     * @return \Illuminate\Http\Response
     */
    public function show(Bill $bill)
    {
        //
    }

    public function edit(Bill $bill)
    {
        return view('pages.bill.edit', compact('bill'));
    }


    public function update(Request $request, Bill $bill)
    {
        if (auth()->check()) {
            DB::table('bills')
                ->where('id', $bill->id)
                ->update([
                    'title' => $request->title,
                    'invoice_number' => $request->invoice_number,
                    'amount' => $request->amount,
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date,
                    'payment_status' => $request->payment_status,
                    'due_date' => $request->due_date,
                    'payment_date' => $request->payment_date
                ]);
            return to_route('contract.index')->with('success_message', 'Bill updated successfully.');
        }
        abort(Response::HTTP_FORBIDDEN);
    }


    public function destroy(Bill $bill)
    {
        if (auth()->check()) {
            $bill->delete();

            return back()->with('success_message', 'Bill deleted');
        }
        abort(Response::HTTP_FORBIDDEN);
    }
}
