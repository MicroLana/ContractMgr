<?php

namespace App\Http\Controllers;

use App\Models\VehicleCost;
use App\Models\VehicleLoan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class VehicleCostController extends Controller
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


    public function create(VehicleLoan $vehicleLoan)
    {
        return view('pages.vehicle.cost-create', compact('vehicleLoan'));
    }


    public function store(Request $request)
    {
        $usd = $request->currency === 'ZWL' ? $request->zw_amount / $request->currency_rate : $request->usd_amount;
        if (auth()->check()) {
            VehicleCost::create([
                'vehicle_loan_id' => $request->vehicle_loan,
                'title' => $request->title,
                'currency' => $request->currency,
                'currency_rate' => $request->currency_rate,
                'zw_amount' => $request->zw_amount,
                'usd_amount' => $usd,
                'cost_date' => $request->cost_date
            ]);

            return to_route('vehicle.index')->with('success_message', 'Additional cost added.');
        }

        abort(Response::HTTP_FORBIDDEN);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\VehicleCost  $vehicleCost
     * @return \Illuminate\Http\Response
     */
    public function show(VehicleCost $vehicleCost)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\VehicleCost  $vehicleCost
     * @return \Illuminate\Http\Response
     */
    public function edit(VehicleCost $vehicleCost)
    {
        //
    }

    public function update(Request $request, VehicleCost $vehicleCost)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\VehicleCost  $vehicleCost
     * @return \Illuminate\Http\Response
     */
    public function destroy(VehicleCost $vehicleCost)
    {
        //
    }
}
