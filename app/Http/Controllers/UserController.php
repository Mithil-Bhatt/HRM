<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        # $users = User::where('role', 'employee')->get();
        $users = User::where(function ($query) {
            $query->where('role', 'employee')
                ->orWhere('role', 'manager');
        })
            ->where('id', '!=', 2)
            ->get();



        return view('manager.users.index', compact('users'));
    }


    public function edit($id)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $user = User::findOrFail($id);
        return view('manager.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $user = User::findOrFail($id);



        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:user,manager',
        ]);
        $user->update($request->only('name', 'email', 'role'));
        return redirect()->route('manager.users.index')->with('success', 'User updated successfully');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('manager.users.index')->with('success', 'User deleted successfully');
    }



    public function promote(User $user)
    {

        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $user->role = 'manager';
        $user->save();

        return redirect()->back()->with('success', $user->name . ' has been promoted to manager.');
    }

    public function demote(User $user)
    {

        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $user->role = 'employee';
        $user->save();

        return redirect()->back()->with('success', $user->name . ' has been demoted to employee.');
    }


}
