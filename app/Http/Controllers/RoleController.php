<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        return view('pages.management.roles.index');
    }


    public function create()
    {
        return view('pages.management.roles.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate(['name' => ['required', 'min:3']]);
        Role::create($validated);

        return to_route('roles.index')->with('success_message', 'Role created successfully.');
    }


    public function show(Role $role)
    {
        return view('pages.management.roles.show', [
            'role' => $role
        ]);
    }


    public function edit(Role $role)
    {
        $permissions = Permission::all();
        return view('pages.management.roles.edit', compact('role', 'permissions'));
    }


    public function update(Request $request, Role $role)
    {
        $validated = $request->validate(['name' => 'required']);
        $role->update($validated);

        return to_route('roles.index')->with('success_message', 'Role updated successfully.');
    }


    public function destroy(Role $role)
    {
        $role->delete();

        return back()->with('success_message', 'Role deleted.');
    }

    public function givePermission(Request $request, Role $role)
    {
        if ($role->hasPermissionTo($request->permission)) {
            return back()->with('success_message', 'Permission already exists');
        }
        $role->givePermissionTo($request->permission);
        return back()->with('success_message', 'Permission added.');
    }

    public function revokePermission(Role $role, Permission $permission)
    {
        if ($role->hasPermissionTo($permission)) {
            $role->revokePermissionTo($permission);
            return back()->with('success_message', 'Permission revoked.');
        }
        return back()->with('success_message', 'Permission does not exist.');
    }
}
