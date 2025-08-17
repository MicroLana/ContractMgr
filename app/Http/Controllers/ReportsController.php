<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Employee;
use App\Models\StaffLoan;
use App\Models\VehicleLoan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReportsController extends Controller
{
    public function index() {
        return view('pages.reports.index');
    }

    public function generate(Request $request) {

        if (auth()->check()) {
            if ($request->type === 'business') {
                $contracts = Contract::query()
                    ->when($request->date != '', function ($query) use ($request) {
                        $query->where($request->date, '>', $request->start_date);
                        if ($request->end_date != null) {
                            $query->where($request->date, '<', $request->end_date);
                        } else {
                            $query->where($request->date, '<', now());
                        }
                    })
                    ->when($request->order_by != '', function ($query) use ($request) {
                        if ($request->order_by === 'asc'){
                            $query->orderBy('end_date');
                        } elseif ($request->order_by === 'desc') {
                            $query->orderBy('end_date', 'DESC');
                        } else {
                            $query->orderBy($request->order_by);
                        }
                    })
                    ->get();
//                dd($contracts);
                $pdf = Pdf::loadView('pages.download.contracts-list', [
                    'contracts' => $contracts
                ])->setPaper('a4', 'landscape');
                return $pdf->download('contract-list.pdf');
            } elseif ($request->type === 'staff') {
                $staff_loans = StaffLoan::query()
                    ->when($request->date != '', function ($query) use ($request) {
                        $query->where($request->date, '>=', $request->start_date);
                        if ($request->end_date != null) {
                            $query->where($request->date, '<=', $request->end_date);
                        } else {
                            $query->where($request->date, '<', now());
                        }
                    })
                    ->when($request->order_by != '', function ($query) use ($request) {
                        if ($request->order_by === 'asc'){
                            $query->orderBy('end_date');
                        } elseif ($request->order_by === 'desc') {
                            $query->orderBy('end_date', 'DESC');
                        } else {
                            $query->orderBy($request->order_by);
                        }
                    })
                    ->get();
                $this->generateStaffLoansReport($staff_loans);
            } elseif ($request->type === 'vehicle') {
                $vehicle_loans = VehicleLoan::query()
                    ->when($request->date != '', function ($query) use ($request) {
                        $query->where($request->date, '>=', $request->start_date);
                        if ($request->end_date != null) {
                            $query->where($request->date, '<=', $request->end_date);
                        } else {
                            $query->where($request->date, '<', now());
                        }
                    })
                    ->when($request->order_by != '', function ($query) use ($request) {
                        if ($request->order_by === 'asc'){
                            $query->orderBy('end_date');
                        } elseif ($request->order_by === 'desc') {
                            $query->orderBy('end_date', 'DESC');
                        } else {
                            $query->orderBy($request->order_by);
                        }
                    })
                    ->get();
                $this->generateVehicleLoansReport($vehicle_loans);
            } else {
                $employees = Employee::query()
                    ->when($request->date != '', function ($query) use ($request) {
                        $query->where($request->date, '>=', $request->start_date);
                        if ($request->end_date != null) {
                            $query->where($request->date, '<=', $request->end_date);
                        } else {
                            $query->where($request->date, '<', now());
                        }
                    })
                    ->when($request->order_by != '', function ($query) use ($request) {
                        if ($request->order_by === 'asc'){
                            $query->orderBy('end_date');
                        } elseif ($request->order_by === 'desc') {
                            $query->orderBy('end_date', 'DESC');
                        } else {
                            $query->orderBy($request->order_by);
                        }
                    })
                    ->get();
                $this->generateEmployeesReport($employees);
            }
        }
        abort(Response::HTTP_FORBIDDEN);
    }

    public function generateBusinessReport($contracts)
    {
        $pdf = Pdf::loadView('pages.download.contracts-list', [
            'contracts' => $contracts
        ])->setPaper('a4', 'landscape');
        return $pdf->download('contract-list.pdf');
    }

    public function generateStaffLoansReport($staff_loans)
    {
    }

    public function generateVehicleLoansReport($vehicle_loans)
    {
    }

    public function generateEmployeesReport($employees)
    {
    }
}
