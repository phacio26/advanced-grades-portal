@extends('adminlte::page')
@section('title', 'Module Registration')
@section('content_header')
    <h1>Module Registration</h1>
@stop
@section('content')
    <form action="{{ route('student.modules.register.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="card card-primary">
                    <div class="card-header"><h3 class="card-title">Available Modules</h3></div>
                    <div class="card-body">
                        @forelse ($availableModules as $module)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="{{ $module->id }}" id="module{{ $module->id }}">
                                <label class="form-check-label" for="module{{ $module->id }}">
                                    {{ $module->name }} ({{ $module->code }})
                                </label>
                            </div>
                        @empty
                            <p>No new modules available for registration.</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-success">
                    <div class="card-header"><h3 class="card-title">Currently Registered Modules</h3></div>
                    <div class="card-body">
                        @forelse ($registeredModules as $module)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="{{ $module->id }}" id="module{{ $module->id }}" checked>
                                <label class="form-check-label" for="module{{ $module->id }}">
                                    {{ $module->name }} ({{ $module->code }})
                                </label>
                            </div>
                        @empty
                            <p>You are not registered for any modules.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-lg btn-success">Update My Registrations</button>
    </form>
@stop