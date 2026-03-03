@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 600px; margin: 50px auto;">
    <div style="padding: 30px; border: 1px solid #ddd; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); background-color: #fff;">
        <h1 style="text-align: center; margin-bottom: 25px; font-size: 28px; color: #333;">Edit Your Profile</h1>

        @if(session('success'))
            <div style="color: green; text-align:center; margin-bottom: 20px; font-weight: bold;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('manager.users.update', $user->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
            @csrf
             @method('PUT')

            <div>
                <label for="name" style="font-weight: bold; display:block; margin-bottom:5px;">Name:</label>
                <input id="name" type="text" name="name" value="{{ $user->name }}" required
                       style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; font-size: 16px;">
                @error('name') <div style="color:red; margin-top:5px;">{{ $message }}</div> @enderror
            </div>

            <div>
                <label for="email" style="font-weight: bold; display:block; margin-bottom:5px;">Email:</label>
                <input id="email" type="email" name="email" value="{{ $user->email }}" required
                       style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; font-size: 16px;">
                @error('email') <div style="color:red; margin-top:5px;">{{ $message }}</div> @enderror
            </div>

            <div>
                <label for="password" style="font-weight: bold; display:block; margin-bottom:5px;">
                    Password <small>(leave blank to keep current)</small>:
                </label>
                <input id="password" type="password" name="password"
                       style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; font-size: 16px;">
                @error('password') <div style="color:red; margin-top:5px;">{{ $message }}</div> @enderror
            </div>

            <div>
                <label for="password_confirmation" style="font-weight: bold; display:block; margin-bottom:5px;">Confirm Password:</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; font-size: 16px;">
            </div>
            <div>
    <label for="role" style="font-weight: bold; display:block; margin-bottom:5px;">
        Role:
    </label>
    <select name="role" id="role"
            style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; font-size:16px;">
        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
        <option value="manager" {{ $user->role === 'manager' ? 'selected' : '' }}>Manager</option>
    </select>
    @error('role') <div style="color:red">{{ $message }}</div> @enderror
</div>

            

            <button type="submit"
                    style="padding:12px; background-color:#28a745; color:white; border:none; border-radius:5px; font-size:16px; cursor:pointer; font-weight:bold;">
                Update Profile
            </button>
        </form>

        <div style="margin-top:20px; text-align:center;">
            <a href="{{ route('dashboard') }}" style="color:#007BFF; text-decoration:none; font-weight:bold;">Back to Dashboard</a>
        </div>
    </div>
</div>
@endsection
