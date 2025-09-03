@extends('adminlte::page')

@section('title', 'Edit Grade')

@section('content_header')
    <h1>Edit Grade</h1>
@stop

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Update Grade Details</h3>
        </div>
        
        {{-- The form will submit a PUT request to the update route --}}
        <form action="{{ route('admin.grades.update', $grade->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="card-body">
                {{-- Student Name (Read-only) --}}
                <div class="form-group">
                    <label>Student</label>
                    <input type="text" class="form-control" value="{{ $grade->user->name }}" readonly>
                </div>

                {{-- Module Name (Read-only) --}}
                <div class="form-group">
                    <label>Module</label>
                    <input type="text" class="form-control" value="{{ $grade->module->name }} ({{ $grade->module->code }})" readonly>
                </div>
                
                {{-- Score (Editable) --}}
                <div class="form-group">
                    <label for="score">Score (0-100)</label>
                    <input type="number" name="score" id="score" class="form-control @error('score') is-invalid @enderror" value="{{ old('score', $grade->score) }}">
                    @error('score')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Update Grade</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@stop