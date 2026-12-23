@extends('layout') @section('content')<h1>School dashboard</h1>
<p class="muted">Student overview</p>
<h2>{{ $total }} registered students</h2><a href="{{route('students.index')}}">Manage students</a>
<h3>Recently added</h3>
<ul>@foreach($students as $s)<li>{{ $s->name }} — {{ $s->class_name }}</li>@endforeach</ul>@endsection