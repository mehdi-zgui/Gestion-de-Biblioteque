@extends('layout')

@section('content')
<h2 style="color:blue;">Edit Books</h2>

<form method="POST" action="{{ route('Library.update', $Library->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="name">Title:</label>
        <input type="text" class="form-control" name="title" value="{{ $Library->title }}" />
    </div>

    <div class="form-group">
        <label for="email">Author:</label>
        <input type="text" class="form-control" name="author" value="{{ $Library->author }}" />
    </div>

    <div class="form-group">
        <label for="phone">Category:</label>
        <input type="text" class="form-control" name="category" value="{{ $Library->category }}" />
    </div>

    <div class="form-group">
        <label for="quantity">Quantity :</label>
        <input type="number" class="form-control" name="quantity" value="{{ $Library->quantity }}" />

    </div>

    <div class="form-group">
        <label for="image">Image :</label>
        <input type="file" name="image" class="form-control">
        <br>
        @if($Library->image)
            <img src="/image/{{ $Library->image }}" width="96" height="96" alt="Student Image">
        @endif
    </div>

    <button type="submit" class="btn btn-primary" style="float:right; width:300px;">Update Book</button>
</form>
@endsection

@push('scripts')
    <script src="{{ asset('js/app.js') }}"></script>
@endpush
