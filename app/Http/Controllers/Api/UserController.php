<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class UserController extends Controller
{
    // List users
   public function index(Request $request)
{
    $authUser = $request->user(); // Logged-in user

    // Only manager can see all users
    if ($authUser->role !== 'manager') {
        return response()->json([
            'message' => 'Unauthorized. Only managers can view all users.'
        ], 403);
    }

    $users = User::all();

    return response()->json($users);
}


    // Create user
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email'=> 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
           
        ]);

        $user = User::create([
            'name' => $request->name,
            'email'=> $request->email,
            'password'=> Hash::make($request->password),
           
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'user' => $user
        ], 201);
    }

    // Update user
   public function update(Request $request, $id)
{
    $authUser = $request->user(); // Logged-in user
    $user = User::findOrFail($id); // User being updated

    // Validation rules
    $rules = [
        'name' => 'sometimes|string|max:255',
        'email'=> 'sometimes|email|unique:users,email,'.$id,
        'password' => 'sometimes|string|min:6',
    ];

    // Only managers can update 'role'
    if ($authUser->role === 'manager') {
        $rules['role'] = 'sometimes|string|in:employee,manager';
    }

    $request->validate($rules);

    // Update allowed fields
    if ($request->has('name')) $user->name = $request->name;
    if ($request->has('email')) $user->email = $request->email;
    if ($request->has('password')) $user->password = Hash::make($request->password);

    // Only manager can update role
    if ($authUser->role === 'manager' && $request->has('role')) {
        $user->role = $request->role;
    }

    $user->save();

    return response()->json([
        'message' => 'User updated successfully',
        'user' => $user
    ]);
}


    // Optional: delete user
    public function destroy($id, Request $request)
    {
        $authUser = $request->user(); // currently logged-in user

    if ($authUser->role !== 'manager') {
        return response()->json([
            'message' => 'Unauthorized. Only managers can delete users.'
        ], 403); // 403 = Forbidden
    }
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['message' => 'User deleted successfully']);
    }
}
