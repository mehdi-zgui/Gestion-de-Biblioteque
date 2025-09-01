@extends('layout')

@section('content')
<h3>personnel administratif Details</h3>

<table style="border:0px;">
    <tr>
        <td>
            <p><b class="lbl">ID : </b> {{ $Admin->id }}</p>
            <p><b class="lbl">Name : </b> {{ $Admin->name }}</p>
            <p><b class="lbl">Phone : </b> {{ $Admin->phone }}</p>
            <p><b class="lbl">Email : </b> {{ $Admin->email }}</p>
            <p><b class="lbl">Section : </b> {{ $Admin->section }}</p>
        </td>
        <td style="padding-left:150px;">
            <img src="/image/{{ $Admin->image }}" width="128" height="128">
        </td>
    </tr>
</table>
@endsection
