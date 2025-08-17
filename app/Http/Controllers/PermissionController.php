<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{

    public function index()
    {
        return view('pages.management.permissions.index');
    }


    public function create()
    {
        return view('pages.management.permissions.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate(['name' => ['required', 'min:3']]);
        $permission = Permission::create($validated);
        $permission->assignRole('administrator');

        return to_route('permissions.index')->with('success_message', 'Permission created successfully');
    }


    public function show(Permission $permission)
    {
        return view('pages.management.permissions.show', compact('permission'));
    }


    public function edit(Permission $permission)
    {
        $roles = Role::all();
        return view('pages.management.permissions.edit', compact('permission', 'roles'));
    }


    public function update(Request $request, Permission $permission)
    {
        $validated = $request->validate(['name' => 'required']);
        $permission->update($validated);

        return to_route('permissions.index')->with('success_message', 'Permission updated successfully.');
    }


    public function destroy(Permission $permission)
    {
        $permission->delete();

        return back()->with('success_message', 'Permission deleted.');
    }

    public function assignRole(Request $request, Permission $permission)
    {
        if ($permission->hasRole($request->role)) {
            return back()->with('message', 'Role exists');
        }
        $permission->assignRole($request->role);
        return back()->with('message', 'Role added');
    }

    public function removeRole(Permission $permission, Role $role)
    {
        if ($permission->hasRole($role)){
            $permission->removeRole($role);
            return back()->with('message', 'Role removed.');
        }
        return back()->with('message', 'Role not exists.');
    }
}
