<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Contact;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use Illuminate\Http\Request;

class ContactController extends Controller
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


    public function create(Company $company)
    {
        return view('pages.contacts.create', compact('company'));
    }


    public function store(Request $request)
    {
        if (auth()->check()) {
            foreach ($request->contactsArray as $contact) {
                Contact::create([
                    'company_id' => $contact['company_id'],
                    'firstname' => $contact['firstname'],
                    'lastname' => $contact['lastname'],
                    'email' => $contact['email'],
                    'phone' => $contact['phone']
                ]);
            }

            session()->flash('success_message', 'Contacts successfully added.');

            return redirect()->route('company.index');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function show(Contact $contact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function edit(Contact $contact)
    {
        //
    }


    public function update(Request $request, Contact $contact)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function destroy(Contact $contact)
    {
        //
    }
}
