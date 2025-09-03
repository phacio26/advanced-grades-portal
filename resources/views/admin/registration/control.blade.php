@extends('adminlte::page')
@section('title', 'Registration Control')
@section('content_header')<h1>Registration Control</h1>@stop
@section('content')
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card">
        <div class="card-header"><h3 class="card-title">Set Module Registration Status</h3></div>
        <div class="card-body">
            <p>Current Status: 
                <span class="badge {{ $status == 'open' ? 'bg-success' : 'bg-danger' }}">{{ ucfirst($status) }}</span>
            </p>
            <form action="{{ route('admin.registration.update') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="status">Change Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="open" @if($status == 'open') selected @endif>Open Registration</option>
                        <option value="closed" @if($status == 'closed') selected @endif>Close Registration</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update Status</button>
            </form>
        </div>
    </div>
@stop