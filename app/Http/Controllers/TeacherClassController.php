<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ClassType;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\TeacherClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TeacherClassController extends Controller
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
    // DEFAULT = FIRST CLASS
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

        $activeAcademicYear = $this->getActiveAcademicYear();

        $selectedAcademicYearId = $request->input(
            'academic_year_id',
            $activeAcademicYear?->academic_year_id
        );

        $academicYearExists = $selectedAcademicYearId
            ? AcademicYear::where(
                'academic_year_id',
                $selectedAcademicYearId
            )->exists()
            : false;

        if (! $academicYearExists) {
            $selectedAcademicYearId = $activeAcademicYear?->academic_year_id;
        }

        $academicYears = AcademicYear::orderByDesc(
            'academic_year_id'
        )->get();

        $schoolClasses = $this->getSchoolClasses($classTypeCode);

        $selectedSchoolClassId = $this->getSelectedSchoolClass(
            $schoolClasses,
            $request->input('schoolclass_id')
        );

        // TEACHER CLASS QUERY
        $query = TeacherClass::with([
            'teacher',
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
        // IMPORTANT: USE schoolclass_id
        if ($selectedSchoolClassId) {
            $query->where(
                'schoolclass_id',
                $selectedSchoolClassId
            );
        } else {
            $query->whereRaw('1 = 0');
        }

        // SEARCH TEACHER
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('teacher', function ($q) use ($search) {
                $q->where('teacher_code', 'like', "%{$search}%")
                    ->orWhere('name_kh', 'like', "%{$search}%")
                    ->orWhere('name_arab', 'like', "%{$search}%");
            });
        }

        $teacherClasses = $query
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('teacher_classes.index', compact(
            'teacherClasses',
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
        $teacherClass = TeacherClass::with([
            'teacher',
            'schoolClass.classType',
            'schoolClass.classLevel',
            'academicYear',
        ])->findOrFail($id);

        $classTypeCode = optional(
            optional($teacherClass->schoolClass)->classType
        )->code;

        $classTypes = $this->getClassTypes();

        $teachers = Teacher::orderBy('name_kh', 'asc')->get();

        $schoolClasses = $this->getSchoolClasses($classTypeCode);

        $academicYears = AcademicYear::orderByDesc(
            'academic_year_id'
        )->get();

        return view('teacher_classes.edit', compact(
            'teacherClass',
            'classTypes',
            'classTypeCode',
            'teachers',
            'schoolClasses',
            'academicYears'
        ));
    }

    // ==========================================
    // API INDEX
    // ==========================================
    public function apiIndex()
    {
        $teacherClasses = TeacherClass::with([
            'teacher',
            'schoolClass.classType',
            'schoolClass.classLevel',
            'academicYear',
        ])
            ->orderByDesc('id')
            ->get();

        return response()->json($teacherClasses);
    }

    // ==========================================
    // API SHOW
    // ==========================================
    public function apiShow($id)
    {
        $teacherClass = TeacherClass::with([
            'teacher',
            'schoolClass.classType',
            'schoolClass.classLevel',
            'academicYear',
        ])->findOrFail($id);

        return response()->json($teacherClass);
    }

    // ==========================================
    // VALIDATION RULES
    // ==========================================
    private function validationRules(): array
    {
        return [
            'teacher_id' => [
                'required',
                'integer',
                'exists:teachers,id',
            ],

            'schoolclass_id' => [
                'required',
                'integer',
                'exists:schoolclass,schoolclass_id',
            ],

            'academic_year_id' => [
                'required',
                'integer',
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
            'teacher_id.required' => 'សូមជ្រើសរើសគ្រូបង្រៀន។',
            'teacher_id.exists' => 'គ្រូបង្រៀនមិនត្រឹមត្រូវទេ។',

            'schoolclass_id.required' => 'សូមជ្រើសរើសថ្នាក់រៀន។',
            'schoolclass_id.exists' => 'ថ្នាក់រៀនមិនត្រឹមត្រូវទេ។',

            'academic_year_id.required' => 'សូមជ្រើសរើសឆ្នាំសិក្សា។',
            'academic_year_id.exists' => 'ឆ្នាំសិក្សាមិនត្រឹមត្រូវទេ។',
        ];
    }

    // ==========================================
    // CHECK TEACHER CLASS
    // SAME TEACHER + SAME CLASS + SAME YEAR
    // ==========================================
    private function checkTeacherClass(
        $teacherId,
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

        $query = TeacherClass::where('teacher_id', $teacherId)
            ->where('schoolclass_id', $schoolClassId)
            ->where('academic_year_id', $academicYearId);

        if ($excludeId !== null) {
            $query->where('id', '!=', $excludeId);
        }

        if ($query->exists()) {
            return [
                'success' => false,
                'message' => 'គ្រូបង្រៀននេះត្រូវបានចាត់ចូលថ្នាក់នេះរួចហើយក្នុងឆ្នាំសិក្សានេះ។',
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
        $teacherClass = TeacherClass::findOrFail($id);

        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        $check = $this->checkTeacherClass(
            $validated['teacher_id'],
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

        $teacherClass->update([
            'teacher_id' => $validated['teacher_id'],
            'schoolclass_id' => $validated['schoolclass_id'],
            'academic_year_id' => $validated['academic_year_id'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'កែប្រែការចាត់គ្រូបង្រៀនបានជោគជ័យ។',
            'data' => $teacherClass->fresh([
                'teacher',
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
        $teacherClass = TeacherClass::findOrFail($id);

        $teacherClass->delete();

        return response()->json([
            'success' => true,
            'message' => 'លុបការចាត់គ្រូបង្រៀនបានជោគជ័យ។',
        ]);
    }

    // ==========================================
    // BULK CREATE
    // SHOW TEACHERS
    // ==========================================
    public function bulkCreate(Request $request)
    {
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

        $schoolClasses = $this->getSchoolClasses($classTypeCode);

        $activeAcademicYear = $this->getActiveAcademicYear();

        $selectedAcademicYearId = $request->input(
            'academic_year_id',
            $activeAcademicYear?->academic_year_id
        );

        $academicYearExists = $selectedAcademicYearId
            ? AcademicYear::where(
                'academic_year_id',
                $selectedAcademicYearId
            )->exists()
            : false;

        if (! $academicYearExists) {
            $selectedAcademicYearId = $activeAcademicYear?->academic_year_id;
        }

        $selectedSchoolClassId = $this->getSelectedSchoolClass(
            $schoolClasses,
            $request->input('schoolclass_id')
        );

        $academicYears = AcademicYear::orderByDesc(
            'academic_year_id'
        )->get();

        // TEACHERS ALREADY ASSIGNED TO CURRENT CLASS
        $assignedTeacherIds = collect();

        if ($selectedSchoolClassId && $selectedAcademicYearId) {
            $assignedTeacherIds = TeacherClass::where(
                'academic_year_id',
                $selectedAcademicYearId
            )
                ->where(
                    'schoolclass_id',
                    $selectedSchoolClassId
                )
                ->pluck('teacher_id')
                ->unique()
                ->values();
        }

        // SHOW ALL TEACHERS
        $teachers = Teacher::orderBy('name_kh', 'asc')->get();

        return view('teacher_classes.bulk', compact(
            'schoolClasses',
            'academicYears',
            'teachers',
            'classTypes',
            'classTypeCode',
            'selectedAcademicYearId',
            'selectedSchoolClassId',
            'assignedTeacherIds'
        ));
    }

    // ==========================================
    // BULK STORE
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

            'teacher_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'teacher_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:teachers,id',
            ],
        ], [
            'class_type.required' => 'សូមជ្រើសរើសប្រភេទថ្នាក់។',
            'class_type.in' => 'ប្រភេទថ្នាក់មិនត្រឹមត្រូវទេ។',

            'academic_year_id.required' => 'សូមជ្រើសរើសឆ្នាំសិក្សា។',
            'academic_year_id.exists' => 'ឆ្នាំសិក្សាមិនត្រឹមត្រូវទេ។',

            'schoolclass_id.required' => 'សូមជ្រើសរើសថ្នាក់រៀន។',
            'schoolclass_id.exists' => 'ថ្នាក់រៀនមិនត្រឹមត្រូវទេ។',

            'teacher_ids.required' => 'សូមជ្រើសរើសគ្រូបង្រៀនយ៉ាងតិចម្នាក់។',
            'teacher_ids.array' => 'ទម្រង់បញ្ជីគ្រូបង្រៀនមិនត្រឹមត្រូវទេ។',
            'teacher_ids.min' => 'សូមជ្រើសរើសគ្រូបង្រៀនយ៉ាងតិចម្នាក់។',

            'teacher_ids.*.required' => 'លេខសម្គាល់គ្រូមិនអាចទទេបានទេ។',
            'teacher_ids.*.integer' => 'លេខសម្គាល់គ្រូមិនត្រឹមត្រូវទេ។',
            'teacher_ids.*.distinct' => 'មានគ្រូស្ទួនក្នុងបញ្ជីជ្រើសរើស។',
            'teacher_ids.*.exists' => 'មានគ្រូមួយចំនួនមិនមានក្នុងប្រព័ន្ធទេ។',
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

            foreach ($validated['teacher_ids'] as $teacherId) {

                Teacher::query()
                    ->lockForUpdate()
                    ->findOrFail($teacherId);

                // CHECK TEACHER + SCHOOL CLASS + YEAR
                $exists = TeacherClass::where(
                    'teacher_id',
                    $teacherId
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
                    $skipped++;
                    continue;
                }

                TeacherClass::create([
                    'teacher_id' => $teacherId,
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
            'message' => "ចាត់គ្រូបង្រៀនបានជោគជ័យ! បានចាត់ {$result['created']} នាក់ និងរំលង {$result['skipped']} នាក់ ព្រោះបានចាត់ចូលថ្នាក់នេះរួចហើយក្នុងឆ្នាំសិក្សានេះ។",
            'created' => $result['created'],
            'skipped' => $result['skipped'],
        ]);
    }
}
