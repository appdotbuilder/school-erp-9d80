<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Family;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Inertia\Inertia;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with(['user', 'family'])
            ->latest()
            ->paginate(10);
        
        return Inertia::render('students/index', [
            'students' => $students
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $families = Family::active()->get();
        $roles = Role::active()->where('name', 'student')->get();
        
        return Inertia::render('students/create', [
            'families' => $families,
            'roles' => $roles,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request)
    {
        $userData = $request->validated();
        
        // Create user first
        $user = User::create([
            'name' => $userData['name'],
            'email' => $userData['email'],
            'password' => bcrypt($userData['password'] ?? 'student123'),
            'user_type' => 'student',
            'phone' => $userData['phone'] ?? null,
            'address' => $userData['address'] ?? null,
            'date_of_birth' => $userData['date_of_birth'] ?? null,
            'gender' => $userData['gender'] ?? null,
            'student_id' => $userData['student_number'],
            'role_id' => Role::where('name', 'student')->first()?->id,
        ]);

        // Create student profile
        $student = Student::create([
            'user_id' => $user->id,
            'family_id' => $userData['family_id'] ?? null,
            'student_number' => $userData['student_number'],
            'grade_level' => $userData['grade_level'],
            'class_name' => $userData['class_name'] ?? null,
            'enrollment_date' => $userData['enrollment_date'] ?? now(),
            'status' => 'active',
            'medical_info' => $userData['medical_info'] ?? null,
            'academic_info' => $userData['academic_info'] ?? null,
        ]);

        return redirect()->route('students.show', $student)
            ->with('success', 'Student created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student->load(['user', 'family']);
        
        return Inertia::render('students/show', [
            'student' => $student
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $student->load(['user', 'family']);
        $families = Family::active()->get();
        
        return Inertia::render('students/edit', [
            'student' => $student,
            'families' => $families,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $userData = $request->validated();
        
        // Update user
        $student->user->update([
            'name' => $userData['name'],
            'email' => $userData['email'],
            'phone' => $userData['phone'] ?? null,
            'address' => $userData['address'] ?? null,
            'date_of_birth' => $userData['date_of_birth'] ?? null,
            'gender' => $userData['gender'] ?? null,
        ]);

        // Update student profile
        $student->update([
            'family_id' => $userData['family_id'] ?? null,
            'grade_level' => $userData['grade_level'],
            'class_name' => $userData['class_name'] ?? null,
            'status' => $userData['status'] ?? 'active',
            'medical_info' => $userData['medical_info'] ?? null,
            'academic_info' => $userData['academic_info'] ?? null,
        ]);

        return redirect()->route('students.show', $student)
            ->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        // Soft delete by setting status to inactive
        $student->update(['status' => 'inactive']);
        $student->user->update(['is_active' => false]);

        return redirect()->route('students.index')
            ->with('success', 'Student deactivated successfully.');
    }
}