@extends('adminlte::page')
@section('title', 'Edit Student')
@section('content_header')<h1>Edit Student: {{ $student->full_name }}</h1>@stop
@section('content')
<div class="card card-primary">
    <div class="card-header"><h3 class="card-title">Update Student Details</h3></div>
    <form action="{{ route('admin.students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 form-group"><label>First Name</label><input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name', $student->first_name) }}" required>@error('first_name')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
                <div class="col-md-6 form-group"><label>Surname</label><input type="text" name="surname" class="form-control @error('surname') is-invalid @enderror" value="{{ old('surname', $student->surname) }}" required>@error('surname')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group"><label>Student ID</label><input type="text" name="student_id" class="form-control @error('student_id') is-invalid @enderror" value="{{ old('student_id', $student->student_id) }}" required>@error('student_id')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
                <div class="col-md-6 form-group"><label>Email Address</label><input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $student->email) }}" required>@error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group"><label>Program of Study</label><select name="program_id" class="form-control @error('program_id') is-invalid @enderror" required><option value="">Select Program</option>@foreach($programs as $program)<option value="{{ $program->id }}" @if(old('program_id', $student->program_id) == $program->id) selected @endif>{{ $program->name }}</option>@endforeach</select>@error('program_id')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
                <div class="col-md-6 form-group"><label>Admission Year</label><input type="number" name="admission_year" class="form-control @error('admission_year') is-invalid @enderror" value="{{ old('admission_year', $student->admission_year) }}" required>@error('admission_year')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            </div>
            <hr><p class="text-muted">Leave password fields blank to keep the current password.</p>
            <div class="row">
                <div class="col-md-6 form-group"><label>New Password</label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror">@error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
                <div class="col-md-6 form-group"><label>Confirm New Password</label><input type="password" name="password_confirmation" class="form-control"></div>
            </div>
        </div>
        <div class="card-footer"><button type="submit" class="btn btn-primary">Update Student</button></div>
    </form>
</div>
@stop