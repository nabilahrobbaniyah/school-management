<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function dashboard()
    {
        return view('dashboard', ['total' => Student::count(), 'students' => Student::latest()->take(5)->get()]);
    }
    public function index(Request $r)
    {
        $q = $r->string('q');
        $students = Student::when($q, fn($x) => $x->where('name', 'like', "%$q%")->orWhere('nis', 'like', "%$q%"))->latest()->paginate(10);
        return view('students.index', compact('students', 'q'));
    }
    public function create()
    {
        return view('students.form', ['student' => new Student]);
    }
    public function store(Request $r)
    {
        $data = $r->validate(['nis' => 'required|unique:students,nis', 'name' => 'required|max:120', 'email' => 'nullable|email', 'class_name' => 'required|max:50']);
        Student::create($data);
        return redirect()->route('students.index')->with('ok', 'Student created.');
    }
    public function edit(Student $student)
    {
        return view('students.form', compact('student'));
    }
    public function update(Request $r, Student $student)
    {
        $data = $r->validate(['nis' => 'required|unique:students,nis,' . $student->id, 'name' => 'required|max:120', 'email' => 'nullable|email', 'class_name' => 'required|max:50']);
        $student->update($data);
        return redirect()->route('students.index')->with('ok', 'Student updated.');
    }
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('ok', 'Student deleted.');
    }
}
