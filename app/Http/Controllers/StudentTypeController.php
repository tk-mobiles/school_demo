<?php

namespace App\Http\Controllers;

use App\Models\StudentType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentTypeController extends Controller
{
    public function index()
    {
        $studentTypes = StudentType::orderBy('student_type_id', 'desc')->get();

        return view('student_types.index', compact('studentTypes'));
    }

    public function apiIndex(Request $request)
    {
        $query = StudentType::query()->orderBy('student_type_id', 'desc');

        if (($search = trim((string) $request->query('search', ''))) !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");

                if (ctype_digit($search)) {
                    $q->orWhere('student_type_id', (int) $search);
                }
            });
        }

        return response()->json(['data' => $query->get()]);
    }

    public function show($id)
    {
        return response()->json(['data' => StudentType::findOrFail($id)]);
    }

    public function store(Request $request)
    {
        $studentType = StudentType::create($this->validateData($request));

        return response()->json([
            'message' => 'Student Type created successfully',
            'data' => $studentType,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $studentType = StudentType::findOrFail($id);
        $studentType->update($this->validateData($request, $studentType));

        return response()->json([
            'message' => 'Student Type updated successfully',
            'data' => $studentType->fresh(),
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $studentType = StudentType::findOrFail($id);

        if ($studentType->students()->exists()) {
            $message = 'Cannot delete this Student Type because it is being used by students.';

            return response()->json(['message' => $message], 409);
        }

        $studentType->delete();

        return response()->json([
            'message' => 'Student Type deleted successfully',
        ]);
    }

    private function validateData(Request $request, ?StudentType $studentType = null): array
    {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
        ]);

        $unique = Rule::unique('student_types', 'name');
        if ($studentType) {
            $unique->ignore($studentType->student_type_id, 'student_type_id');
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:100', $unique],
        ]);
    }
}
