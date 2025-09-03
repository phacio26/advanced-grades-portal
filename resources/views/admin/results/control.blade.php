@extends('adminlte::page')

@section('title', 'Results Control')

@section('content_header')
    <h1>Results Control</h1>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-check"></i> Success!</h5>
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Set Examination Results Status</h3>
        </div>
        <div class="card-body">
            <p>Current Status: 
                <span class="badge {{ $status == 'published' ? 'bg-success' : 'bg-danger' }}">{{ ucfirst($status) }}</span>
            </p>
            <form action="{{ route('admin.results.update') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="status">Change Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="published" @if($status == 'published') selected @endif>Publish Results</option>
                        <option value="hidden" @if($status == 'hidden') selected @endif>Hide Results</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update Status</button>
            </form>
        </div>
    </div>
@stop