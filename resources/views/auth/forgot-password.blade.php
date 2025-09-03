@extends('adminlte::auth.auth-page', ['auth_type' => 'password_reset'])

@section('auth_header')
    <div class="login-logo">
        <a href="{{ route('login') }}">
            <span>{!! config('adminlte.logo', '<b>MUST</b> Portal') !!}</span>
        </a>
    </div>
@stop

@section('auth_body')
    <p class="login-box-msg">{{ __('Forgot your password? No problem. Just enter your email address and we will email you a password reset link.') }}</p>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('password.email') }}" method="post">
        @csrf
        <div class="input-group mb-3">
            <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                   placeholder="{{ __('adminlte::adminlte.email') }}" autofocus>
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-envelope"></span>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block">
            {{ __('Email Password Reset Link') }}
        </button>
    </form>
@stop

@section('auth_footer')
    <p class="my-3 text-center">
        <a href="{{ route('login') }}">
            Return to Login
        </a>
    </p>
@stop