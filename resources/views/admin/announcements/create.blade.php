@extends('adminlte::page')
@section('title', 'Create Announcement')
@section('content_header')<h1>Create New Announcement</h1>@stop
@section('content')
    <form action="{{ route('admin.announcements.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group"><label for="title">Title</label><input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>@error('title')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            <div class="form-group"><label for="content">Content</label><textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="5" required>{{ old('content') }}</textarea>@error('content')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            <div class="form-check"><input type="checkbox" name="is_published" class="form-check-input" id="is_published"><label class="form-check-label" for="is_published">Publish this announcement immediately</label></div>
        </div>
        <div class="card-footer"><button type="submit" class="btn btn-primary">Save Announcement</button></div>
    </form>
@stop