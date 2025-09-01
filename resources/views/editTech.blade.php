@extends('layout')

@section('content')
<h2 style="color:blue;">Edit Student</h2>

<form method="POST" action="{{ route('teachers.update', $teacher->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="name">Name:</label>
        <input type="text" class="form-control" name="name" value="{{ $teacher->name }}" />
    </div>

    <div class="form-group">
        <label for="email">Email:</label>
        <input type="text" class="form-control" name="email" value="{{ $teacher->email }}" />
    </div>

    <div class="form-group">
        <label for="phone">Phone:</label>
        <input type="text" class="form-control" name="phone" value="{{ $teacher->phone }}" />
    </div>

    <div class="form-group">
        <label for="section">Section :</label>
        <select name="section" class="form-control">
            <option value="Math" {{ $teacher->section == 'Math' ? 'selected' : '' }}>Math</option>
            <option value="Svt" {{ $teacher->section == 'Svt' ? 'selected' : '' }}>SVT</option>
            <option value="Physique" {{ $teacher->section == 'Physique' ? 'selected' : '' }}>Physique</option>
            <option value="Informatique" {{ $teacher->section == 'Informatique' ? 'selected' : '' }}>Informatique</option>
        </select>
    </div>

    <div class="form-group">
        <label for="image">Image :</label>
        <input type="file" name="image" class="form-control">
        <br>
        @if($teacher->image)
            <img src="/image/{{ $teacher->image }}" width="96" height="96" alt="Student Image">
        @endif
    </div>

    <button type="submit" class="btn btn-primary" style="float:right; width:300px;">Update Teacher</button>
</form>
@endsection

@push('scripts')
    <script src="{{ asset('js/app.js') }}"></script>
@endpush
