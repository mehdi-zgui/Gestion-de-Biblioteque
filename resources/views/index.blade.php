@extends('layout')
@section('content')

{{-- Bouton Ajouter un étudiant --}}
<div style="margin-bottom: 20px; margin-left: 30px;">
    <a href="{{ route('students.create') }}" class="btn btn-success" style="float: right;">➕ Ajouter un étudiant</a>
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
            @foreach($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td style="color:brown; font-weight: bold;">{{ $student->section }}</td>
                <td><img src="/image/{{ $student->image }}" width="64" height="64"></td>
                <td><a class="btn btn-info" href="{{ route('students.show', $student->id) }}">Show</a></td>
                <td><a class="btn btn-primary" href="{{ route('students.edit', $student->id) }}">Edit</a></td>
                <td>
                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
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
        {!! $students->links() !!}
    </div>
</div>

@endsection
