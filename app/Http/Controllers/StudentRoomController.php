<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ClassType;
use App\Models\SchoolClass;
use App\Models\StudentClass;
use App\Models\StudentRoom;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentRoomController extends Controller
{
    // =========================
    // HELPER: CLASS TYPES
    // =========================
    private function getClassTypes()
    {
        return ClassType::where('status', 1)
            ->orderByRaw("CASE code WHEN 'KH' THEN 1 WHEN 'AR' THEN 2 ELSE 3 END")
            ->get();
    }

    // =========================
    // INDEX PAGE
    // =========================
    public function index(Request $request)
    {
        $classTypes = $this->getClassTypes();

        $classTypeCode = $request->input('class_type', 'KH');

        if (!$classTypes->contains('code', $classTypeCode)) {
            $classTypeCode = $classTypes->first()?->code;
        }

        $academicYears = AcademicYear::orderByDesc('academic_year_id')
            ->get();

        $activeAcademicYear = AcademicYear::where('status', 1)
            ->orderByDesc('academic_year_id')
            ->first();

        $selectedAcademicYearId = $request->input(
            'academic_year_id',
            $activeAcademicYear?->academic_year_id
        );

        $schoolClasses = SchoolClass::with(['classType', 'classLevel'])
            ->whereHas('classType', function ($query) use ($classTypeCode) {
                $query->where('code', $classTypeCode);
            })
            ->orderBy('schoolclass_id')
            ->get();

        $rooms = Room::with('schoolClass')
            ->whereHas('schoolClass.classType', function ($query) use ($classTypeCode) {
                $query->where('code', $classTypeCode);
            })
            ->orderBy('room_name')
            ->get();

        $studentRooms = StudentRoom::with([
            'studentClass.student',
            'studentClass.schoolClass.classType',
            'studentClass.schoolClass.classLevel',
            'studentClass.academicYear',
            'room.schoolClass',
        ])
            ->when($classTypeCode, function ($query) use ($classTypeCode) {
                $query->whereHas(
                    'studentClass.schoolClass.classType',
                    fn ($q) => $q->where('code', $classTypeCode)
                );
            })
            ->when($request->filled('academic_year_id'), function ($query) use ($request) {
                $query->whereHas(
                    'studentClass',
                    fn ($q) => $q->where('academic_year_id', $request->academic_year_id)
                );
            }, function ($query) use ($selectedAcademicYearId) {
                if ($selectedAcademicYearId) {
                    $query->whereHas(
                        'studentClass',
                        fn ($q) => $q->where('academic_year_id', $selectedAcademicYearId)
                    );
                }
            })
            ->when($request->filled('schoolclass_id'), function ($query) use ($request) {
                $query->whereHas(
                    'studentClass',
                    fn ($q) => $q->where('schoolclass_id', $request->schoolclass_id)
                );
            })
            ->when($request->filled('room_id'), function ($query) use ($request) {
                $query->where('room_id', $request->room_id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->whereHas('studentClass.student', function ($q) use ($search) {
                    $q->where('student_code', 'like', "%{$search}%")
                        ->orWhere('name_kh', 'like', "%{$search}%")
                        ->orWhere('name_arab', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('student_room_id')
            ->paginate(15)
            ->withQueryString();

        return view('student_rooms.index', compact(
            'classTypes',
            'classTypeCode',
            'academicYears',
            'selectedAcademicYearId',
            'schoolClasses',
            'rooms',
            'studentRooms'
        ));
    }

    // =========================
    // CREATE PAGE
    // =========================
    public function create(Request $request)
    {
        $classTypes = $this->getClassTypes();

        $classTypeCode = $request->input('class_type', 'KH');

        if (!$classTypes->contains('code', $classTypeCode)) {
            $classTypeCode = $classTypes->first()?->code;
        }

        $academicYears = AcademicYear::orderByDesc('academic_year_id')
            ->get();

        $activeAcademicYear = AcademicYear::where('status', 1)
            ->orderByDesc('academic_year_id')
            ->first();

        $selectedAcademicYearId = $request->input(
            'academic_year_id',
            $activeAcademicYear?->academic_year_id
        );

        $schoolClasses = SchoolClass::with(['classType', 'classLevel'])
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
            'schoolClasses'
        ));
    }

    // =========================
    // EDIT PAGE
    // =========================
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

    // =========================
    // API: INDEX
    // =========================
    public function apiIndex(Request $request)
    {
        $query = StudentRoom::with([
            'studentClass.student',
            'studentClass.schoolClass.classType',
            'studentClass.schoolClass.classLevel',
            'studentClass.academicYear',
            'room',
        ]);

        if ($request->filled('schoolclass_id')) {
            $query->whereHas('studentClass', function ($q) use ($request) {
                $q->where('schoolclass_id', $request->schoolclass_id);
            });
        }

        if ($request->filled('academic_year_id')) {
            $query->whereHas('studentClass', function ($q) use ($request) {
                $q->where('academic_year_id', $request->academic_year_id);
            });
        }

        return response()->json($query->latest('student_room_id')->get());
    }

    // =========================
    // API: CLASS TYPES
    // =========================
    public function apiClassTypes()
    {
        return response()->json($this->getClassTypes());
    }

    // =========================
    // API: SCHOOL CLASSES
    // =========================
    public function apiSchoolClasses(Request $request)
    {
        $request->validate([
            'class_type' => ['required', 'exists:class_types,code'],
        ]);

        $classes = SchoolClass::with(['classType', 'classLevel'])
            ->whereHas('classType', function ($query) use ($request) {
                $query->where('code', $request->class_type);
            })
            ->orderBy('schoolclass_id')
            ->get();

        return response()->json($classes);
    }

    // =========================
    // API: ROOMS BY SCHOOL CLASS
    // =========================
    public function apiRooms(Request $request)
    {
        $request->validate([
            'schoolclass_id' => ['required', 'exists:schoolclass,schoolclass_id'],
        ]);

        $rooms = Room::where('schoolclass_id', $request->schoolclass_id)
            ->orderBy('room_name')
            ->get();

        return response()->json($rooms);
    }

    // =========================
    // API: STUDENTS BY CLASS/YEAR
    // =========================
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

    // =========================
    // API: SHOW
    // =========================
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

    // =========================
    // API: BULK STORE
    // =========================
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
                'student_class_ids' => ['មានសិស្សខ្លះមិនស្ថិតក្នុងថ្នាក់ ឬឆ្នាំសិក្សាដែលបានជ្រើសទេ។'],
            ]);
        }

        $created = 0;
        $skipped = 0;

        DB::transaction(function () use ($studentClasses, $room, &$created, &$skipped) {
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

    // =========================
    // API: UPDATE
    // =========================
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

    // =========================
    // API: DELETE
    // =========================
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