<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ClassType;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentClassController extends Controller
{
    // ==========================================
    // GET ACTIVE CLASS TYPES
    // ==========================================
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

    // ==========================================
    // GET ACTIVE ACADEMIC YEAR
    // ==========================================
    private function getActiveAcademicYear()
    {
        return AcademicYear::where('status', 1)
            ->orderByDesc('academic_year_id')
            ->first();
    }

    // ==========================================
    // GET SCHOOL CLASSES BY CLASS TYPE
    // GRADE 1 FIRST
    // ==========================================
    private function getSchoolClasses($classTypeCode)
    {
        if (! $classTypeCode) {
            return collect();
        }

        return SchoolClass::with([
            'classType',
            'classLevel',
        ])
            ->where('status', 1)
            ->whereHas('classType', function ($query) use ($classTypeCode) {
                $query->where('code', $classTypeCode)
                    ->where('status', 1);
            })
            ->get()
            ->sortBy(function ($schoolClass) {
                return $schoolClass->classLevel?->grade_start ?? PHP_INT_MAX;
            })
            ->values();
    }

    // ==========================================
    // GET SELECTED SCHOOL CLASS
    // DEFAULT = GRADE 1
    // ==========================================
    private function getSelectedSchoolClass(
        $schoolClasses,
        $requestedSchoolClassId = null
    ) {
        if ($requestedSchoolClassId) {
            $selectedClass = $schoolClasses->firstWhere(
                'schoolclass_id',
                (int) $requestedSchoolClassId
            );

            if ($selectedClass) {
                return $selectedClass->schoolclass_id;
            }
        }

        return $schoolClasses->first()?->schoolclass_id;
    }

    // ==========================================
    // INDEX
    // ==========================================
    public function index(Request $request)
    {
        $classTypes = $this->getClassTypes();

        // GET CLASS TYPE
        $requestedCode = strtoupper(
            $request->input('class_type', 'KH')
        );

        $selectedType = $classTypes->firstWhere(
            'code',
            $requestedCode
        );

        if (! $selectedType) {
            $selectedType = $classTypes->first();
        }

        $classTypeCode = $selectedType?->code;

        // ACTIVE ACADEMIC YEAR
        $activeAcademicYear = $this->getActiveAcademicYear();

        $selectedAcademicYearId = $request->input(
            'academic_year_id',
            $activeAcademicYear?->academic_year_id
        );

        // VERIFY ACADEMIC YEAR
        $academicYearExists = $selectedAcademicYearId
            ? AcademicYear::where(
                'academic_year_id',
                $selectedAcademicYearId
            )->exists()
            : false;

        if (! $academicYearExists) {
            $selectedAcademicYearId = $activeAcademicYear?->academic_year_id;
        }

        // ACADEMIC YEARS
        $academicYears = AcademicYear::orderByDesc(
            'academic_year_id'
        )->get();

        // SCHOOL CLASSES BY CLASS TYPE
        $schoolClasses = $this->getSchoolClasses($classTypeCode);

        // DEFAULT SCHOOL CLASS = GRADE 1
        $selectedSchoolClassId = $this->getSelectedSchoolClass(
            $schoolClasses,
            $request->input('schoolclass_id')
        );

        // STUDENT CLASS QUERY
        $query = StudentClass::with([
            'student',
            'schoolClass.classType',
            'schoolClass.classLevel',
            'academicYear',
        ]);

        // FILTER CLASS TYPE
        if ($classTypeCode) {
            $query->whereHas(
                'schoolClass.classType',
                function ($q) use ($classTypeCode) {
                    $q->where('code', $classTypeCode)
                        ->where('status', 1);
                }
            );
        } else {
            $query->whereRaw('1 = 0');
        }

        // FILTER ACADEMIC YEAR
        if ($selectedAcademicYearId) {
            $query->where(
                'academic_year_id',
                $selectedAcademicYearId
            );
        } else {
            $query->whereRaw('1 = 0');
        }

        // FILTER SCHOOL CLASS
        if ($selectedSchoolClassId) {
            $query->where(
                'schoolclass_id',
                $selectedSchoolClassId
            );
        } else {
            $query->whereRaw('1 = 0');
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

        // GET STUDENT CLASSES
        $studentClasses = $query
            ->orderByDesc('student_class_id')
            ->paginate(10)
            ->withQueryString();

        return view('student_classes.index', compact(
            'studentClasses',
            'academicYears',
            'schoolClasses',
            'classTypes',
            'classTypeCode',
            'selectedAcademicYearId',
            'selectedSchoolClassId'
        ));
    }

    // ==========================================
    // EDIT
    // ==========================================
    public function edit($id)
    {
        $studentClass = StudentClass::with([
            'student',
            'schoolClass.classType',
            'schoolClass.classLevel',
            'academicYear',
        ])->findOrFail($id);

        $classTypeCode = optional(
            optional($studentClass->schoolClass)->classType
        )->code;

        $classTypes = $this->getClassTypes();

        $students = Student::orderBy('name_kh', 'asc')->get();

        $schoolClasses = $this->getSchoolClasses($classTypeCode);

        $academicYears = AcademicYear::orderByDesc(
            'academic_year_id'
        )->get();

        return view('student_classes.edit', compact(
            'studentClass',
            'classTypes',
            'classTypeCode',
            'students',
            'schoolClasses',
            'academicYears'
        ));
    }

    // ==========================================
    // API INDEX
    // ==========================================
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

    // ==========================================
    // API SHOW
    // ==========================================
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

    // ==========================================
    // VALIDATION RULES FOR UPDATE
    // ==========================================
    private function validationRules(): array
    {
        return [
            'student_id' => [
                'required',
                'integer',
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

    // ==========================================
    // VALIDATION MESSAGES
    // ==========================================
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

    // ==========================================
    // CHECK STUDENT CLASS
    // ONE KH + ONE AR PER ACADEMIC YEAR
    // ==========================================
    private function checkStudentClass(
        $studentId,
        $schoolClassId,
        $academicYearId,
        $excludeId = null
    ) {
        $selectedClass = SchoolClass::with('classType')
            ->where('status', 1)
            ->findOrFail($schoolClassId);

        $classType = $selectedClass->classType;

        if (! $classType || ! $classType->status) {
            return [
                'success' => false,
                'message' => 'ប្រភេទថ្នាក់នេះមិនទាន់សកម្មទេ។',
            ];
        }

        $classTypeCode = strtoupper($classType->code);

        $query = StudentClass::where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->whereHas('schoolClass.classType', function ($q) use ($classTypeCode) {
                $q->where('code', $classTypeCode);
            });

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
                'message' => "សិស្សនេះបានចាត់ចូលប្រភេទថ្នាក់ {$classTypeCode} រួចហើយក្នុងឆ្នាំសិក្សានេះ។",
            ];
        }

        return [
            'success' => true,
            'message' => null,
        ];
    }

    // ==========================================
    // UPDATE
    // ==========================================
    public function update(Request $request, $id)
    {
        $studentClass = StudentClass::findOrFail($id);

        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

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

    // ==========================================
    // DESTROY
    // ==========================================
    public function destroy($id)
    {
        $studentClass = StudentClass::findOrFail($id);

        $studentClass->delete();

        return response()->json([
            'success' => true,
            'message' => 'លុបការចាត់ថ្នាក់សិស្សបានជោគជ័យ។',
        ]);
    }

    // ==========================================
    // BULK CREATE
    // SHOW STUDENTS BY SELECTED SCHOOL CLASS
    // ==========================================

    public function bulkCreate(Request $request)
    {
        // ==========================================
        // CLASS TYPES
        // ==========================================
        $classTypes = $this->getClassTypes();

        $requestedCode = strtoupper(
            $request->input('class_type', 'KH')
        );

        $selectedType = $classTypes->firstWhere(
            'code',
            $requestedCode
        );

        if (! $selectedType) {
            $selectedType = $classTypes->firstWhere('code', 'KH')
                ?? $classTypes->first();
        }

        $classTypeCode = $selectedType?->code;

        // ==========================================
        // SCHOOL CLASSES
        // ==========================================
        $schoolClasses = $this->getSchoolClasses($classTypeCode);

        // ==========================================
        // ACTIVE ACADEMIC YEAR
        // ==========================================
        $activeAcademicYear = $this->getActiveAcademicYear();

        $selectedAcademicYearId = $request->input(
            'academic_year_id',
            $activeAcademicYear?->academic_year_id
        );

        // VERIFY ACADEMIC YEAR
        $academicYearExists = $selectedAcademicYearId
            ? AcademicYear::where(
                'academic_year_id',
                $selectedAcademicYearId
            )->exists()
            : false;

        if (! $academicYearExists) {
            $selectedAcademicYearId = $activeAcademicYear?->academic_year_id;
        }

        // ==========================================
        // SELECTED SCHOOL CLASS
        // DEFAULT = FIRST CLASS (GRADE 1)
        // ==========================================
        $selectedSchoolClassId = $this->getSelectedSchoolClass(
            $schoolClasses,
            $request->input('schoolclass_id')
        );

        // ==========================================
        // ACADEMIC YEARS
        // ==========================================
        $academicYears = AcademicYear::orderByDesc(
            'academic_year_id'
        )->get();

        // ==========================================
        // ASSIGNED STUDENTS
        // ==========================================
        $assignedInClassType = collect();

        $assignedStudentIds = collect();

        if ($classTypeCode && $selectedAcademicYearId) {

            // --------------------------------------
            // ALL STUDENTS ASSIGNED IN THIS
            // CLASS TYPE + ACADEMIC YEAR
            // --------------------------------------
            $assignedInClassType = StudentClass::query()
                ->join(
                    'schoolclass',
                    'student_classes.schoolclass_id',
                    '=',
                    'schoolclass.schoolclass_id'
                )
                ->join(
                    'class_types',
                    'schoolclass.class_type_id',
                    '=',
                    'class_types.class_type_id'
                )
                ->where(
                    'student_classes.academic_year_id',
                    $selectedAcademicYearId
                )
                ->where(
                    'class_types.code',
                    $classTypeCode
                )
                ->pluck('student_classes.student_id')
                ->unique()
                ->values();

            // --------------------------------------
            // STUDENTS ASSIGNED IN CURRENT
            // SELECTED SCHOOL CLASS
            // --------------------------------------
            if ($selectedSchoolClassId) {

                $assignedStudentIds = StudentClass::where(
                    'academic_year_id',
                    $selectedAcademicYearId
                )
                    ->where(
                        'schoolclass_id',
                        $selectedSchoolClassId
                    )
                    ->pluck('student_id')
                    ->unique()
                    ->values();
            }
        }

        // ==========================================
        // STUDENTS
        // SHOW:
        // 1. STUDENTS NOT YET ASSIGNED
        // 2. STUDENTS ALREADY IN CURRENT CLASS
        //
        // HIDE:
        // STUDENTS ASSIGNED TO ANOTHER CLASS
        // OF THE SAME CLASS TYPE + YEAR
        // ==========================================
        $hiddenStudentIds = $assignedInClassType
            ->diff($assignedStudentIds)
            ->values()
            ->all();

        $students = Student::whereNotIn(
            'id',
            $hiddenStudentIds,
            'and'
        )
            ->orderBy('name_kh', 'asc')
            ->get();

        // ==========================================
        // RETURN VIEW
        // ==========================================
        return view('student_classes.bulk', compact(
            'schoolClasses',
            'academicYears',
            'students',
            'classTypes',
            'classTypeCode',
            'selectedAcademicYearId',
            'selectedSchoolClassId',
            'assignedStudentIds'
        ));
    }

    // ==========================================
    // BULK STORE
    // ONE KH + ONE AR PER ACADEMIC YEAR
    // ==========================================
    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'class_type' => [
                'required',
                'in:KH,AR',
            ],

            'academic_year_id' => [
                'required',
                'integer',
                'exists:academic_years,academic_year_id',
            ],

            'schoolclass_id' => [
                'required',
                'integer',
                'exists:schoolclass,schoolclass_id',
            ],

            'student_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'student_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:student,id',
            ],
        ], [
            'class_type.required' => 'សូមជ្រើសរើសប្រភេទថ្នាក់។',
            'class_type.in' => 'ប្រភេទថ្នាក់មិនត្រឹមត្រូវទេ។',

            'academic_year_id.required' => 'សូមជ្រើសរើសឆ្នាំសិក្សា។',
            'academic_year_id.exists' => 'ឆ្នាំសិក្សាមិនត្រឹមត្រូវទេ។',

            'schoolclass_id.required' => 'សូមជ្រើសរើសថ្នាក់រៀន។',
            'schoolclass_id.exists' => 'ថ្នាក់រៀនមិនត្រឹមត្រូវទេ។',

            'student_ids.required' => 'សូមជ្រើសរើសសិស្សយ៉ាងតិចម្នាក់។',
            'student_ids.array' => 'ទម្រង់បញ្ជីសិស្សមិនត្រឹមត្រូវទេ។',
            'student_ids.min' => 'សូមជ្រើសរើសសិស្សយ៉ាងតិចម្នាក់។',

            'student_ids.*.required' => 'លេខសម្គាល់សិស្សមិនអាចទទេបានទេ។',
            'student_ids.*.integer' => 'លេខសម្គាល់សិស្សមិនត្រឹមត្រូវទេ។',
            'student_ids.*.distinct' => 'មានសិស្សស្ទួនក្នុងបញ្ជីជ្រើសរើស។',
            'student_ids.*.exists' => 'មានសិស្សមួយចំនួនមិនមានក្នុងប្រព័ន្ធទេ។',
        ]);

        // VERIFY ACTIVE CLASS TYPE
        $classType = ClassType::where(
            'code',
            $validated['class_type']
        )
            ->where('status', 1)
            ->first();

        if (! $classType) {
            throw ValidationException::withMessages([
                'class_type' => 'ប្រភេទថ្នាក់នេះមិនទាន់សកម្មទេ។',
            ]);
        }

        // VERIFY SCHOOL CLASS
        $schoolClass = SchoolClass::with('classType')
            ->where('status', 1)
            ->find($validated['schoolclass_id']);

        if (
            ! $schoolClass ||
            ! $schoolClass->classType ||
            ! $schoolClass->classType->status ||
            strtoupper($schoolClass->classType->code) !== $validated['class_type']
        ) {
            throw ValidationException::withMessages([
                'schoolclass_id' => 'ថ្នាក់រៀនមិនត្រឹមត្រូវសម្រាប់ប្រភេទថ្នាក់ដែលបានជ្រើសរើសទេ។',
            ]);
        }

        // BULK ASSIGNMENT TRANSACTION
        $result = DB::transaction(function () use ($validated) {

            $created = 0;
            $skipped = 0;

            foreach ($validated['student_ids'] as $studentId) {

                Student::query()
                    ->lockForUpdate()
                    ->findOrFail($studentId);

                // CHECK STUDENT + CLASS TYPE + YEAR
                $exists = StudentClass::where(
                    'student_id',
                    $studentId
                )
                    ->where(
                        'academic_year_id',
                        $validated['academic_year_id']
                    )
                    ->whereHas(
                        'schoolClass.classType',
                        function ($query) use ($validated) {
                            $query->where(
                                'code',
                                $validated['class_type']
                            );
                        }
                    )
                    ->exists();

                if ($exists) {
                    $skipped++;

                    continue;
                }

                StudentClass::create([
                    'student_id' => $studentId,
                    'schoolclass_id' => $validated['schoolclass_id'],
                    'academic_year_id' => $validated['academic_year_id'],
                ]);

                $created++;
            }

            return [
                'created' => $created,
                'skipped' => $skipped,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => "ចាត់ថ្នាក់សិស្សបានជោគជ័យ! បានចាត់ {$result['created']} នាក់ និងរំលង {$result['skipped']} នាក់ ព្រោះបានចាត់ប្រភេទថ្នាក់នេះរួចហើយក្នុងឆ្នាំសិក្សានេះ។",
            'created' => $result['created'],
            'skipped' => $result['skipped'],
        ]);
    }
}
