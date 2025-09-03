@extends('adminlte::auth.auth-page', ['auth_type' => 'register'])

@section('auth_body')
    <form action="{{ route('register') }}" method="post" enctype="multipart/form-data">
        @csrf
        
        {{-- First Name --}}
        <div class="input-group mb-3">
            <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}" placeholder="First Name" autofocus>
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-user"></span></div></div>
            @error('first_name') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
        </div>

        {{-- Surname --}}
        <div class="input-group mb-3">
            <input type="text" name="surname" class="form-control @error('surname') is-invalid @enderror" value="{{ old('surname') }}" placeholder="Surname">
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-user"></span></div></div>
            @error('surname') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
        </div>

        {{-- Student ID --}}
        <div class="input-group mb-3">
            <input type="text" name="student_id" class="form-control @error('student_id') is-invalid @enderror" value="{{ old('student_id') }}" placeholder="Student ID (e.g., BIT/023/21)">
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-id-card"></span></div></div>
            @error('student_id') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
        </div>

        {{-- Profile Picture --}}
        <div class="form-group">
            <label for="profile_photo">Profile Picture (Optional)</label>
            <div class="input-group">
                <div class="custom-file">
                    <input type="file" class="custom-file-input @error('profile_photo') is-invalid @enderror" id="profile_photo" name="profile_photo">
                    <label class="custom-file-label" for="profile_photo">Choose file</label>
                </div>
            </div>
            @error('profile_photo') <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span> @enderror
        </div>
        
        {{-- Other fields... --}}
        <div class="input-group mb-3">
            <select name="gender" class="form-control @error('gender') is-invalid @enderror">
                <option value="">Select Gender</option>
                <option value="Male" @if(old('gender') == 'Male') selected @endif>Male</option>
                <option value="Female" @if(old('gender') == 'Female') selected @endif>Female</option>
            </select>
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-venus-mars"></span></div></div>
            @error('gender') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
        </div>
        <div class="input-group mb-3">
            <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth') }}">
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-calendar-alt"></span></div></div>
            @error('date_of_birth') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
        </div>
        <div class="input-group mb-3">
            <input type="text" name="program_name" class="form-control @error('program_name') is-invalid @enderror" value="{{ old('program_name') }}" placeholder="Program of Study" required>
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-graduation-cap"></span></div></div>
            @error('program_name') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
        </div>
        <div class="input-group mb-3">
            <input type="number" name="admission_year" class="form-control @error('admission_year') is-invalid @enderror" value="{{ old('admission_year') }}" placeholder="Admission Year" min="2000" max="{{ date('Y') }}">
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-calendar-check"></span></div></div>
            @error('admission_year') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
        </div>
        <div class="input-group mb-3">
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Email">
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
            @error('email') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
        </div>
        <div class="input-group mb-3">
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password">
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
            @error('password') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
        </div>
        <div class="input-group mb-3">
            <input type="password" name="password_confirmation" class="form-control" placeholder="Retype password">
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Register</button>
    </form>
@stop

{{-- ======================================================= --}}
{{-- ==       THIS NEW SECTION FIXES THE FILE LABEL       == --}}
{{-- ======================================================= --}}
@section('js')
<script>
    // Listen for a change on the file input field
    document.getElementById('profile_photo').addEventListener('change', function(e) {
        // Get the name of the file
        var fileName = e.target.files[0].name;
        // Find the label associated with the input
        var nextSibling = e.target.nextElementSibling;
        // Set the label's text to the name of the file
        nextSibling.innerText = fileName;
    });
</script>
@stop
{{-- ======================================================= --}}