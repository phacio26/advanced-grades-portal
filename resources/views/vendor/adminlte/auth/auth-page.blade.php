@extends('adminlte::master')

@section('adminlte_css')
    {{-- This is the line we are removing. The line below it is what we want. --}}
    {{-- @vite(['resources/sass/app.scss', 'resources/js/app.js']) --}}
    
    {{-- Custom CSS from our previous edits should be linked in the child views --}}
    {{-- like login.blade.php, so this section can be simple. --}}
    @yield('css')
@stop

@section('classes_body', 'login-page')

@php( $login_url = View::getSection('login_url') ?? config('adminlte.login_url', 'login') )
@php( $register_url = View::getSection('register_url') ?? config('adminlte.register_url', 'register') )

@if (config('adminlte.use_route_url', false))
    @php( $login_url = $login_url ? route($login_url) : '' )
    @php( $register_url = $register_url ? route($register_url) : '' )
@else
    @php( $login_url = $login_url ? url($login_url) : '' )
    @php( $register_url = $register_url ? url($register_url) : '' )
@endif

@section('body')
    <div class="login-box">

        {{-- Logo --}}
        <div class="login-logo">
            <a href="{{ $login_url }}">
                {!! config('adminlte.logo', '<b>Admin</b>LTE') !!}
            </a>
        </div>

        {{-- Card --}}
        <div class="card {{ config('adminlte.classes_auth_card') }}">

            {{-- Card Header --}}
            @hasSection('auth_header')
                <div class="card-header {{ config('adminlte.classes_auth_header') }}">
                    <h3 class="card-title float-none text-center">
                        @yield('auth_header')
                    </h3>
                </div>
            @endif

            {{-- Card Body --}}
            <div class="card-body login-card-body {{ config('adminlte.classes_auth_body') }}">
                @yield('auth_body')
            </div>

            {{-- Card Footer --}}
            @hasSection('auth_footer')
                <div class="card-footer {{ config('adminlte.classes_auth_footer') }}">
                    @yield('auth_footer')
                </div>
            @endif

        </div>

    </div>
@stop

@section('adminlte_js')
    @yield('js')
@stop