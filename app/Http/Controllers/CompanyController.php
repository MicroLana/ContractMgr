<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('pages.company.index');
    }


    public function create()
    {
        return view('pages.company.create');
    }


    public function store(Request $request)
    {
    }


    public function show(Company $company)
    {
        return view('pages.company.show', [
            'company' => $company
        ]);
    }


    public function edit(Company $company)
    {
        return view('pages.company.edit', compact('company'));
    }


    public function update(Request $request, Company $company)
    {
        if (auth()->check()) {
            DB::table('companies')
                ->where('id', $company->id)
                ->update([
                    'name' => $request->name,
                    'telephone' => $request->telephone,
                    'email' => $request->email,
                    'address' => $request->address
                ]);
            return to_route('company.index');
        }
        abort(Response::HTTP_FORBIDDEN);
    }


    public function destroy(Company $company)
    {
        if (auth()->check()) {
            $company->delete();

            return to_route('company.index')->with('success_message', 'Company deleted');
        }
        abort(Response::HTTP_FORBIDDEN);
    }
}
