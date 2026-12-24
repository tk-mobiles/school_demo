<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AcademicYearController extends Controller
{
    public function index()
    {
        $academicYears = AcademicYear::orderBy('academic_year_id', 'desc')->get();

        return view('academic_years.index', compact('academicYears'));
    }

    public function apiIndex(Request $request)
    {
        $query = AcademicYear::query()->orderBy('academic_year_id', 'desc');

        if (($search = trim((string) $request->query('search', ''))) !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('year_name', 'like', "%{$search}%");

                if (ctype_digit($search)) {
                    $q->orWhere('academic_year_id', (int) $search);
                }
            });
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function show($id)
    {
        $academicYear = AcademicYear::findOrFail($id);

        return response()->json([
            'data' => $academicYear,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateAcademicYear($request);

        $academicYear = AcademicYear::create($validated);

        return response()->json([
            'message' => 'Academic Year created successfully',
            'data' => $academicYear,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $academicYear = AcademicYear::findOrFail($id);
        $validated = $this->validateAcademicYear($request, $academicYear->academic_year_id);

        $academicYear->update($validated);

        return response()->json([
            'message' => 'Academic Year updated successfully',
            'data' => $academicYear->fresh(),
        ]);
    }

    public function destroy($id)
    {
        $academicYear = AcademicYear::findOrFail($id);
        $academicYear->delete();

        return response()->json([
            'message' => 'Academic Year deleted successfully',
        ]);
    }

    protected function validateAcademicYear(Request $request, ?int $ignoreId = null): array
    {
        $request->merge([
            'year_name' => trim((string) $request->input('year_name', '')),
            'status' => $request->boolean('status'),
        ]);

        $uniqueRule = Rule::unique('academic_years', 'year_name');
        if ($ignoreId !== null) {
            $uniqueRule = $uniqueRule->ignore($ignoreId, 'academic_year_id');
        }

        return $request->validate([
            'year_name' => ['required', 'string', 'max:100', $uniqueRule],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'boolean'],
        ]);
    }
}
