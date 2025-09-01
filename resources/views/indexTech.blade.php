@extends('layout')
@section('content')

<div style="margin-bottom: 20px; margin-left: 30px;">
    <a href="{{ route('teachers.create') }}" class="btn btn-success" style="float: right;">➕ ADD Teacher</a>
</div>

<div class="table-wrapper" style="margin-left: 30px;">
    <table class="fl-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Section</th>
                <th>Image</th>
                <th>Show</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teachers as $teacher)
            <tr>
                <td>{{ $teacher->id }}</td>
                <td>{{ $teacher->name }}</td>
                <td>{{ $teacher->email }}</td>
                <td>{{ $teacher->phone }}</td>
                <td style="color:brown; font-weight: bold;">{{ $teacher->section }}</td>
                <td><img src="/image/{{ $teacher->image }}" width="64" height="64"></td>
                <td><a class="btn btn-info" href="{{ route('teachers.show', $teacher->id) }}">Show</a></td>
                <td><a class="btn btn-primary" href="{{ route('teachers.edit', $teacher->id) }}">Edit</a></td>
                <td>
                    <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="width: 650px;">
        {!! $teachers->links() !!}
    </div>
    @endsection

