<?php

namespace App\Http\Controllers;

use App\Models\StudentStay;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentStayController extends Controller
{
    public function index()
    {
        $studentStays = StudentStay::orderBy('student_stay_id', 'desc')->get();

        return view('student_stays.index', compact('studentStays'));
    }

    public function apiIndex(Request $request)
    {
        $query = StudentStay::query()->orderBy('student_stay_id', 'desc');

        if (($search = trim((string) $request->query('search', ''))) !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");

                if (ctype_digit($search)) {
                    $q->orWhere('student_stay_id', (int) $search);
                }
            });
        }

        return response()->json(['data' => $query->get()]);
    }

    public function show($id)
    {
        return response()->json(['data' => StudentStay::findOrFail($id)]);
    }

    public function store(Request $request)
    {
        $studentStay = StudentStay::create($this->validateData($request));

        return $this->respond($request, 'Student Stay created successfully', $studentStay, 201);
    }

    public function update(Request $request, $id)
    {
        $studentStay = StudentStay::findOrFail($id);

        $studentStay->update($this->validateData($request, $studentStay));

        return $this->respond($request, 'Student Stay updated successfully', $studentStay->fresh());
    }

    public function destroy(Request $request, $id)
    {
        $studentStay = StudentStay::findOrFail($id);

        if ($studentStay->students()->exists()) {
            $message = 'Cannot delete this Student Stay because it is being used by students.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 409)
                : redirect()->route('student_stays.index')->with('error', $message);
        }

        $studentStay->delete();

        return $this->respond($request, 'Student Stay deleted successfully');
    }

    private function validateData(Request $request, ?StudentStay $studentStay = null): array
    {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
        ]);

        $unique = Rule::unique('student_stays', 'name');

        if ($studentStay) {
            $unique->ignore($studentStay->student_stay_id, 'student_stay_id');
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:100', $unique],
        ]);
    }

    private function respond(Request $request, string $message, ?StudentStay $data = null, int $status = 200)
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'data' => $data], $status);
        }

        return redirect()->route('student_stays.index')->with('success', $message);
    }
}
