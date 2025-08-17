<?php

namespace App\Http\Controllers;

use App\Models\ILE;
use App\Models\InternalLicense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InternalLicenseController extends Controller
{
    public function index()
    {
        $licenses = InternalLicense::with('user')->where('archive', false)->get();
        return view('pages.licenses.index', compact('licenses'));
    }


    public function create()
    {
        return view('pages.licenses.create');
    }

    public function store(Request $request)
    {
        if (auth()->check()) {
            $license = InternalLicense::create([
                'user_id' => auth()->id(),
                'name' => $request->name,
                'model' => $request->model,
                'amount' => $request->amount,
                'total' => $request->total,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'comment' => $request->comment,
                'description' => $request->description
            ]);

            $days = [90, 60, 30, 14, 7, 0];

            foreach ($days as $day)
            {
                $message = $day < 1
                    ?
                    'This message serves to notify you that the license named: ' . $request->name .' has expired.'
                    :
                    'This message serves to notify you that the license named: ' . $request->name . ' : will expire in ' . $day . ' days!';
                ILE::create([
                    'name' => 'License Expiry: ' . $request->name,
                    'description' => $message,
                    'days' => $day,
                    'reminder_date' => $this->reminder($request->end_date, $day)
                ]);
            }

            return to_route('license.index')->with('success_message', 'License was added successfully.');
        }
        abort(Response::HTTP_FORBIDDEN);
    }

    public function reminder($date, $days)
    {
        return Carbon::parse($date)->subDays($days);
    }

    public function show(InternalLicense $internalLicense)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InternalLicense  $internalLicense
     * @return \Illuminate\Http\Response
     */
    public function edit(InternalLicense $internalLicense)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateInternalLicenseRequest  $request
     * @param  \App\Models\InternalLicense  $internalLicense
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InternalLicense $internalLicense)
    {
        //
    }


    public function destroy(InternalLicense $license)
    {
        if (auth()->check()) {
            $license->delete();
            return back()->with('success_message', 'Internal license deleted.');
        }
        abort(Response::HTTP_FORBIDDEN);
    }

    public function renew_view(InternalLicense $license) {
        return view('pages.licenses.renew', compact('license'));
    }
    public function renew(Request $request, InternalLicense $license) {
        if (auth()->check()) {
            $license->update([
                'amount' => $request->amount,
                'total' => $request->total,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date
            ]);
            return to_route('license.index')->with('success_message', 'License renewed successfully');
        }
        abort(Response::HTTP_FORBIDDEN);
    }

    public function archive(InternalLicense $license) {
        $user = auth()->user();
        if (auth()->check()) {
            $license->update(['archive' => true]);
            return to_route('license.index')->with('success_message', 'License archived successfully');
        }
        abort(Response::HTTP_FORBIDDEN);
    }

}
