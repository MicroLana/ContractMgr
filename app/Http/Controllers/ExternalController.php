<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Contact;
use App\Models\Contract;
use Illuminate\Http\Request;

class ExternalController extends Controller
{
    public function index()
    {
        return view('pages.external.authorize', [
            'companies' => Company::all()
        ]);
    }

    public function custom_authorize(Request $request)
    {
        $company = Company::where('name', $request->organization)->with('contacts')->first();
        foreach ($company->contacts as $contact) {
            if ($contact->email == $request->email) {
                $contract = Contract::where('contract_number', $request->contract_number)
                    ->with('assets', 'company', 'category', 'bills')
                    ->first();
                return redirect()->route('external.show', ['contract' => $contract]);
            }
        }

        return redirect()->route('external.unauthorized');
    }

    public function show(Contract $contract)
    {
        return view('pages.external.contract', compact('contract'));
    }
}
