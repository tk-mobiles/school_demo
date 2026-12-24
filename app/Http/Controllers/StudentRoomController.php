<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ClassType;
use App\Models\Room;
use App\Models\SchoolClass;
use App\Models\StudentClass;
use App\Models\StudentRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentRoomController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HELPER: CLASS TYPES
    |--------------------------------------------------------------------------
    */

    private function getClassTypes()
    {
        return ClassType::where('status', 1)
            ->orderByRaw("CASE code WHEN 'KH' THEN 1 WHEN 'AR' THEN 2 ELSE 3 END")
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: RESOLVE CLASS TYPE
    |--------------------------------------------------------------------------
    */

    private function resolveClassTypeCode($requestedCode = 'KH')
    {
        $classTypes = $this->getClassTypes();

        if ($classTypes->contains('code', $requestedCode)) {
            return $requestedCode;
        }

        if ($classTypes->contains('code', 'KH')) {
            return 'KH';
        }

        return $classTypes->first()?->code ?? 'KH';
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: ACTIVE ACADEMIC YEAR
    |--------------------------------------------------------------------------
    */

    private function getDefaultAcademicYear()
    {
        return AcademicYear::where('status', 1)
            ->orderByDesc('academic_year_id')
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: DEFAULT SCHOOL CLASS
    |--------------------------------------------------------------------------
    */

    private function getDefaultSchoolClass($classTypeCode = 'KH')
    {
        $classes = SchoolClass::with(['classType', 'classLevel'])
            ->where('status', 1)
            ->whereHas('classType', function ($query) use ($classTypeCode) {
                $query->where('code', $classTypeCode);
            })
            ->get();

        $primaryClasses = $classes->filter(function ($schoolClass) {
            $level = $schoolClass->classLevel;

            if (! $level) {
                return false;
            }

            $levelName = $level->level_name_kh
                ?? $level->level_name
                ?? '';

            return str_contains(trim($levelName), 'បឋម');
        });

        $gradeOne = $primaryClasses->first(function ($schoolClass) {
            $className = preg_replace(
                '/\s+/u',
                '',
                trim($schoolClass->class_name ?? '')
            );

            return str_contains($className, 'ថ្នាក់ទី១')
                || str_contains($className, 'ថ្នាក់ទី1');
        });

        if (! $gradeOne) {
            $gradeOne = $classes->first(function ($schoolClass) {
                return (int) $schoolClass->classlevel_id === 1
                    && str_contains(
                        preg_replace(
                            '/\s+/u',
                            '',
                            $schoolClass->class_name ?? ''
                        ),
                        '១'
                    );
            });
        }

        return $gradeOne;
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: DEFAULT ROOM
    |--------------------------------------------------------------------------
    */

    private function getDefaultRoom($schoolclassId)
    {
        if (! $schoolclassId) {
            return null;
        }

        return Room::where('schoolclass_id', $schoolclassId)
            ->where('room_name', 'ក')
            ->orderBy('room_id')
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: DEFAULT FILTERS
    |--------------------------------------------------------------------------
    */

    private function getDefaultFilters($classTypeCode = 'KH')
    {
        $academicYear = $this->getDefaultAcademicYear();

        $schoolClass = $this->getDefaultSchoolClass($classTypeCode);

        $room = $this->getDefaultRoom(
            $schoolClass?->schoolclass_id
        );

        return [
            'academic_year_id' => $academicYear?->academic_year_id,
            'schoolclass_id' => $schoolClass?->schoolclass_id,
            'classlevel_id' => $schoolClass?->classlevel_id,
            'room_id' => $room?->room_id,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER: RESOLVE FILTERS
    |--------------------------------------------------------------------------
    */

    private function resolveFilters(Request $request, $classTypeCode = 'KH')
    {
        $defaults = $this->getDefaultFilters($classTypeCode);

        return [
            'academic_year_id' => $request->exists('academic_year_id')
                ? $request->input('academic_year_id')
                : $defaults['academic_year_id'],

            'schoolclass_id' => $request->exists('schoolclass_id')
                ? $request->input('schoolclass_id')
                : $defaults['schoolclass_id'],

            'room_id' => $request->exists('room_id')
                ? $request->input('room_id')
                : $defaults['room_id'],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX PAGE
    |--------------------------------------------------------------------------
    | Default KH, but supports KH and AR.
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $classTypes = $this->getClassTypes();

        // Default KH when opening the page.
        $classTypeCode = $this->resolveClassTypeCode(
            $request->input('class_type', 'KH')
        );

        $academicYears = AcademicYear::orderByDesc('academic_year_id')
            ->get();

        $schoolClasses = SchoolClass::with(['classType', 'classLevel'])
            ->where('status', 1)
            ->whereHas('classType', function ($query) use ($classTypeCode) {
                $query->where('code', $classTypeCode);
            })
            ->orderBy('schoolclass_id')
            ->get();

        $rooms = Room::whereHas('schoolClass.classType', function ($query) use ($classTypeCode) {
            $query->where('code', $classTypeCode);
        })
            ->orderBy('room_name')
            ->get();

        $filters = $this->resolveFilters($request, $classTypeCode);

        $selectedAcademicYearId = $filters['academic_year_id'];
        $selectedSchoolClassId = $filters['schoolclass_id'];
        $selectedRoomId = $filters['room_id'];

        $studentRooms = StudentRoom::with([
            'studentClass.student',
            'studentClass.schoolClass.classType',
            'studentClass.schoolClass.classLevel',
            'studentClass.academicYear',
            'room',
        ])
            ->whereHas('studentClass.schoolClass.classType', function ($query) use ($classTypeCode) {
                $query->where('code', $classTypeCode);
            })
            ->when($selectedAcademicYearId, function ($query) use ($selectedAcademicYearId) {
                $query->whereHas('studentClass', function ($q) use ($selectedAcademicYearId) {
                    $q->where('academic_year_id', $selectedAcademicYearId);
                });
            })
            ->when($selectedSchoolClassId, function ($query) use ($selectedSchoolClassId) {
                $query->whereHas('studentClass', function ($q) use ($selectedSchoolClassId) {
                    $q->where('schoolclass_id', $selectedSchoolClassId);
                });
            })
            ->when($selectedRoomId, function ($query) use ($selectedRoomId) {
                $query->where('room_id', $selectedRoomId);
            })
            ->orderByDesc('student_room_id')
            ->paginate(15);

        return view('student_rooms.index', compact(
            'classTypes',
            'classTypeCode',
            'academicYears',
            'selectedAcademicYearId',
            'selectedSchoolClassId',
            'selectedRoomId',
            'schoolClasses',
            'rooms',
            'studentRooms'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE PAGE
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $classTypes = $this->getClassTypes();

        $classTypeCode = $this->resolveClassTypeCode(
            $request->input('class_type', 'KH')
        );

        $academicYears = AcademicYear::orderByDesc('academic_year_id')
            ->get();

        $defaults = $this->getDefaultFilters($classTypeCode);

        $selectedAcademicYearId = $request->input(
            'academic_year_id',
            $defaults['academic_year_id']
        );

        $selectedSchoolClassId = $request->input(
            'schoolclass_id',
            $defaults['schoolclass_id']
        );

        $selectedRoomId = $defaults['room_id'];

        $schoolClasses = SchoolClass::with(['classType', 'classLevel'])
            ->where('status', 1)
            ->whereHas('classType', function ($query) use ($classTypeCode) {
                $query->where('code', $classTypeCode);
            })
            ->orderBy('schoolclass_id')
            ->get();

        return view('student_rooms.create', compact(
            'classTypes',
            'classTypeCode',
            'academicYears',
            'selectedAcademicYearId',
            'selectedSchoolClassId',
            'selectedRoomId',
            'schoolClasses'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT PAGE
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $studentRoom = StudentRoom::with([
            'studentClass.student',
            'studentClass.schoolClass.classType',
            'studentClass.schoolClass.classLevel',
            'studentClass.academicYear',
            'room',
        ])->findOrFail($id);

        $classTypeCode = $studentRoom->studentClass
            ->schoolClass
            ->classType
            ->code;

        $schoolclassId = $studentRoom->studentClass->schoolclass_id;

        $rooms = Room::where('schoolclass_id', $schoolclassId)
            ->orderBy('room_name')
            ->get();

        return view('student_rooms.edit', compact(
            'studentRoom',
            'classTypeCode',
            'rooms'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | API: INDEX
    |--------------------------------------------------------------------------
    | Receives class_type=KH or class_type=AR from AJAX.
    |--------------------------------------------------------------------------
    */

    public function apiIndex(Request $request)
    {
        $classTypeCode = $this->resolveClassTypeCode(
            $request->input('class_type', 'KH')
        );

        $filters = $this->resolveFilters($request, $classTypeCode);

        $query = StudentRoom::with([
            'studentClass.student',
            'studentClass.schoolClass.classType',
            'studentClass.schoolClass.classLevel',
            'studentClass.academicYear',
            'room',
        ]);

        $query->whereHas(
            'studentClass.schoolClass.classType',
            function ($q) use ($classTypeCode) {
                $q->where('code', $classTypeCode);
            }
        );

        if (! empty($filters['academic_year_id'])) {
            $query->whereHas('studentClass', function ($q) use ($filters) {
                $q->where('academic_year_id', $filters['academic_year_id']);
            });
        }

        if (! empty($filters['schoolclass_id'])) {
            $query->whereHas('studentClass', function ($q) use ($filters) {
                $q->where('schoolclass_id', $filters['schoolclass_id']);
            });
        }

        if (! empty($filters['room_id'])) {
            $query->where('room_id', $filters['room_id']);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->whereHas('studentClass.student', function ($q) use ($search) {
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('student_code', 'like', "%{$search}%")
                        ->orWhere('name_kh', 'like', "%{$search}%")
                        ->orWhere('name_arab', 'like', "%{$search}%");
                });
            });
        }

        $studentRooms = $query
            ->orderByDesc('student_room_id')
            ->paginate(15);

        return response()->json($studentRooms);
    }

    /*
    |--------------------------------------------------------------------------
    | API: CLASS TYPES
    |--------------------------------------------------------------------------
    */

    public function apiClassTypes()
    {
        return response()->json($this->getClassTypes());
    }

    /*
    |--------------------------------------------------------------------------
    | API: DEFAULT FILTERS
    |--------------------------------------------------------------------------
    */

    public function apiDefaults(Request $request)
    {
        $validated = $request->validate([
            'class_type' => ['required', 'in:KH,AR'],
        ]);

        $classTypeCode = $validated['class_type'];

        $classTypes = $this->getClassTypes();

        if (! $classTypes->contains('code', $classTypeCode)) {
            return response()->json([
                'success' => false,
                'message' => 'ប្រភេទថ្នាក់មិនត្រឹមត្រូវ ឬមិនសកម្មទេ។',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'class_type' => $classTypeCode,
            'defaults' => $this->getDefaultFilters($classTypeCode),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API: SCHOOL CLASSES
    |--------------------------------------------------------------------------
    */

    public function apiSchoolClasses(Request $request)
    {
        $request->validate([
            'class_type' => ['required', 'in:KH,AR'],
        ]);

        $classTypeCode = $request->input('class_type');

        if (! $this->getClassTypes()->contains('code', $classTypeCode)) {
            return response()->json([
                'success' => false,
                'message' => 'ប្រភេទថ្នាក់មិនត្រឹមត្រូវ ឬមិនសកម្មទេ។',
            ], 422);
        }

        $classes = SchoolClass::with(['classType', 'classLevel'])
            ->where('status', 1)
            ->whereHas('classType', function ($query) use ($classTypeCode) {
                $query->where('code', $classTypeCode);
            })
            ->orderBy('schoolclass_id')
            ->get();

        return response()->json($classes);
    }

    /*
    |--------------------------------------------------------------------------
    | API: ROOMS
    |--------------------------------------------------------------------------
    */

    public function apiRooms(Request $request)
    {
        if ($request->filled('schoolclass_id')) {
            $request->validate([
                'schoolclass_id' => [
                    'required',
                    'exists:schoolclass,schoolclass_id',
                ],
            ]);

            $rooms = Room::where('schoolclass_id', $request->schoolclass_id)
                ->orderBy('room_name')
                ->get();

            return response()->json($rooms);
        }

        $roomsQuery = Room::with('schoolClass');

        $classTypeCode = $this->resolveClassTypeCode(
            $request->input('class_type', 'KH')
        );

        $roomsQuery->whereHas(
            'schoolClass.classType',
            function ($query) use ($classTypeCode) {
                $query->where('code', $classTypeCode);
            }
        );

        return response()->json(
            $roomsQuery->orderBy('room_name')->get()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | API: STUDENTS
    |--------------------------------------------------------------------------
    */

    public function apiStudents(Request $request)
    {
        $request->validate([
            'schoolclass_id' => ['required', 'exists:schoolclass,schoolclass_id'],
            'academic_year_id' => ['required', 'exists:academic_years,academic_year_id'],
        ]);

        $students = StudentClass::with([
            'student',
            'schoolClass',
            'academicYear',
            'studentRoom',
        ])
            ->where('schoolclass_id', $request->schoolclass_id)
            ->where('academic_year_id', $request->academic_year_id)
            ->whereHas('student')
            ->orderBy('student_class_id')
            ->get();

        return response()->json($students);
    }

    /*
    |--------------------------------------------------------------------------
    | API: SHOW
    |--------------------------------------------------------------------------
    */

    public function apiShow($id)
    {
        $studentRoom = StudentRoom::with([
            'studentClass.student',
            'studentClass.schoolClass',
            'studentClass.academicYear',
            'room',
        ])->findOrFail($id);

        return response()->json($studentRoom);
    }

    /*
    |--------------------------------------------------------------------------
    | API: BULK STORE
    |--------------------------------------------------------------------------
    */

    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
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
            'room_id' => [
                'required',
                'integer',
                'exists:rooms,room_id',
            ],
            'student_class_ids' => ['required', 'array', 'min:1'],
            'student_class_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:student_classes,student_class_id',
            ],
        ]);

        $room = Room::findOrFail($validated['room_id']);

        if ((int) $room->schoolclass_id !== (int) $validated['schoolclass_id']) {
            throw ValidationException::withMessages([
                'room_id' => ['បន្ទប់នេះមិនស្ថិតក្នុងថ្នាក់រៀនដែលបានជ្រើសទេ។'],
            ]);
        }

        $studentClasses = StudentClass::whereIn(
            'student_class_id',
            $validated['student_class_ids']
        )
            ->where('schoolclass_id', $validated['schoolclass_id'])
            ->where('academic_year_id', $validated['academic_year_id'])
            ->get();

        if ($studentClasses->count() !== count($validated['student_class_ids'])) {
            throw ValidationException::withMessages([
                'student_class_ids' => [
                    'មានសិស្សខ្លះមិនស្ថិតក្នុងថ្នាក់ ឬឆ្នាំសិក្សាដែលបានជ្រើសទេ។',
                ],
            ]);
        }

        $created = 0;
        $skipped = 0;

        DB::transaction(function () use (
            $studentClasses,
            $room,
            &$created,
            &$skipped
        ) {
            foreach ($studentClasses as $studentClass) {
                $existing = StudentRoom::where(
                    'student_class_id',
                    $studentClass->student_class_id
                )->lockForUpdate()->first();

                if ($existing) {
                    $skipped++;

                    continue;
                }

                StudentRoom::create([
                    'student_class_id' => $studentClass->student_class_id,
                    'room_id' => $room->room_id,
                ]);

                $created++;
            }
        });

        return response()->json([
            'success' => true,
            'message' => "ចាត់សិស្សចូលបន្ទប់បាន {$created} នាក់។ រំលង {$skipped} នាក់ដែលបានចាត់រួច។",
            'created' => $created,
            'skipped' => $skipped,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API: UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $studentRoom = StudentRoom::with('studentClass')->findOrFail($id);

        $validated = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,room_id'],
        ]);

        $room = Room::findOrFail($validated['room_id']);

        if ((int) $room->schoolclass_id !== (int) $studentRoom->studentClass->schoolclass_id) {
            throw ValidationException::withMessages([
                'room_id' => ['បន្ទប់ដែលបានជ្រើសមិនស្ថិតក្នុងថ្នាក់របស់សិស្សទេ។'],
            ]);
        }

        $studentRoom->update([
            'room_id' => $room->room_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'កែប្រែបន្ទប់សិស្សបានជោគជ័យ។',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API: DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $studentRoom = StudentRoom::findOrFail($id);

        $studentRoom->delete();

        return response()->json([
            'success' => true,
            'message' => 'លុបការចាត់បន្ទប់សិស្សបានជោគជ័យ។',
        ]);
    }
}
