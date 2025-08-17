<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Company;
use App\Models\Contract;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class ContractController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('pages.contracts.index');
    }


    public function create()
    {
        return view('pages.contracts.create', [
            'companies'  => Company::all(),
            'backUrl' => Route::currentRouteName()
        ]);
    }


    public function store(Request $request)
    {
        //
    }


    public function show(Contract $contract)
    {
        return view('pages.contracts.show', [
            'contract' => $contract
        ]);
    }


    public function edit(Contract $contract)
    {
        return view('pages.contracts.edit', [
            'contract' => $contract,
            'categories' => Category::all(),
            'companies' => Company::all()
        ]);
    }


    public function update(Request $request, Contract $contract)
    {
        if (auth()->check()) {
            DB::table('contracts')
                ->where('id', $contract->id)
                ->update([
                    'title' => $request->title,
                    'description' => $request->description,
                    'active' => $request->active,
                    'value' => $request->value,
                    'reference_number' => $request->reference_number,
                    'start_date' => $request->startDate,
                    'end_date' => $request->endDate
                ]);

            return to_route('contract.index')->with('success_message', 'Contract has been updated successfully.');
        }
        abort(Response::HTTP_FORBIDDEN);
    }

    public function archive(Contract $contract)
    {
        $user = auth()->user();
//        if (auth()->check() && $user->department === 'Finance') {
        if (auth()->check()) {
            $contract->update(['archive' => true]);
            return to_route('contract.index')->with('success_message', 'Contract archived successfully');
        }
        abort(Response::HTTP_FORBIDDEN);
    }

    public function restore(Contract $contract)
    {
        $user = auth()->user();
//        if (auth()->check() && $user->department === 'Finance') {
        if (auth()->check()) {
            $contract->update(['archive' => false]);
            return to_route('contract.index')->with('success_message', 'Contract restored');
        }
        abort(Response::HTTP_FORBIDDEN);
    }


    public function destroy(Contract $contract)
    {
        $user = auth()->user();
        if (auth()->check() && $user->department === 'Finance') {
            $contract->delete();
            return redirect()->route('contract.index');
        }
        abort(Response::HTTP_FORBIDDEN);
    }
}
