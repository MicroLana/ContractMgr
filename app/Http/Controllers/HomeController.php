<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Contract;
use App\Models\Employee;
use App\Models\StaffLoan;
use App\Models\VehicleLoan;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;

class HomeController extends Controller
{
    public function getLastMonthUsage() {
        $chartData = Activity::select([
            DB::raw('DATE(created_at) AS date'),
            DB::raw('COUNT(id) AS count'),
        ])
            ->whereBetween('created_at', [Carbon::now()->subDays(30), Carbon::now()])
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get()
            ->toArray();
        $chartDataByDay = [];
        foreach ($chartData as $data) {
            $chartDataByDay[$data['date']] = $data['count'];
        }
        $date = new Carbon;
        for ($i = 0; $i < 30; $i++) {
            $dateString = $date->format('Y-m-d');
            if (!isset($chartDataByDay[$dateString])) {
                $chartDataByDay[$dateString] = 0;
            }
            $date->subDay();
        }
        ksort($chartDataByDay);
        return $chartDataByDay;
    }

    public function getBusinessContracts($contracts) {
//        $chartData = Contract::all('active', 'end_date');

        $chartDataByDay = ['active' => 0, 'critical' => 0, 'expired' => 0, 'archive' => 0];

//        foreach ($chartData as $data) {
        foreach ($contracts as $data) {
            if (!$data->archive) {
                if (!$data->active || Carbon::parse($data->end_date)->isBefore(now())) {
                    $chartDataByDay['expired'] += 1;
                } elseif ($data->active == true && now()->diffInDays(Carbon::parse($data->end_date)) < 30) {
                    $chartDataByDay['critical'] += 1;
                } else {
                    $chartDataByDay['active'] += 1;
                }
            } else {
                $chartDataByDay['archive'] += 1;
            }
        }
        return $chartDataByDay;
    }

    public function getEmployeeContracts($employees) {
//        $chartData = Employee::all();

        $chartDataByDay = ['active' => 0, 'critical' => 0, 'expired' => 0];

//        foreach ($chartData as $data) {
        foreach ($employees as $data) {
            if (!$data->active || Carbon::parse($data->end_date)->isBefore(now())) {
                $chartDataByDay['expired'] += 1;
            } elseif ($data->active == true && now()->diffInDays(Carbon::parse($data->end_date)) < 30) {
                $chartDataByDay['critical'] += 1;
            } else {
                $chartDataByDay['active'] += 1;
            }
        }
        return $chartDataByDay;
    }

    public function getStaffContracts($staff_loans) {
//        $chartData = StaffLoan::all();

        $chartDataByDay = ['Paid' => 0, 'Pending' => 0];

        foreach ($staff_loans as $data) {
            if ($data->loan_amount - $data->balance() > 0) {
                $chartDataByDay['Pending'] += 1;
            } else {
                $chartDataByDay['Paid'] += 1;
            }
        }
        return $chartDataByDay;
    }

    public function getVehicleContracts($vehicles) {
//        $chartData = VehicleLoan::all();

        $chartDataByDay = ['Paid' => 0, 'Pending' => 0];

        foreach ($vehicles as $data) {
            if (($data->loan_amount + $data->cost()) - ($data->balance() + $data->cost_balance()) > 0) {
                $chartDataByDay['Pending'] += 1;
            } else {
                $chartDataByDay['Paid'] += 1;
            }
        }
        return $chartDataByDay;
    }

    public function index()
    {
//        dd($this->getVehicleContracts());

        // variable
        $contracts = Contract::orderBy('end_date')
            ->get();
        $employees = Employee::with('person')
            ->orderBy('end_date')
            ->get();
        $vehicles = VehicleLoan::all();
        $staff_loans = StaffLoan::all();

        // charts
        $chart = (new LarapexChart)->setType('area')
            ->setXAxis(array_keys($this->getLastMonthUsage()))
            ->setDataset([
                [
                    'name'  =>  'User Activity',
                    'data'  =>  array_values($this->getLastMonthUsage())
                ]
            ]);

        $contractsChart = (new LarapexChart())->setType('donut')
            ->setColors(['#3ad29f', '#eea303', '#dc3545', '#6c757d'])
            ->setMarkers(['#3ad29f', '#eea303', '#dc3545', '#6c757d'])
            ->setLabels(array_keys($this->getBusinessContracts($contracts)))
            ->setDataset(array_values($this->getBusinessContracts($contracts)));

        $employeeChart = (new LarapexChart())->setType('donut')
            ->setColors(['#3ad29f', '#eea303', '#dc3545'])
            ->setMarkers(['#3ad29f', '#eea303', '#dc3545'])
            ->setLabels(array_keys($this->getEmployeeContracts($employees)))
            ->setDataset(array_values($this->getEmployeeContracts($employees)));

        $staffChart = (new LarapexChart())->setType('donut')
            ->setColors(['#3ad29f', '#eea303'])
            ->setMarkers(['#3ad29f', '#eea303'])
            ->setLabels(array_keys($this->getStaffContracts($staff_loans)))
            ->setDataset(array_values($this->getStaffContracts($staff_loans)));

        $vehicleChart = (new LarapexChart())->setType('donut')
            ->setColors(['#3ad29f', '#eea303', '#dc3545'])
            ->setMarkers(['#3ad29f', '#eea303', '#dc3545'])
            ->setLabels(array_keys($this->getVehicleContracts($vehicles)))
            ->setDataset(array_values($this->getVehicleContracts($vehicles)));


        return view('pages.dashboard', [
            'contracts' => $contracts,
            'employees' => $employees,
            'vehicles' => $vehicles->count(),
            'loans' => $staff_loans->count(),
            'chart' => $chart,
            'contractsChart' => $contractsChart,
            'employeeChart' => $employeeChart,
            'staffChart' => $staffChart,
            'vehicleChart' => $vehicleChart,
        ]);
    }
}
