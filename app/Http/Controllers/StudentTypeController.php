<?php

namespace App\Http\Controllers;

use App\Models\StudentType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentTypeController extends Controller
{
    public function index()
    {
        return view('student_types.index');
    }

    public function apiIndex()
    {
        $studentTypes = StudentType::orderBy('student_type_id', 'desc')->get();

        return response()->json($studentTypes);
    }

    public function show($id)
    {
        $studentType = StudentType::where('student_type_id', $id)->firstOrFail();

        return response()->json($studentType);
    }

    public function store(Request $request)
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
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

    public function update(Request $request, $id)
    {
        $studentType = StudentType::where('student_type_id', $id)->firstOrFail();

        $request->merge([
            'name' => trim((string) $request->input('name')),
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
            'data' => $studentType,
        ]);
    }

    public function destroy($id)
    {
        $studentType = StudentType::where('student_type_id', $id)->firstOrFail();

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