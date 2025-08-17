<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{

    public function index()
    {
        return view('pages.management.user.index');
    }

    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        //
    }


    public function show(User $user)
    {
        //
    }


    public function edit(User $user)
    {
        $roles = Role::all();
        return view('pages.management.user.edit', compact('user', 'roles'));
    }


    public function update(Request $request, User $user)
    {
        //
    }


    public function destroy(User $user)
    {
        if (auth()->check()) {
            $user->delete();

            return back()->with('success_message', 'User deleted.');
        }
        abort(Response::HTTP_FORBIDDEN);
    }

    public function profile(User $user)
    {
        return view('pages.user.profile', compact('user'));
    }

    public function assignRole(Request $request, User $user)
    {
        if ($user->hasRole($request->role)) {
            return to_route('user.index')->with('Role already exists.');
        }

        $roles = $user->getRoleNames();
        if ($roles->isNotEmpty()) {
            foreach ($roles as $role) {
                $user->removeRole($role);
            }
        }
//        $user->syncRoles($roles);

        $user->assignRole($request->role);
        return to_route('user.index')->with('success_message', 'Role assigned');
    }

    public function removeRole(Request $request, User $user)
    {
        if ($user->hasRole($request->role)) {
            $user->removeRole($request->role);
            return to_route('user.index')->with('success_message', 'Role removed.');
        }

        return to_route('user.index')->with('success_message', 'Role does not exist.');
    }

    public function department(Request $request, User $user)
    {
        if (auth()->check()) {
            DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'department' => $request->department
                ]);
            return back()->with('success_message', 'Department assigned');
        }
        abort(Response::HTTP_FORBIDDEN);
    }
}
