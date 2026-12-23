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
        $studentStays = StudentStay::orderBy('student_stay_id', 'desc')->get();

       return view('student_stays.index', compact('studentStays'));

    }

    // =====================
    // API INDEX
    // =====================
    public function apiIndex(Request $request)
    {
        $query = StudentStay::query()->orderBy('student_stay_id', 'desc');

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
        $studentStay = StudentStay::findOrFail($id);

        return response()->json([
            'data' => $studentStay,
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
                Rule::unique('student_stays', 'name'),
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

        $request->merge([
            'name' => trim((string) $request->input('name', '')),
        ]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('student_stays', 'name')
                    ->ignore($studentStay->student_stay_id, 'student_stay_id'),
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
                'message' => 'Cannot delete this Student Stay because it is being used by students.',
            ], 409);
        }

        $studentStay->delete();

        return response()->json([
            'message' => 'Student Stay deleted successfully',
        ]);
    }
}
