@extends('adminlte::page')

@section('title', 'Examination Results')

@section('content_header')
    <h1>My Examination Results</h1>
@stop

@section('content')
    <div class="alert {{ $senateRecommendation['class'] }} h4" role="alert">
        <strong>Senate Recommendation:</strong> 
        {{ $senateRecommendation['message'] }}
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">My Academic Results</h3>
            <div class="card-tools">
                <a href="{{ route('student.results.download') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-download"></i> Download (PDF)
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Module</th>
                        <th>Score</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($grades as $grade)
                        <tr>
                            <td>{{ $loop->iteration }}.</td>
                            <td>{{ $grade->module->name }} ({{ $grade->module->code }})</td>
                            <td>{{ $grade->score }}</td>
                            <td>
                                @if ($grade->score < 50)
                                    <span class="badge bg-danger">Fail</span>
                                @else
                                    <span class="badge bg-success">Pass</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No grades have been entered for you yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop