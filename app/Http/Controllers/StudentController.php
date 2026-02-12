<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Town;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $students = Student::query();

        if ($request->has('search') && $request->search != '') {
            $students = $students->where('name', 'like', '%' . $request->search . '%');
        }

        $students = $students->get();
        $selectedStudent = null;

        if ($request->has('student')) {
            $selectedStudent = Student::find($request->student);
        } else {
            $selectedStudent = $students->first();
        }
        return view('welcome', ['students' => $students, 'selectedStudent' => $selectedStudent]);
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $towns = Town::all();
        return view('students.create', ['towns' => $towns]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des données de l'étudiant
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'address' => 'required|string',
            'phone' => 'required|string',
            'birth_date' => 'nullable|date',
            'town_id' => 'required|exists:towns,id',
        ]);

        Student::create($request->all());

        return redirect()->route('welcome')
            ->with('success', 'Student successfully added');
    }


    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return view('welcome', ['students' => $student]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $towns = Town::all();
        return view('students.edit', ['student' => $student, 'towns' => $towns]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'birth_date' => 'nullable|date',
            'town_id' => 'required|exists:towns,id',
        ]);


        $student->update([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
            'birth_date' => $request->birth_date,
            'town_id' => $request->town_id,
        ]);

        return redirect()->route('welcome', ['student' => $student->id])
            ->with('success', 'Student successfully modified');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('welcome')->with('success', 'Student deleted
        successfully.');
    }
}
