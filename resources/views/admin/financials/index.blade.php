@extends('adminlte::page')
@section('title', 'Financial Management')
@section('content_header')<h1>Financial Management</h1>@stop
@section('content')
    <div class="card">
        <div class="card-header"><h3 class="card-title">Select a Student to Manage Finances</h3></div>
        <div class="card-body">
            <table class="table table-hover">
                <thead><tr><th>Student ID</th><th>Full Name</th><th>Program</th><th>Action</th></tr></thead>
                <tbody>
                    @foreach ($students as $student)
                    <tr>
                        <td>{{ $student->student_id }}</td>
                        <td>{{ $student->full_name }}</td>
                        <td>{{ $student->program->code ?? 'N/A' }}</td>
                        <td><a href="{{ route('admin.financials.manage', $student) }}" class="btn btn-primary btn-sm">Manage</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-3">{{ $students->links() }}</div>
        </div>
    </div>
@stop