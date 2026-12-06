<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentClass;
use Illuminate\Http\Request;

class StudentClassController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index(Request $request)
    {
        $query = StudentClass::with([
            'student',
            'schoolClass.classType',
            'schoolClass.classLevel',
            'academicYear',
        ]);

        if ($request->filled('academic_year_id')) {
            $query->where(
                'academic_year_id',
                $request->academic_year_id
            );
        }

        if ($request->filled('schoolclass_id')) {
            $query->where(
                'schoolclass_id',
                $request->schoolclass_id
            );
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('student', function ($q) use ($search) {
                $q->where('student_code', 'like', "%{$search}%")
                    ->orWhere('name_kh', 'like', "%{$search}%")
                    ->orWhere('name_arab', 'like', "%{$search}%");
            });
        }

        $studentClasses = $query
            ->orderByDesc('student_class_id')
            ->paginate(10)
            ->withQueryString();

        $academicYears = AcademicYear::orderByDesc(
            'academic_year_id'
        )->get();

        $schoolClasses = SchoolClass::orderBy('class_name')->get();

        return view('student_classes.index', compact(
            'studentClasses',
            'academicYears',
            'schoolClasses'
        ));
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        $students = Student::orderBy('student_code')->get();

        $schoolClasses = SchoolClass::where('status', true)
            ->orderBy('class_name')
            ->get();

        $academicYears = AcademicYear::orderByDesc(
            'academic_year_id'
        )->get();

        return view('student_classes.create', compact(
            'students',
            'schoolClasses',
            'academicYears'
        ));
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $studentClass = StudentClass::findOrFail($id);

        $students = Student::orderBy('student_code')->get();

        $schoolClasses = SchoolClass::where('status', true)
            ->orderBy('class_name')
            ->get();

        $academicYears = AcademicYear::orderByDesc(
            'academic_year_id'
        )->get();

        return view('student_classes.edit', compact(
            'studentClass',
            'students',
            'schoolClasses',
            'academicYears'
        ));
    }

    // =========================
    // API INDEX
    // =========================
    public function apiIndex()
    {
        $studentClasses = StudentClass::with([
            'student',
            'schoolClass.classType',
            'schoolClass.classLevel',
            'academicYear',
        ])
            ->orderByDesc('student_class_id')
            ->get();

        return response()->json($studentClasses);
    }

    // =========================
    // API SHOW
    // =========================
    public function apiShow($id)
    {
        $studentClass = StudentClass::with([
            'student',
            'schoolClass.classType',
            'schoolClass.classLevel',
            'academicYear',
        ])->findOrFail($id);

        return response()->json($studentClass);
    }

    // =========================
    // VALIDATION
    // =========================
    private function validationRules($id = null): array
    {
        return [
            'student_id' => [
                'required',
                'exists:student,id',
            ],

            'schoolclass_id' => [
                'required',
                'exists:schoolclass,schoolclass_id',
            ],

            'academic_year_id' => [
                'required',
                'exists:academic_years,academic_year_id',
            ],

            'status' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'student_id.required' => 'សូមជ្រើសរើសសិស្ស។',
            'student_id.exists' => 'សិស្សមិនត្រឹមត្រូវទេ។',

            'schoolclass_id.required' => 'សូមជ្រើសរើសថ្នាក់រៀន។',
            'schoolclass_id.exists' => 'ថ្នាក់រៀនមិនត្រឹមត្រូវទេ។',

            'academic_year_id.required' => 'សូមជ្រើសរើសឆ្នាំសិក្សា។',
            'academic_year_id.exists' => 'ឆ្នាំសិក្សាមិនត្រឹមត្រូវទេ។',
        ];
    }

    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        $exists = StudentClass::where(
            'student_id',
            $validated['student_id']
        )
            ->where(
                'schoolclass_id',
                $validated['schoolclass_id']
            )
            ->where(
                'academic_year_id',
                $validated['academic_year_id']
            )
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'សិស្សនេះបានចូលថ្នាក់នេះក្នុងឆ្នាំសិក្សានេះរួចហើយ។',
            ], 422);
        }

        $studentClass = StudentClass::create([
            'student_id' => $validated['student_id'],
            'schoolclass_id' => $validated['schoolclass_id'],
            'academic_year_id' => $validated['academic_year_id'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'ចាត់សិស្សចូលថ្នាក់បានជោគជ័យ។',
            'data' => $studentClass,
        ], 201);
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $studentClass = StudentClass::findOrFail($id);

        $validated = $request->validate(
            $this->validationRules($id),
            $this->validationMessages()
        );

        $exists = StudentClass::where(
            'student_id',
            $validated['student_id']
        )
            ->where(
                'schoolclass_id',
                $validated['schoolclass_id']
            )
            ->where(
                'academic_year_id',
                $validated['academic_year_id']
            )
            ->where('student_class_id', '!=', $id)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'សិស្សនេះបានចូលថ្នាក់នេះក្នុងឆ្នាំសិក្សានេះរួចហើយ។',
            ], 422);
        }

        $studentClass->update([
            'student_id' => $validated['student_id'],
            'schoolclass_id' => $validated['schoolclass_id'],
            'academic_year_id' => $validated['academic_year_id'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'កែប្រែការចាត់ថ្នាក់សិស្សបានជោគជ័យ។',
            'data' => $studentClass->fresh(),
        ]);
    }

    // =========================
    // DESTROY
    // =========================
    public function destroy($id)
    {
        $studentClass = StudentClass::findOrFail($id);

        $studentClass->delete();

        return response()->json([
            'success' => true,
            'message' => 'លុបការចាត់ថ្នាក់សិស្សបានជោគជ័យ។',
        ]);
    }
}
