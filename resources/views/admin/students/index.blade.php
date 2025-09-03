@extends('adminlte::page')
@section('title', 'Manage Students')
@section('content_header')<h1>Manage Students</h1>@stop
@section('content')
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Student Records</h3>
            <div class="card-tools"><a href="{{ route('admin.students.create') }}" class="btn btn-primary btn-sm">Add New Student</a></div>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead><tr><th>Student ID</th><th>Full Name</th><th>Email</th><th>Program</th><th>Action</th></tr></thead>
                <tbody>
                    @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->student_id }}</td>
                        <td>{{ $student->full_name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->program->code ?? 'N/A' }}</td>
                        <td>
                            <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-info btn-xs">Edit</a>
                            <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">No students found.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-3">{{ $students->links() }}</div>
        </div>
    </div>
@stop