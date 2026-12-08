<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ClassType;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentClass;
use Illuminate\Http\Request;

class StudentClassController extends Controller
{
    // =========================
    // GET ACTIVE CLASS TYPES
    // =========================
    private function getClassTypes()
    {
        return ClassType::where('status', 1)
            ->orderByRaw("
                CASE
                    WHEN code = 'KH' THEN 1
                    WHEN code = 'AR' THEN 2
                    ELSE 3
                END
            ")
            ->get();
    }

    // =========================
    // INDEX
    // =========================
    public function index(Request $request)
    {
        $classTypes = $this->getClassTypes();

        // DEFAULT CLASS TYPE
        $requestedCode = $request->input('class_type', 'KH');

        $selectedType = $classTypes->firstWhere('code', $requestedCode);

        // FALLBACK TO FIRST ACTIVE TYPE
        if (! $selectedType) {
            $selectedType = $classTypes->first();
        }

        $classTypeCode = $selectedType?->code;

        // QUERY STUDENT CLASSES
        $query = StudentClass::with([
            'student',
            'schoolClass.classType',
            'schoolClass.classLevel',
            'academicYear',
        ]);

        // FILTER BY CLASS TYPE
        if ($classTypeCode) {
            $query->whereHas('schoolClass.classType', function ($q) use ($classTypeCode) {
                $q->where('code', $classTypeCode)
                    ->where('status', 1);
            });
        } else {
            $query->whereRaw('1 = 0');
        }

        // FILTER BY ACADEMIC YEAR
        if ($request->filled('academic_year_id')) {
            $query->where(
                'academic_year_id',
                $request->academic_year_id
            );
        }

        // FILTER BY SCHOOL CLASS
        if ($request->filled('schoolclass_id')) {
            $query->where(
                'schoolclass_id',
                $request->schoolclass_id
            );
        }

        // SEARCH STUDENT
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('student', function ($q) use ($search) {
                $q->where('student_code', 'like', "%{$search}%")
                    ->orWhere('name_kh', 'like', "%{$search}%")
                    ->orWhere('name_arab', 'like', "%{$search}%");
            });
        }

        // PAGINATION
        $studentClasses = $query
            ->orderByDesc('student_class_id')
            ->paginate(10)
            ->withQueryString();

        // ACADEMIC YEARS
        $academicYears = AcademicYear::orderByDesc(
            'academic_year_id'
        )->get();

        // SCHOOL CLASSES OF SELECTED TYPE
        $schoolClasses = SchoolClass::with([
            'classType',
            'classLevel',
        ])
            ->where('status', 1)
            ->whereHas('classType', function ($q) use ($classTypeCode) {
                $q->where('code', $classTypeCode)
                    ->where('status', 1);
            })
            ->orderBy('class_name')
            ->get();

        return view('student_classes.index', compact(
            'studentClasses',
            'academicYears',
            'schoolClasses',
            'classTypes',
            'classTypeCode'
        ));
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        $classTypes = $this->getClassTypes();

        // GET STUDENTS
        $students = Student::all();

        // GET ACTIVE SCHOOL CLASSES
        $schoolClasses = SchoolClass::with([
            'classType',
            'classLevel',
        ])
            ->where('status', 1)
            ->whereHas('classType', function ($q) {
                $q->where('status', 1);
            })
            ->orderBy('class_name')
            ->get();

        // GET ACADEMIC YEARS
        $academicYears = AcademicYear::orderByDesc(
            'academic_year_id'
        )->get();

        return view('student_classes.create', compact(
            'students',
            'schoolClasses',
            'academicYears',
            'classTypes'
        ));
    }

    // =========================
    // EDIT
    // =========================

    public function edit($id)
    {
        // GET STUDENT CLASS
        $studentClass = StudentClass::with([
            'student',
            'schoolClass.classType',
            'schoolClass.classLevel',
            'academicYear',
        ])->findOrFail($id);

        // GET CURRENT CLASS TYPE CODE FROM THIS STUDENT CLASS
        $classTypeCode = optional(
            optional($studentClass->schoolClass)->classType
        )->code;

        // GET CLASS TYPES
        $classTypes = ClassType::orderByRaw("
        CASE
            WHEN code = 'KH' THEN 1
            WHEN code = 'AR' THEN 2
            ELSE 3
        END
    ")->get();

        // GET STUDENTS
        $students = Student::query()->get();

        // GET SCHOOL CLASSES OF CURRENT CLASS TYPE ONLY
        $schoolClasses = SchoolClass::with([
            'classType',
            'classLevel',
        ])
            ->whereHas('classType', function ($query) use ($classTypeCode) {
                $query->where('code', $classTypeCode);
            })
            ->get();

        // GET ACADEMIC YEARS
        $academicYears = AcademicYear::orderByDesc('academic_year_id')
            ->get();

        return view('student_classes.edit', compact(
            'studentClass',
            'classTypes',
            'classTypeCode',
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
    private function validationRules(): array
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
    // CHECK STUDENT CLASS
    // =========================
    private function checkStudentClass(
        $studentId,
        $schoolClassId,
        $academicYearId,
        $excludeId = null
    ) {
        // GET SELECTED SCHOOL CLASS
        $selectedClass = SchoolClass::with('classType')
            ->where('status', 1)
            ->findOrFail($schoolClassId);

        $classType = $selectedClass->classType;

        // CHECK ACTIVE CLASS TYPE
        if (! $classType || ! $classType->status) {
            return [
                'success' => false,
                'message' => 'ប្រភេទថ្នាក់នេះមិនទាន់សកម្មទេ។',
            ];
        }

        $classTypeCode = $classType->code;

        // CHECK SAME STUDENT + SAME YEAR + SAME CLASS TYPE
        $query = StudentClass::where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->whereHas('schoolClass.classType', function ($q) use ($classTypeCode) {
                $q->where('code', $classTypeCode);
            });

        // EXCLUDE CURRENT RECORD DURING UPDATE
        if ($excludeId !== null) {
            $query->where(
                'student_class_id',
                '!=',
                $excludeId
            );
        }

        if ($query->exists()) {
            return [
                'success' => false,
                'message' => 'សិស្សនេះបានចូលរៀនប្រភេទថ្នាក់នេះរួចហើយក្នុងឆ្នាំសិក្សានេះ។',
            ];
        }

        return [
            'success' => true,
            'message' => null,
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

        // CHECK CLASS TYPE
        $check = $this->checkStudentClass(
            $validated['student_id'],
            $validated['schoolclass_id'],
            $validated['academic_year_id']
        );

        if (! $check['success']) {
            return response()->json([
                'success' => false,
                'message' => $check['message'],
            ], 422);
        }

        // CREATE STUDENT CLASS
        $studentClass = StudentClass::create([
            'student_id' => $validated['student_id'],
            'schoolclass_id' => $validated['schoolclass_id'],
            'academic_year_id' => $validated['academic_year_id'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'ចាត់សិស្សចូលថ្នាក់បានជោគជ័យ។',
            'data' => $studentClass->load([
                'student',
                'schoolClass.classType',
                'schoolClass.classLevel',
                'academicYear',
            ]),
        ], 201);
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $studentClass = StudentClass::findOrFail($id);

        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        // CHECK CLASS TYPE
        $check = $this->checkStudentClass(
            $validated['student_id'],
            $validated['schoolclass_id'],
            $validated['academic_year_id'],
            $id
        );

        if (! $check['success']) {
            return response()->json([
                'success' => false,
                'message' => $check['message'],
            ], 422);
        }

        // UPDATE STUDENT CLASS
        $studentClass->update([
            'student_id' => $validated['student_id'],
            'schoolclass_id' => $validated['schoolclass_id'],
            'academic_year_id' => $validated['academic_year_id'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'កែប្រែការចាត់ថ្នាក់សិស្សបានជោគជ័យ។',
            'data' => $studentClass->fresh([
                'student',
                'schoolClass.classType',
                'schoolClass.classLevel',
                'academicYear',
            ]),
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
