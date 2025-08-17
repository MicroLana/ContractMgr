<?php

namespace App\Http\Controllers;

use App\Models\VehicleRepayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VehicleRepaymentController extends Controller
{

    public function index()
    {
        //
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        //
    }


    public function show(VehicleRepayment $vehicleRepayment)
    {
        //
    }


    public function edit(VehicleRepayment $vehicleRepayment)
    {
        //
    }


    public function update(VehicleRepayment $vehicleRepayment)
    {
        DB::table('vehicle_repayments')
            ->where('id', $vehicleRepayment->id)
            ->update([
                'status' => 'paid'
            ]);
        return back();
    }


    public function destroy(VehicleRepayment $vehicleRepayment)
    {
        //
    }
}
