@extends('adminlte::page')

@section('title', 'My Profile')

@section('content_header')
    <h1>My Profile</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        {{-- Profile Information Card --}}
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Profile Information</h3>
            </div>
            <form method="post" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')
                <div class="card-body">
                    {{-- Success Message --}}
                    @if (session('status') === 'profile-updated')
                        <div class="alert alert-success">Profile has been updated successfully.</div>
                    @endif

                    {{-- First Name Field --}}
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" name="first_name" id="first_name" 
                               class="form-control @error('first_name') is-invalid @enderror" 
                               value="{{ old('first_name', $user->first_name) }}" required autofocus>
                        @error('first_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    {{-- Surname Field --}}
                    <div class="form-group">
                        <label for="surname">Surname</label>
                        <input type="text" name="surname" id="surname" 
                               class="form-control @error('surname') is-invalid @enderror" 
                               value="{{ old('surname', $user->surname) }}" required>
                        @error('surname')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    {{-- Email Field --}}
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        {{-- Update Password Card --}}
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Update Password</h3>
            </div>
            <form method="post" action="{{ route('password.update') }}">
                @csrf
                @method('put')
                <div class="card-body">
                    {{-- Success Message --}}
                    @if (session('status') === 'password-updated')
                        <div class="alert alert-success">Password has been updated successfully.</div>
                    @endif

                    {{-- Current Password Field --}}
                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" name="current_password" id="current_password" 
                               class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" required>
                        @error('current_password', 'updatePassword')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    {{-- New Password Field --}}
                    <div class="form-group">
                        <label for="password">New Password</label>
                        <input type="password" name="password" id="password" 
                               class="form-control @error('password', 'updatePassword') is-invalid @enderror" required>
                        @error('password', 'updatePassword')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    {{-- Confirm Password Field --}}
                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" 
                               class="form-control" required>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop