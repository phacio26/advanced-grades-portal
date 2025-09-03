@extends('adminlte::page')
@section('title', 'Edit Announcement')
@section('content_header')<h1>Edit Announcement</h1>@stop
@section('content')
    <form action="{{ route('admin.announcements.update', $announcement) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group"><label for="title">Title</label><input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $announcement->title) }}" required>@error('title')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            <div class="form-group"><label for="content">Content</label><textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="5" required>{{ old('content', $announcement->content) }}</textarea>@error('content')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
            <div class="form-check"><input type="checkbox" name="is_published" class="form-check-input" id="is_published" @if(old('is_published', $announcement->is_published)) checked @endif><label class="form-check-label" for="is_published">Publish this announcement</label></div>
        </div>
        <div class="card-footer"><button type="submit" class="btn btn-primary">Update Announcement</button></div>
    </form>
@stop