@extends('layouts.app')
@section('content')
<h1>My Profile</h1>
@if(session('success')) <p style="color:green">{{ session('success') }}</p> @endif
<form action="{{ route('profile.update') }}" method="POST">
@csrf @method('PUT')
<label>Name:</label>
<input type="text" name="name" value="{{ $user->name }}"><br>
<label>Email:</label>
<input type="email" name="email" value="{{ $user->email }}"><br>
<button type="submit">Update Profile</button>
</form>
@endsection
