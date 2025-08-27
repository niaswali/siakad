<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
	public function __construct()
	{
		$this->middleware(['auth','role:Admin']);
	}

	public function index()
	{
		$students = Student::with('classRoom')->paginate(15);
		return view('students.index', compact('students'));
	}

	public function create()
	{
		$classRooms = ClassRoom::orderBy('name')->get();
		return view('students.create', compact('classRooms'));
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'name' => 'required|string|max:255',
			'nis' => 'required|string|max:50|unique:students,nis',
			'class_room_id' => 'nullable|exists:class_rooms,id',
			'parent_name' => 'nullable|string|max:255',
			'parent_phone' => 'nullable|string|max:50',
		]);
		$student = Student::create($validated);
		return redirect()->route('students.show', $student)->with('status','Siswa dibuat');
	}

	public function show(Student $student)
	{
		$student->load('classRoom');
		return view('students.show', compact('student'));
	}

	public function edit(Student $student)
	{
		$classRooms = ClassRoom::orderBy('name')->get();
		return view('students.edit', compact('student','classRooms'));
	}

	public function update(Request $request, Student $student)
	{
		$validated = $request->validate([
			'name' => 'required|string|max:255',
			'nis' => 'required|string|max:50|unique:students,nis,'.$student->id,
			'class_room_id' => 'nullable|exists:class_rooms,id',
			'parent_name' => 'nullable|string|max:255',
			'parent_phone' => 'nullable|string|max:50',
		]);
		$student->update($validated);
		return redirect()->route('students.show', $student)->with('status','Siswa diperbarui');
	}

	public function destroy(Student $student)
	{
		$student->delete();
		return redirect()->route('students.index')->with('status','Siswa dihapus');
	}
}
