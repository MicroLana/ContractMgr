<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Contract;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class AssetController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        //
    }


    public function create(Contract $contract)
    {
        return view('pages.asset.create', [
            'contract' => $contract
        ]);
    }

    public function store(Request $request)
    {
        if (auth()->check()) {
            foreach ($request->assetsArray as $asset) {
                Asset::create([
                    'user_id' => auth()->id(),
                    'contract_id' => $asset['contract_id'],
                    'name' => $asset['name'],
                    'type' => $asset['type'],
                    'model' => $asset['model'],
                    'serial_number' => $asset['serial_number'],
                    'support_type' => $asset['support_type']
                ]);
            }

            session()->flash('success_message', 'Assets successfully created.');

            return redirect()->route('contract.index');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Asset  $asset
     * @return \Illuminate\Http\Response
     */
    public function show(Asset $asset)
    {
        //
    }


    public function edit(Asset $asset)
    {
        return view('pages.asset.edit', compact('asset'));
    }


    public function update(Request $request, Asset $asset)
    {
        if (auth()->check()) {
            DB::table('assets')
                ->where('id', $asset->id)
                ->update([
                    'name' => $request->name,
                    'type' => $request->type,
                    'model' => $request->model,
                    'serial_number' => $request->serial_number,
                    'support_type' => $request->support_type
                ]);

            return to_route('contract.index')->with('Asset updated successfully.');
        }
        abort(Response::HTTP_FORBIDDEN);
    }

    public function destroy(Asset $asset)
    {
        if (auth()->check()) {
            $asset->delete();

            return back()->with('success_message', 'Asset deleted.');
        }
        abort(Response::HTTP_FORBIDDEN);
    }
}
