@extends('layout') @section('content')<h1>Students</h1>
<form><input name="q" value="{{$q}}" placeholder="Search name or NIS"><button>Search</button> <a href="{{route('students.create')}}">Add student</a></form>
<table>
    <tr>
        <th>NIS</th>
        <th>Name</th>
        <th>Class</th>
        <th>Actions</th>
    </tr>@foreach($students as $s)<tr>
        <td>{{$s->nis}}</td>
        <td>{{$s->name}}</td>
        <td>{{$s->class_name}}</td>
        <td><a href="{{route('students.edit',$s)}}">Edit</a>
            <form style="display:inline" method="POST" action="{{route('students.destroy',$s)}}">@csrf @method('DELETE')<button class="danger" onclick="return confirm('Delete student?')">Delete</button></form>
        </td>
    </tr>@endforeach
</table>{{ $students->links() }}@endsection