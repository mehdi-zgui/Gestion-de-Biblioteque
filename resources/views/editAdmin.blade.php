@extends('layout')

@section('content')
<h2 style="color:blue;">Edit personnel administratif</h2>

<form method="POST" action="{{ route('Admin.update', $Admin->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="name">Name:</label>
        <input type="text" class="form-control" name="name" value="{{ $Admin->name }}" />
    </div>

    <div class="form-group">
        <label for="email">Email:</label>
        <input type="text" class="form-control" name="email" value="{{ $Admin->email }}" />
    </div>

    <div class="form-group">
        <label for="phone">Phone:</label>
        <input type="text" class="form-control" name="phone" value="{{ $Admin->phone }}" />
    </div>

    <div class="form-group">
        <label for="section">Section :</label>
        <select name="section" class="form-control">
            <option value="Math" {{ $Admin->section == 'Math' ? 'selected' : '' }}>Math</option>
            <option value="Svt" {{ $Admin->section == 'Svt' ? 'selected' : '' }}>SVT</option>
            <option value="Physique" {{ $Admin->section == 'Physique' ? 'selected' : '' }}>Physique</option>
            <option value="Informatique" {{ $Admin->section == 'Informatique' ? 'selected' : '' }}>Informatique</option>
        </select>
    </div>

    <div class="form-group">
        <label for="image">Image :</label>
        <input type="file" name="image" class="form-control">
        <br>
        @if($Admin->image)
            <img src="/image/{{ $Admin->image }}" width="96" height="96" alt="Admin Image">
        @endif
    </div>

    <button type="submit" class="btn btn-primary" style="float:right; width:300px;">Update personnel administratif</button>
</form>
@endsection

@push('scripts')
    <script src="{{ asset('js/app.js') }}"></script>
@endpush
