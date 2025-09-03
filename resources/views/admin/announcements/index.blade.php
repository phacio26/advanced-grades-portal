@extends('adminlte::page')
@section('title', 'Manage Announcements')
@section('content_header')<h1>Manage Announcements</h1>@stop
@section('content')
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Announcements</h3>
            <div class="card-tools"><a href="{{ route('admin.announcements.create') }}" class="btn btn-primary btn-sm">Create New Announcement</a></div>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead><tr><th>Title</th><th>Status</th><th>Last Updated</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($announcements as $announcement)
                    <tr>
                        <td>{{ $announcement->title }}</td>
                        <td>
                            @if($announcement->is_published)
                                <span class="badge bg-success">Published</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td>{{ $announcement->updated_at->format('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.announcements.edit', $announcement) }}" class="btn btn-info btn-xs">Edit</a>
                            <form action="{{ route('admin.announcements.destroy', $announcement) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">No announcements found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop