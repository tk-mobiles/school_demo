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
        $academicYears = AcademicYear::withCount('studentClasses')
            ->orderByDesc('academic_year_id')
            ->get();

        return view('academicyears.index', compact('academicYears'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('academicyears.create');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $academicYear = AcademicYear::findOrFail($id);

        return view('academicyears.edit', compact('academicYear'));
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

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'បានបង្កើតឆ្នាំសិក្សាដោយជោគជ័យ។',
                'data' => $academicYear,
            ], 201);
        }

        return redirect()
            ->route('academic-years.index')
            ->with('success', 'បានបង្កើតឆ្នាំសិក្សាដោយជោគជ័យ។');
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

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'បានកែប្រែឆ្នាំសិក្សាដោយជោគជ័យ។',
                'data' => $academicYear->fresh(),
            ]);
        }

        return redirect()
            ->route('academic-years.index')
            ->with('success', 'បានកែប្រែឆ្នាំសិក្សាដោយជោគជ័យ។');
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $academicYear = AcademicYear::findOrFail($id);

        if ($academicYear->studentClasses()->exists()) {

            $message = 'មិនអាចលុបឆ្នាំសិក្សានេះបានទេ ព្រោះមាន StudentClass ភ្ជាប់រួចហើយ។ សូមដោះស្រាយការភ្ជាប់ StudentClass ជាមុនសិន។';

            if (request()->expectsJson()) {
                return response()->json([
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('academic-years.index')
                ->with('error', $message);
        }

        $academicYear->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'បានលុបឆ្នាំសិក្សាដោយជោគជ័យ។',
            ]);
        }

        return redirect()
            ->route('academic-years.index')
            ->with('success', 'បានលុបឆ្នាំសិក្សាដោយជោគជ័យ។');
    }
}