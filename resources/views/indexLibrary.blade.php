@extends('layout')
@section('content')

<div style="margin-bottom: 20px; margin-left: 30px;">
    <a href="{{ route('Library.create') }}" class="btn btn-success" style="float: right;">➕ ADD Book</a>
</div>

<div class="table-wrapper" style="margin-left: 30px;">
    <table class="fl-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>title</th>
                <th>author</th>
                <th>category</th>
                <th>quantity</th>
                <th>Image</th>
                <th>Show</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
        @foreach($Librarys as $Library)
            <tr>
                <td>{{ $Library->id }}</td>
                <td>{{ $Library->title }}</td>
                <td>{{ $Library->author }}</td>
                <td>{{ $Library->category }}</td>
                <td >{{$Library->quantity}}</td>
                <td><img src="/image/{{ $Library->image }}" width="64" height="64"></td>
                <td><a class="btn btn-info" href="{{ route('Library.show', $Library->id) }}">Show</a></td>
                <td><a class="btn btn-primary" href="{{ route('Library.edit', $Library->id) }}">Edit</a></td>
                <td>
                    <form action="{{ route('Library.destroy', $Library->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet Book ?')">Delete</button>
                    </form>
                
                
                @endforeach

        </tbody>
    </table>
    <div style="width: 650px;">
    {!! $Librarys->links() !!}
</div>
    @endsection

