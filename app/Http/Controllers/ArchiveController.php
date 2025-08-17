<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;

class ArchiveController extends Controller
{
    public function business_contracts()
    {
        return view('pages.archive.business', [
            'contracts' => Contract::with(['company', 'category'])
                ->where('archive', true)
                ->orderBy('id', 'desc')
                ->get()
        ]);
    }

    public function employee_contracts()
    {
        return view('pages.archive.employee');
    }

    public function staff_loans()
    {
        return view('pages.archive.staff');
    }

    public function vehicle_loans()
    {
        return view('pages.archive.vehicle');
    }
}
