<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AcademicYearController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $academicYears = AcademicYear::orderByDesc('academic_year_id')->get();

        return view('academicyears.index', compact('academicYears'));
    }

    /*
    |--------------------------------------------------------------------------
    | API INDEX
    |--------------------------------------------------------------------------
    */

    public function apiIndex()
    {
        return response()->json(
            AcademicYear::withCount('studentClasses')
                ->orderByDesc('academic_year_id')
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
        $academicYear = AcademicYear::findOrFail($id);

        return response()->json($academicYear);
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'year_name' => [
                'required',
                'string',
                'max:20',
                'unique:academic_years,year_name',
            ],
            'start_date' => [
                'required',
                'date',
            ],
            'end_date' => [
                'required',
                'date',
                'after:start_date',
            ],
        ]);

        $academicYear = AcademicYear::create($validated);

        return response()->json([
            'message' => 'បានបង្កើតឆ្នាំសិក្សាដោយជោគជ័យ។',
            'data' => $academicYear,
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $academicYear = AcademicYear::findOrFail($id);

        $validated = $request->validate([
            'year_name' => [
                'required',
                'string',
                'max:20',
                Rule::unique('academic_years', 'year_name')
                    ->ignore(
                        $academicYear->academic_year_id,
                        'academic_year_id'
                    ),
            ],
            'start_date' => [
                'required',
                'date',
            ],
            'end_date' => [
                'required',
                'date',
                'after:start_date',
            ],
        ]);

        $academicYear->update($validated);

        return response()->json([
            'message' => 'បានកែប្រែឆ្នាំសិក្សាដោយជោគជ័យ។',
            'data' => $academicYear->fresh(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $academicYear = AcademicYear::findOrFail($id);

        // Prevent deletion when StudentClass is connected.
        if ($academicYear->studentClasses()->exists()) {
            return response()->json([
                'message' => 'មិនអាចលុបឆ្នាំសិក្សានេះបានទេ ព្រោះមាន StudentClass ភ្ជាប់រួចហើយ។ សូមដោះស្រាយការភ្ជាប់ StudentClass ជាមុនសិន។',
            ], 422);
        }

        $academicYear->delete();

        return response()->json([
            'message' => 'បានលុបឆ្នាំសិក្សាដោយជោគជ័យ។',
        ]);
    }
}