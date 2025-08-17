<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Employee;
use App\Models\StaffLoan;
use App\Models\Training;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfDownloadController extends Controller
{
    public function contracts_list()
    {
        $contracts = Contract::with('user', 'category', 'company', 'assets', 'bills', 'comments')
            ->orderBy('id', 'desc')
            ->get();
        $pdf = Pdf::loadView('pages.download.contracts-list', [
            'contracts' => $contracts
        ])->setPaper('a4', 'landscape');
        return $pdf->download('contract-list.pdf');
    }

    public function employee_contracts()
    {
        $employees = Employee::with('user', 'person')
            ->orderBy('id', 'desc')
            ->get();
        $pdf = Pdf::loadView('pages.download.employee-contracts', ['employees' => $employees])
            ->setPaper('a4', 'landscape');
        return $pdf->download('employee-contracts.pdf');
    }

    public function staff_loans()
    {
        $loans = StaffLoan::with('user', 'person', 'balance')
            ->orderBy('id', 'desc')
            ->get();
        $pdf = Pdf::loadView('pages.download.staff-loans', ['loans' => $loans]);
        return $pdf->download('staff-loans.pdf');
    }

    public function trainings_list()
    {
        $trainings = Training::with('user', 'person')
            ->orderBy('created_at', 'desc')
            ->get();
        $pdf = Pdf::loadView('pages.download.training-events', ['trainings' => $trainings])
        ->setPaper('a4', 'landscape');
        return $pdf->download('staff-trainings.pdf');
    }
}
