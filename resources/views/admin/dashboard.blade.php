@extends('adminlte::page')
@section('title', 'Admin Dashboard')
@section('content_header')<h1>Admin Dashboard</h1>@stop
@section('content')
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <div class="card">
        <div class="card-header"><h3 class="card-title">Student Overview</h3></div>
        <div class="card-body">
            @forelse ($students as $student)
                <div class="card card-outline card-primary collapsed-card">
                    <div class="card-header">
                        <h3 class="card-title"><strong>{{ $student->getFullNameAttribute() }}</strong> ({{ $student->student_id ?? 'No ID' }})</h3>
                        <div class="card-tools">
                            @if($student->modules_count > 0)<span class="badge bg-success">Registered</span>@else<span class="badge bg-warning">Not Registered</span>@endif
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i></button>
                        </div>
                    </div>
                    <div class="card-body" style="display: none;">
                        <div class="row">
                            <div class="col-md-8">
                                <h4>Student Details</h4>
                                <dl class="row">
                                    <dt class="col-sm-4">First name</dt><dd class="col-sm-8">{{ $student->first_name }}</dd>
                                    <dt class="col-sm-4">Surname</dt><dd class="col-sm-8">{{ $student->surname }}</dd>
                                    <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $student->email }}</dd>
                                    <dt class="col-sm-4">Gender</dt><dd class="col-sm-8">{{ $student->gender }}</dd>
                                    <dt class="col-sm-4">Date of Birth</dt><dd class="col-sm-8">{{ $student->date_of_birth ? $student->date_of_birth->format('d M Y') : 'N/A' }}</dd>
                                    <dt class="col-sm-4">Program</dt><dd class="col-sm-8">{{ $student->program->name ?? 'N/A' }}</dd>
                                    <dt class="col-sm-4">Admission Year</dt><dd class="col-sm-8">{{ $student->admission_year }}</dd>
                                </dl>
                                <hr>
                                <h4>Grades & Actions</h4>
                                <a href="{{ route('admin.grades.create', ['student_id' => $student->id]) }}" class="btn btn-success btn-sm mb-2">Add Grade for this Student</a>
                            </div>

                            {{-- =============================================== --}}
                            {{-- ==        UPDATED PROFILE PICTURE LOGIC        == --}}
                            {{-- =============================================== --}}
                            <div class="col-md-4 text-center">
                                @if($student->profile_photo_path)
                                    <img src="{{ asset('storage/' . $student->profile_photo_path) }}" 
                                         class="img-circle" alt="{{ $student->name }}" width="90">
                                @else
                                    <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" 
                                         class="img-circle" alt="User Image" width="90">
                                @endif
                                <h5 class="mt-2">{{ $student->student_id ?? 'No ID Set' }}</h5>
                            </div>
                            {{-- =============================================== --}}

                        </div>
                        <table class="table table-sm table-bordered">
                            <thead><tr><th>Module</th><th>Score</th><th style="width: 120px;">Actions</th></tr></thead>
                            <tbody>
                                @forelse ($student->grades as $grade)
                                <tr>
                                    <td>{{ $grade->module->name }} ({{ $grade->module->code }})</td>
                                    <td><span class="badge {{ $grade->score < 50 ? 'bg-danger' : 'bg-success' }}">{{ $grade->score }}</span></td>
                                    <td>
                                        <a href="{{ route('admin.grades.edit', $grade->id) }}" class="btn btn-info btn-xs">Edit</a>
                                        <form action="{{ route('admin.grades.destroy', $grade->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center">No grades entered.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <p>No students have registered yet.</p>
            @endforelse
        </div>
    </div>
@stop