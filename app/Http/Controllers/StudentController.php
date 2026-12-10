<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        return view('student.list');
    }

    public function data(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $search = $validated['search'] ?? '';
        $page = (int) ($validated['page'] ?? 1);
        $perPage = 10;

        $query = Student::query();

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $totalStudents = (clone $query)->count();
        $lastPage = max(1, (int) ceil($totalStudents / $perPage));
        $currentPage = min($page, $lastPage);
        $students = $query
            ->orderBy('id')
            ->take($perPage)
            ->skip(($currentPage - 1) * $perPage)
            ->get();

        return response()->json([
            'students' => $students,
            'current_page' => $currentPage,
            'last_page' => $lastPage,
        ]);
    }

    public function show(Student $student){
        return view('student.detail', [
            'student' => $student,
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request){
        $student = Student::create($request->validate($this->rules()));

        return redirect()
            ->route('students.index')
            ->with('success', "Student ($student->name) created successfully!");
    }

    public function edit(Student $student){
        return view('student.edit', [
            'student' => $student,
        ]);
    }

    public function update(Request $request, Student $student){
        $student->update($request->validate($this->rules($student)));

        return redirect()
            ->route('students.show', $student)
            ->with('success','Student updated successfully!');
    }

    public function destroy(Student $student){
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
            ];
    }
}
