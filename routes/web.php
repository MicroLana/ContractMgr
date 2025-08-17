<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ExternalController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InternalLicenseController;
use App\Http\Controllers\PdfDownloadController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StaffLoanController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleCostController;
use App\Http\Controllers\VehicleLoanController;
use App\Http\Controllers\VehicleRepaymentController;
use App\Models\Contract;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

// testing views
Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

Route::get('/contracts', [ContractController::class, 'index'])->name('contract.index');
Route::get('/contracts/create', [ContractController::class, 'create'])->name('contract.create');
Route::get('/contracts/{contract:slug}', [ContractController::class, 'show'])->name('contract.show');
Route::get('/contracts/edit/{contract:slug}', [ContractController::class, 'edit'])->name('contract.edit');
Route::put('/contracts/save/{contract:slug}', [ContractController::class, 'update'])->name('contract.update');
Route::put('/contracts/archive/{contract:slug}', [ContractController::class, 'archive'])->name('contract.archive');
Route::put('/contracts/restore/{contract:slug}', [ContractController::class, 'restore'])->name('contract.restore');

Route::controller(ArchiveController::class)->middleware('auth')->name('archive.')->group(function () {
    Route::get('/archive/business', 'business_contracts')->name('business');
    Route::get('/archive/employees', 'employee_contracts')->name('employee');
    Route::get('/archive/staff-loans', 'staff_loans')->name('staff');
    Route::get('/archive/vehicle-loans', 'vehicle_loans')->name('vehicle');
});

Route::post('upload', [\App\Http\Controllers\UploadController::class, 'store']);

Route::controller(AssetController::class)->middleware('auth')->name('asset.')->group(function () {
    Route::get('/assets/create/{contract:slug}', 'create')->name('create');
    Route::post('/assets/create', 'store')->name('save');
    Route::get('/assets/edit/{asset:id}', 'edit')->name('edit');
    Route::put('/assets/update/{asset:id}', 'update')->name('update');
    Route::delete('/assets/delete/{asset:id}', 'destroy')->name('delete');
});

Route::controller(BillController::class)->middleware('auth')->name('bill.')->group(function () {
    Route::get('/bills/create/{contract:slug}', 'create')->name('create');
    Route::post('/bills/create', 'store')->name('save');
    Route::get('/bills/edit/{bill:id}', 'edit')->name('edit');
    Route::put('/bills/update/{bill:id}', 'update')->name('update');
    Route::delete('/bills/delete/{bill:id}', 'destroy')->name('delete');
});

Route::get('/employees', [EmployeeController::class, 'index'])->name('employee.index');
Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employee.create');
Route::get('/employees/{employee:id}', [EmployeeController::class, 'show'])->name('employee.show');
Route::get('/employee/edit/{employee:id}', [EmployeeController::class, 'edit'])->name('employee.edit');
Route::put('/employee/update/{employee:id}', [EmployeeController::class, 'update'])->name('employee.update');
Route::delete('/employee/delete/{employee:id}', [EmployeeController::class, 'destroy'])->name('employee.delete');

Route::get('/companies', [CompanyController::class, 'index'])->name('company.index');
Route::get('/companies/create', [CompanyController::class, 'create'])->name('company.create');
Route::get('/companies/{company:id}', [CompanyController::class, 'show'])->name('company.show');
Route::get('/companies/edit/{company:id}', [CompanyController::class, 'edit'])->name('company.edit');
Route::put('/companies/update/{company:id}', [CompanyController::class, 'update'])->name('company.update');
Route::delete('/companies/delete/{company:id}', [CompanyController::class, 'destroy'])->name('company.delete');

Route::get('/contacts/create/{company:id}', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contacts/create', [ContactController::class, 'store'])->name('contact.save');

Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');

Route::get('/management/categories', [CategoryController::class, 'index'])->name('category.index');
Route::get('/users', [UserController::class, 'index'])->name('user.index');
Route::get('/users/edit/{user}', [UserController::class, 'edit'])->name('user.edit');
Route::post('/users/{user}/roles', [UserController::class, 'assignRole'])->name('user.role');
Route::delete('/users/{user}/revoke-role', [UserController::class, 'removeRole'])->name('user.role.revoke');
Route::post('/users/{user}/department', [UserController::class, 'department'])->name('user.department');
Route::get('/user/profile', [UserController::class, 'profile'])->name('user.profile');

//Route::get('/staff-loans', [StaffLoanController::class, 'index'])->middleware('auth')->name('loan.index');

Route::controller(StaffLoanController::class)->middleware('auth')->name('loan.')->group(function () {
    Route::get('/staff-loans', 'index')->name('index');
    Route::get('/staff-loans/create', 'create')->name('create');
    Route::get('/staff-loans/show/{loan}', 'show')->name('show');
    Route::post('/staff-loans/store', 'store')->name('store');
    Route::get('/staff-loans/edit/{staff_loan}', 'edit')->name('edit');
    Route::put('/staff-loans/update/{staff_loan}', 'update')->name('update');
    Route::delete('/staff-loans/delete/{staff_loan}', 'destroy')->name('delete');
});

Route::controller(PersonController::class)->middleware('auth')->name('person.')->group(function () {
    Route::get('/person', 'index')->name('index');
    Route::get('/person/create', 'create')->name('create');
    Route::post('/person/store', 'store')->name('store');
    Route::get('/person/edit/{person:id}', 'edit')->name('edit');
    Route::put('/person/update/{person:id}', 'update')->name('update');
    Route::get('/person/show/{person:id}', 'show')->name('show');
    Route::delete('/person/delete/{person:id}', 'destroy')->name('delete');
});

Route::controller(VehicleLoanController::class)->middleware('auth')->name('vehicle.')->group(function () {
    Route::get('/vehicle-loans', 'index')->name('index');
    Route::get('/vehicle-loans/create', 'create')->name('create');
    Route::post('/vehicle-loans/store', 'store')->name('store');
    Route::get('/vehicle-loans/show/{vehicleLoan:id}', 'show')->name('show');
    Route::get('/vehicle-loans/edit/{vehicleLoan:id}', 'edit')->name('edit');
    Route::put('/vehicle-loans/update/{vehicleLoan:id}', 'update')->name('update');
    Route::delete('/vehicle-loans/delete/{vehicleLoan:id}', 'destroy')->name('delete');
});

Route::controller(InternalLicenseController::class)->middleware('auth')->name('license.')->group(function () {
    Route::get('/internal-licenses', 'index')->name('index');
    Route::get('/internal-licenses/create', 'create')->name('create');
    Route::post('/internal-licenses/store', 'store')->name('store');
    Route::get('/internal-license/renew/{license:slug}', 'renew_view')->name('renew.view');
    Route::put('/internal-license/renew/store/{license:slug}', 'renew')->name('renew');
    Route::put('/internal-licenses/archive/{license:slug}', 'archive')->name('archive');
    Route::delete('/internal-licenses/delete/{license:slug}', 'destroy')->name('delete');
});

Route::controller(VehicleCostController::class)->middleware('auth')->name('cost.')->group(function () {
    Route::get('/vehicle-costs/create/{vehicleLoan:id}', 'create')->name('create');
    Route::post('/vehicle-costs/store', 'store')->name('store');
});

Route::controller(VehicleRepaymentController::class)->middleware('auth')->name('v-repayment.')->group(function () {
    Route::put('/vehicle-repayment/update/{vehicleRepayment}', 'update')->name('update');
});


Route::resource('/roles', RoleController::class)->middleware('auth');
Route::post('/roles/{role}/permissions', [RoleController::class, 'givePermission'])->name('roles.permissions');
Route::delete('/roles/{role}/permissions/{permission}', [RoleController::class, 'revokePermission'])->name('roles.permissions.revoke');

Route::resource('/permissions', PermissionController::class)->middleware('auth');
Route::post('/permissions/{permission}/roles', [PermissionController::class, 'assignRole'])->name('permissions.roles');
Route::delete('/permissions/{permission}/roles/{role}', [PermissionController::class, 'removeRole'])->name('permissions.roles.remove');

Route::controller(TrainingController::class)->middleware('auth')->name('training.')->group(function () {
    Route::get('/trainings', 'index')->name('index');
    Route::get('/trainings/create', 'create')->name('create');
    Route::post('/trainings/store', 'store')->name('store');
    Route::get('/trainings/show/{training:id}', 'show')->name('show');
});

Auth::routes();

/*
 * Activity Logs
 * */
Route::controller(ActivityController::class)->middleware('auth')->name('activity.')->group(function () {
    Route::get('/activity-logs', 'index')->name('index');
});

/*
 * External Contract View
 * */
Route::get('/external/contract/details', [ExternalController::class, 'index'])->name('external.authorize');
Route::get('/external/contract/show/{contract:slug}', [ExternalController::class, 'show'])->name('external.show');
Route::view('/unauthorized', 'pages.external.unauthorized')->name('external.unauthorized');
Route::post('/external/contract/verify', [ExternalController::class, 'custom_authorize'])->name('external.verify');

/*
 * Downloading Reports
 * */
Route::get('/pdf', function () {
    $contracts = Contract::with('user', 'category', 'company', 'assets', 'bills', 'comments')
        ->orderBy('id', 'desc')
        ->get();
    $pdf = Pdf::loadView('pages.download.contracts-list', [
        'contracts' => $contracts
    ])->setPaper('a4', 'landscape');
    return $pdf->download('contract-list.pdf');
});
Route::controller(PdfDownloadController::class)->middleware('auth')->name('download.')->group(function () {
    Route::get('/download/contracts', 'contracts_list')->name('contract.list');
    Route::get('/download/employees', 'employee_contracts')->name('employee.contracts');
    Route::get('/download/staff-loans', 'staff_loans')->name('staff-loans');
    Route::get('/download/vehicle-loans', 'vehicle_loans')->name('vehicle-loans');
    Route::get('/download/trainings', 'trainings_list')->name('trainings');
});

Route::controller(ReportsController::class)->middleware('auth')->name('reports.')->group(function () {
    Route::get('/reports', 'index')->name('index');
    Route::get('/reports/generate', 'generate')->name('generate');
});
