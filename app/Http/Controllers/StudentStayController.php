<?php

namespace App\Http\Controllers;

use App\Models\StudentStay;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentStayController extends Controller
{
    public function index()
    {
        return view('student_stays.index');
    }

    public function apiIndex()
    {
        $studentStays = StudentStay::orderBy('student_stay_id', 'desc')->get();

        return response()->json($studentStays);
    }

    public function show($id)
    {
        $studentStay = StudentStay::where('student_stay_id', $id)->firstOrFail();

        return response()->json($studentStay);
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
                Rule::unique('student_stays', 'name'),
            ],
        ]);

        $studentStay = StudentStay::create($validated);

        return response()->json([
            'message' => 'Student Stay created successfully',
            'data' => $studentStay,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $studentStay = StudentStay::where('student_stay_id', $id)->firstOrFail();

        $request->merge([
            'name' => trim((string) $request->input('name')),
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
            'data' => $studentStay,
        ]);
    }

    public function destroy($id)
    {
        $studentStay = StudentStay::where('student_stay_id', $id)->firstOrFail();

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