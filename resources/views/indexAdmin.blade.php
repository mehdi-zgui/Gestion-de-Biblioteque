@extends('layout')
@section('content')

<div style="margin-bottom: 20px; margin-left: 30px;">
    <a href="{{ route('Admin.create') }}" class="btn btn-success" style="float: right;">➕ ADD personnel administratif</a>
</div>

<div class="table-wrapper" style="width: fit-content; margin: 0 auto 30px auto;">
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
        @foreach($Admins as $Admin)
            <tr>
                <td>{{ $Admin->id }}</td>
                <td>{{ $Admin->name }}</td>
                <td>{{ $Admin->email }}</td>
                <td>{{ $Admin->phone }}</td>
                <td style="color:brown; font-weight: bold;">{{ $Admin->section }}</td>
                <td><img src="/image/{{ $Admin->image }}" width="64" height="64"></td>
                <td><a class="btn btn-info" href="{{ route('Admin.show', $Admin->id) }}">Show</a></td>
                <td><a class="btn btn-primary" href="{{ route('Admin.edit', $Admin->id) }}">Edit</a></td>
                <td>
                    <form action="{{ route('Admin.destroy', $Admin->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="width: 650px;">
    {!! $Admins->links() !!}

    </div>
    @endsection

