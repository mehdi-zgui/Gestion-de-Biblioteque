@extends('layout')
@section('content')

<div style="display: flex; justify-content: center; margin-top: 50px;">
    <table border="0" style="width:800px;">
        <tr>
            <td style="text-align: center;">
                <a href="{{ route('students.index') }}">
                    <img src="img/student.jpg" width="175" height="175" style="cursor:pointer;">
                </a>
            </td>
            <td style="text-align: center;">
                <a href="{{ route('teachers.index') }}">
                    <img src="img/teacher.png" width="175" height="175" style="cursor:pointer;">
                </a>    
            </td> 
        </tr>
        <tr>
            <td style="text-align: center;">
            <a href="{{ route('Library.index') }}">
                    <img src="img/library.png" width="175" height="175" style="cursor:pointer;">
                </a>             </td>


            <td style="text-align: center;">
            <a href="{{ route('Admin.index') }}">
                    <img src="img/administrator.png" width="175" height="175" style="cursor:pointer;">
                </a> 
                        </td> 
        </tr>
    </table>
</div>

@endsection
