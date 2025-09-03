@extends('adminlte::page')

@section('title', 'Add New Module')

@section('content_header')
    <h1>Add New Module</h1>
@stop

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Enter New Module Details</h3>
    </div>

    <form action="{{ route('admin.modules.store') }}" method="POST">
        @csrf
        <div class="card-body">

            {{-- Module Code --}}
            <div class="form-group">
                <label for="code">Module Code</label>
                <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" 
                       placeholder="e.g., COS101" value="{{ old('code') }}" required>
                @error('code') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
            </div>

            {{-- Module Name --}}
            <div class="form-group">
                <label for="name">Module Name</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                       placeholder="e.g., Introduction to Programming" value="{{ old('name') }}" required>
                @error('name') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
            </div>

            {{-- Program Name --}}
            <div class="form-group">
                <label for="program_name">Program</label>
                <input type="text" name="program_name" id="program_name" class="form-control @error('program_name') is-invalid @enderror" 
                       placeholder="Enter full program name" value="{{ old('program_name') }}" required>
                <small class="form-text text-muted">
                    If the program doesn't exist, it will be created automatically.
                </small>
                @error('program_name') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
            </div>
            
            {{-- Year of Study --}}
            <div class="form-group">
                <label for="year_of_study">Year of Study</label>
                <select name="year_of_study" id="year_of_study" class="form-control @error('year_of_study') is-invalid @enderror" required>
                    <option value="">Select Year</option>
                    <option value="1" @if(old('year_of_study') == 1) selected @endif>Year 1</option>
                    <option value="2" @if(old('year_of_study') == 2) selected @endif>Year 2</option>
                    <option value="3" @if(old('year_of_study') == 3) selected @endif>Year 3</option>
                    <option value="4" @if(old('year_of_study') == 4) selected @endif>Year 4</option>
                    <option value="5" @if(old('year_of_study') == 5) selected @endif>Year 5</option>
                </select>
                @error('year_of_study') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
            </div>

            {{-- ADDED: Module Credits --}}
            <div class="form-group">
                <label for="credits">Module Credits</label>
                <input type="number" name="credits" id="credits" class="form-control @error('credits') is-invalid @enderror" 
                       placeholder="e.g., 8" value="{{ old('credits', '8') }}" min="1" max="15" required>
                @error('credits')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Save Module</button>
            <a href="{{ route('admin.modules.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@stop