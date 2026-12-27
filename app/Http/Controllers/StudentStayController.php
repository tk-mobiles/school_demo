<?php

namespace App\Http\Controllers;

use App\Models\StudentStay;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentStayController extends Controller
{
    // =====================
    // INDEX
    // =====================
    public function index()
    {
        $studentStays = StudentStay::withCount('students')
            ->orderByDesc('student_stay_id')
            ->get();

        return view('student_stays.index', compact('studentStays'));
    }

    // =====================
    // CREATE PAGE
    // =====================
    public function create()
    {
        return view('student_stays.create');
    }

    // =====================
    // EDIT PAGE
    // =====================
    public function edit($id)
    {
        $studentStay = StudentStay::findOrFail($id);

        return view('student_stays.edit', compact('studentStay'));
    }

    // =====================
    // API INDEX
    // =====================
    public function apiIndex()
    {
        return response()->json(
            StudentStay::withCount('students')
                ->orderByDesc('student_stay_id')
                ->get()
        );
    }

    // =====================
    // SHOW
    // =====================
    public function show($id)
    {
        $studentStay = StudentStay::withCount('students')
            ->findOrFail($id);

        return response()->json($studentStay);
    }

    // =====================
    // STORE
    // =====================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:student_stays,name',
            ],
        ]);

        $studentStay = StudentStay::create($validated);

        return response()->json([
            'message' => 'Student Stay created successfully',
            'data' => $studentStay,
        ], 201);
    }

    // =====================
    // UPDATE
    // =====================
    public function update(Request $request, $id)
    {
        $studentStay = StudentStay::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('student_stays', 'name')
                    ->ignore(
                        $studentStay->student_stay_id,
                        'student_stay_id'
                    ),
            ],
        ]);

        $studentStay->update($validated);

        return response()->json([
            'message' => 'Student Stay updated successfully',
            'data' => $studentStay->fresh(),
        ]);
    }

    // =====================
    // DESTROY
    // =====================
    public function destroy($id)
    {
        $studentStay = StudentStay::findOrFail($id);

        if ($studentStay->students()->exists()) {
            return response()->json([
                'message' => 'មិនអាចលុបប្រភេទស្នាក់នៅនេះបានទេ ព្រោះមានសិស្សកំពុងប្រើប្រាស់។',
            ], 409);
        }

        $studentStay->delete();

        return response()->json([
            'message' => 'Student Stay deleted successfully',
        ]);
    }
}
