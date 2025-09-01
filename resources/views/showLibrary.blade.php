@extends('layout')

@section('content')
<h3>Books Details</h3>

<table style="border:0px;">
    <tr>
        <td>
            <p><b class="lbl">ID : </b> {{ $Library->id }}</p>
            <p><b class="lbl">Title : </b> {{ $Library->title }}</p>
            <p><b class="lbl">Author : </b> {{ $Library->author }}</p>
            <p><b class="lbl">Category : </b> {{ $Library->category }}</p>
            <p><b class="lbl">Quantity : </b> {{ $Library->quantity }}</p>
        </td>
        <td style="padding-left:150px;">
            <img src="{{ asset('image/' . $Library->image) }}" width="128" height="128">
        </td>
    </tr>
</table>
@endsection
