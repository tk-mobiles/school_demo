<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $teachers = Teacher::latest()->paginate(15);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($teachers);
        }

        return view('teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lastTeacher = Teacher::latest('id')->first();
        $nextNumber = $lastTeacher ? ($lastTeacher->id + 1) : 1;
        $teacherCode = 'TCH-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return view('teachers.create', compact('teacherCode'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'teacher_code' => ['nullable', 'string', 'max:50', 'unique:teachers,teacher_code'],
            'name' => ['nullable', 'string', 'max:255'],
            'name_kh' => ['required', 'string', 'max:255'],
            'name_arab' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:20'],
            'dob' => ['nullable', 'date'],
            'pob_kh' => ['nullable', 'string', 'max:255'],
            'pob_arab' => ['nullable', 'string', 'max:255'],
            'education_level' => ['nullable', 'string', 'max:255'],
            'start_work_date' => ['nullable', 'date'],
            'service_years' => ['nullable', 'integer', 'min:0', 'max:60'],
            'position' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'address_kh' => ['nullable', 'string'],
            'address_arab' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if (empty($validated['teacher_code'])) {
            $lastTeacher = Teacher::latest('id')->first();
            $nextNumber = $lastTeacher ? ($lastTeacher->id + 1) : 1;
            $validated['teacher_code'] = 'TCH-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('teachers', 'public');
        }

        $validated['service_years'] = $validated['service_years'] ?? 0;
        $validated['status'] = $validated['status'] ?? true;

        $teacher = Teacher::create($validated);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Teacher created successfully.',
                'data' => $teacher,
            ], 201);
        }

        return redirect()
            ->route('teachers.index')
            ->with('success', 'Teacher created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Teacher $teacher)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($teacher);
        }

        return view('teachers.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'teacher_code' => [
                'sometimes',
                'string',
                'max:50',
                Rule::unique('teachers', 'teacher_code')->ignore($teacher->id),
            ],
            'name' => ['nullable', 'string', 'max:255'],
            'name_kh' => ['sometimes', 'required', 'string', 'max:255'],
            'name_arab' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:20'],
            'dob' => ['nullable', 'date'],
            'pob_kh' => ['nullable', 'string', 'max:255'],
            'pob_arab' => ['nullable', 'string', 'max:255'],
            'education_level' => ['nullable', 'string', 'max:255'],
            'start_work_date' => ['nullable', 'date'],
            'service_years' => ['nullable', 'integer', 'min:0', 'max:60'],
            'position' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'address_kh' => ['nullable', 'string'],
            'address_arab' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($teacher->image && Storage::disk('public')->exists($teacher->image)) {
                Storage::disk('public')->delete($teacher->image);
            }

            $validated['image'] = $request->file('image')->store('teachers', 'public');
        }

        $teacher->update($validated);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Teacher updated successfully.',
                'data' => $teacher->fresh(),
            ]);
        }

        return redirect()
            ->route('teachers.index')
            ->with('success', 'Teacher updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Teacher $teacher)
    {
        if ($teacher->image && Storage::disk('public')->exists($teacher->image)) {
            Storage::disk('public')->delete($teacher->image);
        }

        $teacher->delete();

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Teacher deleted successfully.',
            ]);
        }

        return redirect()
            ->route('teachers.index')
            ->with('success', 'Teacher deleted successfully.');
    }
}