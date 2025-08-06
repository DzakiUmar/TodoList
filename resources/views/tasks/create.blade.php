@extends('layouts.app')

@section('content')
<h1 class="mb-4">Add New Task</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required value="{{ old('title') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control">{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Deadline</label>
        <input type="date" name="deadline" class="form-control" required value="{{ old('deadline') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control" required>
            <option value="Penting sekali" {{ old('status') == 'Penting sekali' ? 'selected' : '' }}>Penting sekali</option>
            <option value="Menengah" {{ old('status') == 'Menengah' ? 'selected' : '' }}>Menengah</option>
            <option value="Tidak harus" {{ old('status') == 'Tidak harus' ? 'selected' : '' }}>Tidak harus</option>
        </select>
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" name="is_completed" class="form-check-input" id="is_completed" {{ old('is_completed') ? 'checked' : '' }}>
        <label class="form-check-label" for="is_completed">Tandai sebagai selesai</label>
    </div>

    <button type="submit" class="btn btn-success">Save Task</button>
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection