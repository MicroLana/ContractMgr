<?php

namespace App\Http\Livewire;

use App\Models\User;
use Livewire\Component;

class UsersIndex extends Component
{
    public function render()
    {
        return view('livewire.users-index', [
            'users' => User::all()
        ]);
    }

    public function activateUser($id)
    {
        $user = User::where('id', $id)->first();
        $user->active = true;
        $user->save();
        session()->flash('success_message', 'User successfully updated.');
        return to_route('user.index')->with('success_message', 'User activated.');
    }

    public function deactivateUser($id)
    {
        $user = User::where('id', $id)->first();
        $user->active = false;
        $user->save();
        session()->flash('success_message', 'User successfully updated.');
        return to_route('user.index')->with('success_message', 'User deactivated.');
    }

    public function removeUser($id) {
        $user = User::where('id', $id)->first();
        $user->delete();
        return to_route('user.index')->with('success_message', 'User removed successfully.');
    }
}
