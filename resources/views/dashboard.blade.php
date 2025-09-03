@extends('adminlte::page')
@section('title', 'Student Dashboard')
@section('content_header')
    <h1>My Dashboard</h1>
@stop
@section('content')
    <div class="alert {{ $remark['class'] }} h4" role="alert">
        <strong>Remark:</strong> {{ $remark['message'] }}
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title">My Academic Results</h3></div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead><tr><th>Module</th><th>Score</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($grades as $grade)
                        <tr>
                            <td>{{ $grade->module->name }} ({{ $grade->module->code }})</td>
                            <td>{{ $grade->score }}</td>
                            <td>
                                @if ($grade->score < 50) <span class="badge bg-danger">Fail</span>
                                @else <span class="badge bg-success">Pass</span> @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">No grades entered for you yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop