@extends('adminlte::page')

@section('title', 'Manage Modules')

@section('content_header')
    <h1>Manage Modules</h1>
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
            <h3 class="card-title">All Available Modules</h3>
            <div class="card-tools">
                <a href="{{ route('admin.modules.create') }}" class="btn btn-primary btn-sm">Add New Module</a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Program</th>
                        <th>Year</th>
                        <th>Credits</th> {{-- ADDED: New header --}}
                        <th style="width: 120px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($modules as $module)
                    <tr>
                        <td>{{ $module->code }}</td>
                        <td>{{ $module->name }}</td>
                        <td>{{ $module->program->name ?? 'N/A' }}</td>
                        <td>{{ $module->year_of_study }}</td>
                        <td>{{ $module->credits }}</td> {{-- ADDED: New data cell --}}
                        <td>
                            <a href="{{ route('admin.modules.edit', $module->id) }}" class="btn btn-info btn-xs">Edit</a>
                            
                            <form action="{{ route('admin.modules.destroy', $module) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No modules have been created yet.</td> {{-- UPDATED: colspan from 5 to 6 --}}
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop