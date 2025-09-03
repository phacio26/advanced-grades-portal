@extends('adminlte::page')

@section('title', 'Edit Module')

@section('content_header')
    <h1>Edit Module</h1>
@stop

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Update Module Details</h3>
    </div>
    
    <form action="{{ route('admin.modules.update', $module->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- Important: Use PUT method for updates --}}
        
        <div class="card-body">
            {{-- Module Code --}}
            <div class="form-group">
                <label for="code">Module Code</label>
                <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" 
                       value="{{ old('code', $module->code) }}" required>
                @error('code') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
            </div>

            {{-- Module Name --}}
            <div class="form-group">
                <label for="name">Module Name</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                       value="{{ old('name', $module->name) }}" required>
                @error('name') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
            </div>

            {{-- Program Name --}}
            <div class="form-group">
                <label for="program_name">Program</label>
                <input type="text" name="program_name" id="program_name" class="form-control @error('program_name') is-invalid @enderror" 
                       value="{{ old('program_name', $module->program->name) }}" required>
                <small class="form-text text-muted">If the program doesn't exist, it will be created automatically.</small>
                @error('program_name') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
            </div>

            {{-- Year of Study --}}
            <div class="form-group">
                <label for="year_of_study">Year of Study</label>
                <select name="year_of_study" id="year_of_study" class="form-control @error('year_of_study') is-invalid @enderror" required>
                    <option value="">Select Year</option>
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ old('year_of_study', $module->year_of_study) == $i ? 'selected' : '' }}>Year {{ $i }}</option>
                    @endfor
                </select>
                @error('year_of_study') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
            </div>

            {{-- ADDED: Module Credits --}}
            <div class="form-group">
                <label for="credits">Module Credits</label>
                <input type="number" name="credits" id="credits" class="form-control @error('credits') is-invalid @enderror" 
                       value="{{ old('credits', $module->credits) }}" min="1" max="15" required>
                @error('credits')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update Module</button>
            <a href="{{ route('admin.modules.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@stop