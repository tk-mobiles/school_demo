<?php

namespace App\Http\Controllers;

use App\Models\StudentType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentTypeController extends Controller
{
    // =====================
    // INDEX
    // =====================
    public function index()
    {
        $studentTypes = StudentType::orderBy('student_type_id', 'desc')->get();

        return view('student_types.index', compact('studentTypes'));
    }

    // =====================
    // API INDEX
    // =====================
    public function apiIndex(Request $request)
    {
        $query = StudentType::query()->orderBy('student_type_id', 'desc');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where('name', 'like', "%{$search}%");
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    // =====================
    // SHOW
    // =====================
    public function show($id)
    {
        $studentType = StudentType::findOrFail($id);

        return response()->json([
            'data' => $studentType,
        ]);
    }

    // =====================
    // STORE
    // =====================
    public function store(Request $request)
    {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
        ]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('student_types', 'name'),
            ],
        ]);

        $studentType = StudentType::create($validated);

        return response()->json([
            'message' => 'Student Type created successfully',
            'data' => $studentType,
        ], 201);
    }

    // =====================
    // UPDATE
    // =====================
    public function update(Request $request, $id)
    {
        $studentType = StudentType::findOrFail($id);

        $request->merge([
            'name' => trim((string) $request->input('name', '')),
        ]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('student_types', 'name')
                    ->ignore($studentType->student_type_id, 'student_type_id'),
            ],
        ]);

        $studentType->update($validated);

        return response()->json([
            'message' => 'Student Type updated successfully',
            'data' => $studentType->fresh(),
        ]);
    }

    // =====================
    // DESTROY
    // =====================
    public function destroy($id)
    {
        $studentType = StudentType::findOrFail($id);

        if ($studentType->students()->exists()) {
            return response()->json([
                'message' => 'Cannot delete this Student Type because it is being used by students.',
            ], 409);
        }

        $studentType->delete();

        return response()->json([
            'message' => 'Student Type deleted successfully',
        ]);
    }
}
