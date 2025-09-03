@extends('adminlte::page')
@section('title', 'Add New Grade')
@section('content_header')<h1>Add New Grade</h1>@stop
@section('content')
<div class="card card-primary">
    <div class="card-header"><h3 class="card-title">Enter Grade Details</h3></div>
    <form action="{{ route('admin.grades.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="user_id">Select Student</label>
                <select name="user_id" id="student-select" class="form-control @error('user_id') is-invalid @enderror" required>
                    <option value="">-- Choose a Student --</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" {{ $selectedStudentId == $student->id ? 'selected' : '' }}>
                            {{ $student->full_name }} ({{ $student->email }})
                        </option>
                    @endforeach
                </select>
                @error('user_id') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
            </div>
            <div class="form-group">
                <label for="module_id">Select Module (Registered by Student)</label>
                <select name="module_id" id="module-select" class="form-control @error('module_id') is-invalid @enderror" required disabled>
                    <option value="">-- Select a student first --</option>
                </select>
                @error('module_id') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
            </div>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="academic_year">Academic Year</label>
                        <input type="text" name="academic_year" class="form-control @error('academic_year') is-invalid @enderror" placeholder="e.g., 2023/2024" value="{{ old('academic_year') }}" required>
                        @error('academic_year') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="semester">Semester</label>
                        <select name="semester" class="form-control @error('semester') is-invalid @enderror" required>
                            <option value="">Select...</option>
                            <option value="1" @if(old('semester') == 1) selected @endif>1</option>
                            <option value="2" @if(old('semester') == 2) selected @endif>2</option>
                        </select>
                        @error('semester') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="score">Score (0-100)</label>
                <input type="number" name="score" id="score" class="form-control @error('score') is-invalid @enderror" placeholder="e.g., 85" value="{{ old('score') }}" required>
                @error('score') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Save Grade</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@stop

@section('js')
<script>
    (function() {
        const studentSelect = document.getElementById('student-select');
        const moduleSelect = document.getElementById('module-select');
        function loadModulesForStudent(studentId) {
            moduleSelect.innerHTML = '<option>Loading...</option>';
            moduleSelect.disabled = true;
            if (!studentId) {
                moduleSelect.innerHTML = '<option>-- Select a student first --</option>';
                return;
            }
            fetch(`/admin/students/${studentId}/modules`)
                .then(response => response.json())
                .then(modules => {
                    moduleSelect.innerHTML = '<option value="">-- Select a module --</option>';
                    if (modules.length > 0) {
                        modules.forEach(module => {
                            const option = new Option(module.name + ' (' + module.code + ')', module.id);
                            moduleSelect.add(option);
                        });
                        moduleSelect.disabled = false;
                    } else {
                        moduleSelect.innerHTML = '<option value="">-- This student has not registered for any modules --</option>';
                    }
                });
        }
        studentSelect.addEventListener('change', function() {
            loadModulesForStudent(this.value);
        });
        if (studentSelect.value) {
            loadModulesForStudent(studentSelect.value);
        }
    })();
</script>
@stop