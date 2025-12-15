<?php
namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{

    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string',
        ]);

        Student::create([
            'full_name' => $request->full_name,
            'is_present' => $request->has('is_present'),
        ]);

        return redirect()->back();
    }

    
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->back();
    }
}
