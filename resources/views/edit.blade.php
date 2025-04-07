@extends('layout')

@section('content')
<h2 style="color:blue;">Edit Student</h2>

<form method="POST" action="{{ route('students.update', $student->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="name">Name:</label>
        <input type="text" class="form-control" name="name" value="{{ $student->name }}" />
    </div>

    <div class="form-group">
        <label for="email">Email:</label>
        <input type="text" class="form-control" name="email" value="{{ $student->email }}" />
    </div>

    <div class="form-group">
        <label for="phone">Phone:</label>
        <input type="text" class="form-control" name="phone" value="{{ $student->phone }}" />
    </div>

    <div class="form-group">
        <label for="section">Section :</label>
        <select name="section" class="form-control">
            <option value="Math" {{ $student->section == 'Math' ? 'selected' : '' }}>Math</option>
            <option value="Svt" {{ $student->section == 'Svt' ? 'selected' : '' }}>SVT</option>
            <option value="Physique" {{ $student->section == 'Physique' ? 'selected' : '' }}>Physique</option>
            <option value="Informatique" {{ $student->section == 'Informatique' ? 'selected' : '' }}>Informatique</option>
        </select>
    </div>

    <div class="form-group">
        <label for="image">Image :</label>
        <input type="file" name="image" class="form-control">
        <br>
        @if($student->image)
            <img src="/image/{{ $student->image }}" width="96" height="96" alt="Student Image">
        @endif
    </div>

    <button type="submit" class="btn btn-primary" style="float:right; width:300px;">Update Student</button>
</form>
@endsection

@push('scripts')
    <script src="{{ asset('js/app.js') }}"></script>
@endpush
