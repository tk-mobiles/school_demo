<?php

namespace App\Http\Controllers;

use App\Models\ClassLevel;
use App\Models\ClassType;
use App\Models\Room;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RoomController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | WEB: INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $classTypes = $this->getActiveClassTypes();
        $classLevels = $this->getActiveClassLevels();

        // Default Class Type: KH
        $selectedClassTypeId = $classTypes
            ->firstWhere('code', 'KH')
            ?->class_type_id
            ?? $classTypes->first()?->class_type_id;

        // Default Class Level: ID 1
        $selectedClassLevelId = $classLevels
            ->firstWhere('classlevel_id', 1)
            ?->classlevel_id
            ?? $classLevels->first()?->classlevel_id;

        return view('rooms.index', compact(
            'classTypes',
            'classLevels',
            'selectedClassTypeId',
            'selectedClassLevelId'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | WEB: CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $classTypes = $this->getActiveClassTypes();
        $classLevels = $this->getActiveClassLevels();

        // Default Class Type: KH
        $selectedClassTypeId = $classTypes
            ->firstWhere('code', 'KH')
            ?->class_type_id
            ?? $classTypes->first()?->class_type_id;

        // Default Class Level: ID 1
        $selectedClassLevelId = $classLevels
            ->firstWhere('classlevel_id', 1)
            ?->classlevel_id
            ?? $classLevels->first()?->classlevel_id;

        // Default School Class
        $schoolClasses = collect();
        $selectedSchoolClassId = null;

        if ($selectedClassTypeId && $selectedClassLevelId) {
            $schoolClasses = SchoolClass::where('status', 1)
                ->where('class_type_id', $selectedClassTypeId)
                ->where('classlevel_id', $selectedClassLevelId)
                ->orderBy('schoolclass_id')
                ->get();

            $selectedSchoolClassId = $schoolClasses->first()?->schoolclass_id;
        }

        return view('rooms.create', compact(
            'classTypes',
            'classLevels',
            'selectedClassTypeId',
            'selectedClassLevelId',
            'schoolClasses',
            'selectedSchoolClassId'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | WEB: EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $room = Room::with([
            'schoolClass.classType',
            'schoolClass.classLevel',
        ])->findOrFail($id);

        $rooms = Room::where('schoolclass_id', $room->schoolclass_id)
            ->addSelect([
                'students_count' => DB::table('student_room')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'student_room.room_id',
                        'rooms.room_id'
                    ),
            ])
            ->orderBy('room_id')
            ->get();

        $classTypes = $this->getActiveClassTypes();
        $classLevels = $this->getActiveClassLevels();

        return view('rooms.edit', compact(
            'room',
            'rooms',
            'classTypes',
            'classLevels'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVE CLASS TYPES
    |--------------------------------------------------------------------------
    */

    private function getActiveClassTypes()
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

    /*
    |--------------------------------------------------------------------------
    | ACTIVE CLASS LEVELS
    |--------------------------------------------------------------------------
    */

    private function getActiveClassLevels()
    {
        return ClassLevel::where('status', 1)
            ->orderBy('classlevel_id')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | API: INDEX
    |--------------------------------------------------------------------------
    */

    public function apiIndex(Request $request)
    {
        $query = Room::with([
            'schoolClass.classType',
            'schoolClass.classLevel',
        ])
            ->whereHas('schoolClass', function ($q) {
                $q->where('status', 1);
            })
            ->addSelect([
                'students_count' => DB::table('student_room')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'student_room.room_id',
                        'rooms.room_id'
                    ),
            ]);

        if ($request->filled('class_type_id')) {
            $query->whereHas('schoolClass', function ($q) use ($request) {
                $q->where(
                    'class_type_id',
                    $request->class_type_id
                );
            });
        }

        if ($request->filled('classlevel_id')) {
            $query->whereHas('schoolClass', function ($q) use ($request) {
                $q->where(
                    'classlevel_id',
                    $request->classlevel_id
                );
            });
        }

        $rooms = $query
            ->orderBy('schoolclass_id')
            ->orderBy('room_id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $rooms,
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
            'class_type_id' => [
                'required',
                'exists:class_types,class_type_id',
            ],
            'classlevel_id' => [
                'required',
                'exists:class_levels,classlevel_id',
            ],
        ]);

        $schoolClasses = SchoolClass::with([
            'classType',
            'classLevel',
        ])
            ->where('status', 1)
            ->where('class_type_id', $request->class_type_id)
            ->where('classlevel_id', $request->classlevel_id)
            ->orderBy('schoolclass_id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $schoolClasses,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API: SHOW
    |--------------------------------------------------------------------------
    */

    public function apiShow($id)
    {
        $room = Room::with([
            'schoolClass.classType',
            'schoolClass.classLevel',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $room,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API: STORE
    |--------------------------------------------------------------------------
    */

    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'schoolclass_id' => [
                'required',
                'exists:schoolclass,schoolclass_id',
            ],

            'room_names' => [
                'required',
                'array',
                'min:1',
            ],

            'room_names.*' => [
                'required',
                'string',
                'max:100',
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ], [
            'schoolclass_id.required' => 'សូមជ្រើសរើសថ្នាក់រៀន។',
            'room_names.required' => 'សូមបញ្ចូលឈ្មោះបន្ទប់។',
            'room_names.*.required' => 'ឈ្មោះបន្ទប់មិនអាចទទេបានទេ។',
        ]);

        DB::beginTransaction();

        try {
            foreach ($validated['room_names'] as $roomName) {
                Room::create([
                    'schoolclass_id' => $validated['schoolclass_id'],
                    'room_name' => trim($roomName),
                    'status' => $validated['status'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'បង្កើតបន្ទប់បានជោគជ័យ។',
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'មិនអាចបង្កើតបន្ទប់បានទេ។',
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | API: UPDATE GROUP
    |--------------------------------------------------------------------------
    */

    public function apiUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'room_ids' => [
                'nullable',
                'array',
            ],

            'room_ids.*' => [
                'nullable',
                'integer',
            ],

            'room_names' => [
                'required',
                'array',
                'min:1',
            ],

            'room_names.*' => [
                'required',
                'string',
                'max:100',
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ], [
            'room_names.required' => 'សូមបញ្ចូលឈ្មោះបន្ទប់។',
            'room_names.*.required' => 'ឈ្មោះបន្ទប់មិនអាចទទេបានទេ។',
        ]);

        $mainRoom = Room::findOrFail($id);

        $schoolClassId = $mainRoom->schoolclass_id;

        $existingRooms = Room::where(
            'schoolclass_id',
            $schoolClassId
        )->get();

        $existingRoomIds = $existingRooms
            ->pluck('room_id')
            ->map(fn ($roomId) => (int) $roomId)
            ->toArray();

        $submittedRoomIds = collect($validated['room_ids'] ?? [])
            ->filter(fn ($roomId) => ! empty($roomId))
            ->map(fn ($roomId) => (int) $roomId)
            ->values()
            ->toArray();

        /*
        |--------------------------------------------------------------------------
        | CHECK ROOM IDS
        |--------------------------------------------------------------------------
        */

        foreach ($submittedRoomIds as $roomId) {
            if (! in_array($roomId, $existingRoomIds, true)) {
                throw ValidationException::withMessages([
                    'room_names' => 'មានបន្ទប់មិនត្រឹមត្រូវក្នុងទិន្នន័យ។',
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | FIND REMOVED ROOMS
        |--------------------------------------------------------------------------
        */

        $removedRoomIds = array_values(
            array_diff($existingRoomIds, $submittedRoomIds)
        );

        /*
        |--------------------------------------------------------------------------
        | CHECK ASSIGNED STUDENTS BEFORE DELETE
        |--------------------------------------------------------------------------
        */

        if (! empty($removedRoomIds)) {
            $hasAssignedStudents = DB::table('student_room')
                ->whereIn('room_id', $removedRoomIds)
                ->exists();

            if ($hasAssignedStudents) {
                throw ValidationException::withMessages([
                    'room_names' => 'មិនអាចលុបបន្ទប់ដែលមានសិស្សបានទេ។ សូមផ្ទេរសិស្សចេញពីបន្ទប់នោះជាមុនសិន។',
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE / CREATE / DELETE
        |--------------------------------------------------------------------------
        */

        DB::beginTransaction();

        try {
            $roomNames = $validated['room_names'];
            $roomIds = $validated['room_ids'] ?? [];

            foreach ($roomNames as $index => $roomName) {
                $roomId = $roomIds[$index] ?? null;

                if (! empty($roomId)) {
                    Room::where('room_id', $roomId)
                        ->where('schoolclass_id', $schoolClassId)
                        ->update([
                            'room_name' => trim($roomName),
                            'status' => $validated['status'],
                        ]);
                } else {
                    Room::create([
                        'schoolclass_id' => $schoolClassId,
                        'room_name' => trim($roomName),
                        'status' => $validated['status'],
                    ]);
                }
            }

            if (! empty($removedRoomIds)) {
                Room::where('schoolclass_id', $schoolClassId)
                    ->whereIn('room_id', $removedRoomIds)
                    ->delete();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'កែប្រែព័ត៌មានបន្ទប់បានជោគជ័យ។',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'មិនអាចកែប្រែព័ត៌មានបន្ទប់បានទេ។',
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | API: DESTROY
    |--------------------------------------------------------------------------
    */

    public function apiDestroy($id)
    {
        $room = Room::findOrFail($id);

        $hasAssignedStudents = DB::table('student_room')
            ->where('room_id', $room->room_id)
            ->exists();

        if ($hasAssignedStudents) {
            return response()->json([
                'success' => false,
                'message' => 'មិនអាចលុបបន្ទប់នេះបានទេ ព្រោះមានសិស្សកំពុងស្នាក់នៅ។ សូមផ្ទេរសិស្សចេញពីបន្ទប់នេះជាមុនសិន។',
            ], 422);
        }

        $room->delete();

        return response()->json([
            'success' => true,
            'message' => 'លុបបន្ទប់បានជោគជ័យ។',
        ]);
    }
}
