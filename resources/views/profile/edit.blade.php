@extends('layouts.app')

@section('content')
<div style="min-height:100vh; background:#f4f6f9; font-family:Arial, sans-serif; padding:30px;">

    <div style="max-width:900px; margin:auto;">

        {{-- ================= PAGE HEADER ================= --}}
        <div style="background:#1f2937; color:white; padding:20px; border-radius:8px; margin-bottom:25px;">
            <h2 style="margin:0;">👤 Profile Settings</h2>
            <small>Manage your personal information and security</small>
        </div>

        {{-- ================= PROFILE CARD ================= --}}
        <div style="background:white; padding:25px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1);">

            <h3 style="margin-top:0; border-bottom:1px solid #e5e7eb; padding-bottom:10px;">
                ✏️ Update Profile
            </h3>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div style="margin-bottom:15px;">
                    <label style="font-weight:bold;">Name</label>
                    <input type="text" name="name"
                        value="{{ old('name', $user->name) }}"
                        style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:5px;">
                </div>

                <div style="margin-bottom:15px;">
                    <label style="font-weight:bold;">Email</label>
                    <input type="email" name="email"
                        value="{{ old('email', $user->email) }}"
                        style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:5px;">
                </div>

                <div style="margin-bottom:15px;">
                    <label style="font-weight:bold;">New Password</label>
                    <input type="password" name="password"
                        placeholder="Leave blank to keep current password"
                        style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:5px;">
                </div>

                <div style="margin-bottom:20px;">
                    <label style="font-weight:bold;">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                        style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:5px;">
                </div>

                <button type="submit"
                    style="padding:10px 18px; background:#2563eb; color:white; border:none; border-radius:6px; cursor:pointer;">
                    💾 Update Profile
                </button>
            </form>
        </div>

        {{-- ================= DANGER ZONE ================= --}}
        <div style="background:white; padding:25px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1); margin-top:30px;">

            <h3 style="margin-top:0; color:#dc2626;">
                ⚠️ Danger Zone
            </h3>

            <p style="color:#6b7280;">
                Deleting your account is permanent and cannot be undone.
            </p>

            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')

                <button
                    onclick="return confirm('Are you sure you want to delete your account? This action cannot be undone.')"
                    style="padding:10px 18px; background:#dc2626; color:white; border:none; border-radius:6px; cursor:pointer;">
                    🗑️ Delete Account
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
