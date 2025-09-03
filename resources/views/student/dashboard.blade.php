@extends('adminlte::page')
@section('title', 'Student Dashboard')
@section('content_header')<h1>My Dashboard</h1>@stop
@section('content')
    {{-- ANNOUNCEMENTS SECTION --}}
    <div class="card card-warning">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-bullhorn"></i> Recent Announcements</h3></div>
        <div class="card-body">
            @forelse($announcements as $announcement)
                <div class="callout callout-info">
                    <h5>{{ $announcement->title }}</h5>
                    <p>{{ $announcement->content }}</p>
                    <small class="text-muted">Posted on: {{ $announcement->created_at->format('d M Y') }}</small>
                </div>
            @empty
                <p>No recent announcements.</p>
            @endforelse
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            {{-- Main action cards --}}
            <div class="card card-primary card-outline">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-graduation-cap"></i> Examination Board</h3></div>
                <div class="card-body">
                    <p>Access your official semester results and academic recommendations.</p>
                    {{-- Check if results are published --}}
                    @php
                        $resultsStatus = DB::table('settings')->where('key', 'results_status')->value('value');
                    @endphp
                    
                    @if($resultsStatus == 'published')
                        {{-- THIS BUTTON HAS BEEN UPDATED --}}
                        <a href="{{ route('student.results.index') }}" class="btn btn-primary">
                            View Examination Results
                        </a>
                    @else
                        <p class="text-danger font-weight-bold">Results are currently not available.</p>
                    @endif
                </div>
            </div>
            @if($registrationStatus == 'open')
                <div class="card card-success card-outline">
                    <div class="card-header"><h3 class="card-title"><i class="fas fa-book"></i> Module Registration</h3></div>
                    <div class="card-body"><p class="text-success font-weight-bold">Module registration is open!</p><a href="{{ route('student.modules.register.index') }}" class="btn btn-success">Click to Register</a></div>
                </div>
            @else
                <div class="card card-danger card-outline">
                    <div class="card-header"><h3 class="card-title"><i class="fas fa-book"></i> Module Registration</h3></div>
                    <div class="card-body"><p class="text-danger font-weight-bold">Module registration is currently closed.</p></div>
                </div>
            @endif
        </div>
        <div class="col-lg-4">
            {{-- My Information card --}}
            <div class="card card-info">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-user"></i> My Information</h3></div>
                <div class="card-body">
                    <div class="text-center">@if(Auth::user()->profile_photo_path)<img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" class="img-circle" alt="{{ Auth::user()->name }}" width="90">@else<img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" class="img-circle" alt="User Image" width="90">@endif<h4 class="mt-2">{{ $user->student_id ?? 'No ID Set' }}</h4></div><hr>
                    <strong><i class="fas fa-user mr-1"></i> First name</strong><p class="text-muted">{{ $user->first_name }}</p>
                    <strong><i class="fas fa-user mr-1"></i> Surname</strong><p class="text-muted">{{ $user->surname }}</p>
                    <strong><i class="fas fa-venus-mars mr-1"></i> Gender</strong><p class="text-muted">{{ $user->gender }}</p>
                    <strong><i class="fas fa-calendar-alt mr-1"></i> Date of birth</strong><p class="text-muted">{{ $user->date_of_birth ? $user->date_of_birth->format('d M Y') : 'N/A' }}</p>
                    <strong><i class="fas fa-graduation-cap mr-1"></i> Program</strong><p class="text-muted">{{ $user->program->name ?? ($user->program->code ?? 'N/A') }}</p>
                    <strong><i class="fas fa-calendar-check mr-1"></i> Admission year</strong><p class="text-muted">{{ $user->admission_year }}</p>
                </div>
            </div>
        </div>
    </div>
@stop