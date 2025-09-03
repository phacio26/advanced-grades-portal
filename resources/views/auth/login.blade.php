@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('adminlte_css_pre')
    {{-- Link to our new custom CSS file --}}
    <link rel="stylesheet" href="{{ asset('css/custom-login.css') }}">
@stop

@php( $login_url = View::getSection('login_url') ?? config('adminlte.login_url', 'login') )
@php( $register_url = View::getSection('register_url') ?? config('adminlte.register_url', 'register') )
@php( $password_reset_url = View::getSection('password_reset_url') ?? config('adminlte.password_reset_url', 'password/reset') )

@if (config('adminlte.use_route_url', false))
    @php( $login_url = $login_url ? route($login_url) : '' )
    @php( $register_url = $register_url ? route($register_url) : '' )
    @php( $password_reset_url = $password_reset_url ? route($password_reset_url) : '' )
@else
    @php( $login_url = $login_url ? url($login_url) : '' )
    @php( $register_url = $register_url ? url($register_url) : '' )
    @php( $password_reset_url = $password_reset_url ? url($password_reset_url) : '' )
@endif

@section('auth_header')
    {{-- We will create our own header inside the box --}}
@stop

@section('auth_body')

    {{-- Custom Logo inside the login box --}}
    <div class="login-logo">
        <img src="{{ asset(config('adminlte.auth_logo.img.path', 'img/must_logo.png')) }}"
             alt="{{ config('adminlte.auth_logo.img.alt', 'MUST Logo') }}"
             style="width: {{ config('adminlte.auth_logo.img.width', 120) }}px; height: auto;">
    </div>

    <form action="{{ $login_url }}" method="post">
        @csrf

        {{-- Email Field --}}
        <div class="input-group mb-3">
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" placeholder="{{ __('adminlte::adminlte.email') }}" autofocus>
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-user {{ config('adminlte.classes_auth_icon') }}"></span>
                </div>
            </div>
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        {{-- Password Field --}}
        <div class="input-group mb-3">
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                   placeholder="{{ __('adminlte::adminlte.password') }}">
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock {{ config('adminlte.classes_auth_icon') }}"></span>
                </div>
            </div>
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        {{-- Login Button --}}
        <div class="row">
            <div class="col-12">
                <button type=submit class="btn btn-primary btn-block {{ config('adminlte.classes_auth_btn') }}">
                    <span class="fas fa-sign-in-alt"></span>
                    {{ __('adminlte::adminlte.sign_in') }}
                </button>
            </div>
        </div>
    </form>
@stop

@section('auth_footer')
    {{-- Password Reset Link --}}
    @if(Route::has('password.request'))
        <p class="my-3 text-center">
            <a href="{{ route('password.request') }}">
                {{-- This is the updated text --}}
                Forgot Password?
            </a>
        </p>
    @endif
@stop