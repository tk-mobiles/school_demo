<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    // =====================
    // GENERATE TEACHER CODE
    // =====================
    private function generateTeacherCode()
    {
        $lastTeacher = Teacher::withTrashed()
            ->latest('id')
            ->first();

        $nextNumber = $lastTeacher
            ? ($lastTeacher->id + 1)
            : 1;

        return 'TCH-'.str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    // =====================
    // INDEX
    // =====================
    public function index(Request $request)
    {
        $teachers = Teacher::latest()->paginate(15);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($teachers);
        }

        return view('teachers.index', compact('teachers'));
    }

    // =====================
    // CREATE
    // =====================
    public function create(Request $request)
    {
        $teacherCode = $this->generateTeacherCode();

        return view('teachers.create', compact('teacherCode'));
    }

    // =====================
    // STORE
    // =====================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'teacher_code' => [
                'nullable',
                'string',
                'max:50',
                'unique:teachers,teacher_code',
            ],

            'name' => ['nullable', 'string', 'max:255'],
            'name_kh' => ['required', 'string', 'max:255'],
            'name_arab' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:20'],

            'dob' => ['nullable', 'date'],
            'pob_kh' => ['nullable', 'string', 'max:255'],
            'pob_arab' => ['nullable', 'string', 'max:255'],

            'education_level' => ['required', 'string', 'max:255'],
            'start_work_date' => ['required', 'date'],
            'service_years' => ['nullable', 'integer', 'min:0', 'max:60'],

            'position' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],

            'address' => ['nullable', 'string'],
            'address_kh' => ['nullable', 'string'],
            'address_arab' => ['nullable', 'string'],

            'status' => ['nullable', 'boolean'],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:10240',
            ],
        ]);

        if (empty($validated['teacher_code'])) {
            $validated['teacher_code'] = $this->generateTeacherCode();
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request
                ->file('image')
                ->store('teachers', 'public');
        }

        $validated['service_years'] = $validated['service_years'] ?? 0;
        $validated['status'] = $validated['status'] ?? true;

        $teacher = Teacher::create($validated);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Teacher created successfully.',
                'data' => $teacher,
            ], 201);
        }

        return redirect()
            ->route('teachers.index')
            ->with('success', 'Teacher created successfully.');
    }

    // =====================
    // SHOW
    // =====================
    public function show(Request $request, Teacher $teacher)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($teacher);
        }

        return view('teachers.show', compact('teacher'));
    }

    // =====================
    // EDIT
    // =====================
    public function edit(Request $request, Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    // =====================
    // UPDATE
    // =====================
    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'teacher_code' => [
                'sometimes',
                'string',
                'max:50',
                Rule::unique('teachers', 'teacher_code')
                    ->ignore($teacher->id),
            ],

            'name' => ['nullable', 'string', 'max:255'],
            'name_kh' => ['required', 'string', 'max:255'],
            'name_arab' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:20'],

            'dob' => ['nullable', 'date'],
            'pob_kh' => ['nullable', 'string', 'max:255'],
            'pob_arab' => ['nullable', 'string', 'max:255'],

            'education_level' => ['required', 'string', 'max:255'],
            'start_work_date' => ['required', 'date'],
            'service_years' => ['nullable', 'integer', 'min:0', 'max:60'],

            'position' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],

            'address' => ['nullable', 'string'],
            'address_kh' => ['nullable', 'string'],
            'address_arab' => ['nullable', 'string'],

            'status' => ['nullable', 'boolean'],
            'remove_image' => ['nullable', 'boolean'],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:10240',
            ],
        ]);

        // =====================
        // REMOVE OLD IMAGE
        // =====================
        if ($request->boolean('remove_image')) {

            if (
                $teacher->image &&
                Storage::disk('public')->exists($teacher->image)
            ) {
                Storage::disk('public')->delete($teacher->image);
            }

            $validated['image'] = null;
        }

        // =====================
        // UPLOAD NEW IMAGE
        // =====================
        elseif ($request->hasFile('image')) {

            if (
                $teacher->image &&
                Storage::disk('public')->exists($teacher->image)
            ) {
                Storage::disk('public')->delete($teacher->image);
            }

            $validated['image'] = $request
                ->file('image')
                ->store('teachers', 'public');
        }

        unset($validated['remove_image']);

        $validated['service_years'] = $validated['service_years'] ?? 0;

        $teacher->update($validated);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Teacher updated successfully.',
                'data' => $teacher->fresh(),
            ]);
        }

        return redirect()
            ->route('teachers.index')
            ->with('success', 'Teacher updated successfully.');
    }

    // DELETE TEACHER
    // =====================
    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);

        // Soft Delete Teacher
        $teacher->delete();

        // Keep image so it can be used if teacher is restored

        return response()->json([
            'success' => true,
            'message' => 'Teacher deleted successfully.',
        ]);
    }
}
