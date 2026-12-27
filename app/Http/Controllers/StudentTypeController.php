<?php

namespace App\Http\Controllers;

use App\Models\StudentType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentTypeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX PAGE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $studentTypes = StudentType::withCount('students')
            ->orderByDesc('student_type_id')
            ->get();

        return view('student_types.index', compact('studentTypes'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE PAGE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('student_types.create');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT PAGE
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $studentType = StudentType::findOrFail($id);

        return view('student_types.edit', compact('studentType'));
    }

    /*
    |--------------------------------------------------------------------------
    | API INDEX
    |--------------------------------------------------------------------------
    */

    public function apiIndex()
    {
        return response()->json(
            StudentType::withCount('students')
                ->orderByDesc('student_type_id')
                ->get()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $studentType = StudentType::withCount('students')
            ->findOrFail($id);

        return response()->json($studentType);
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:student_types,name',
            ],
        ]);

        $studentType = StudentType::create($validated);

        return response()->json([
            'message' => 'Student Type created successfully',
            'data' => $studentType,
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $studentType = StudentType::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('student_types', 'name')
                    ->ignore(
                        $studentType->student_type_id,
                        'student_type_id'
                    ),
            ],
        ]);

        $studentType->update($validated);

        return response()->json([
            'message' => 'Student Type updated successfully',
            'data' => $studentType->fresh(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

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