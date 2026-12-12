<?php

namespace App\Http\Controllers;

use App\Models\ClassLevel;
use App\Models\ClassType;
use App\Models\Room;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | WEB VIEWS
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $classTypes = ClassType::where('status', 1)
            ->orderByRaw("
                CASE
                    WHEN code = 'KH' THEN 1
                    WHEN code = 'AR' THEN 2
                    ELSE 3
                END
            ")
            ->get();

        // Default Class Type = KH
        $selectedClassTypeId = ClassType::where('code', 'KH')
            ->where('status', 1)
            ->value('class_type_id');

        // Get all active class levels
        $classLevels = ClassLevel::where('status', 1)
            ->orderBy('classlevel_id')
            ->get();

        // Default Class Level = បឋម
        $selectedClassLevelId = $classLevels
            ->first(function ($level) {
                return trim($level->level_name_kh ?? '') === 'បឋម'
                    || trim($level->level_name ?? '') === 'បឋម';
            })?->classlevel_id;

        // Get classes for default class type and class level
        $schoolClasses = collect();

        if ($selectedClassTypeId && $selectedClassLevelId) {
            $schoolClasses = SchoolClass::where('class_type_id', $selectedClassTypeId)
                ->where('classlevel_id', $selectedClassLevelId)
                ->where('status', 1)
                ->orderBy('schoolclass_id')
                ->get();

            // Default = ថ្នាក់ទី១
            $selectedSchoolClass = $schoolClasses->first(function ($schoolClass) {
                $name = preg_replace('/\s+/', '', trim($schoolClass->class_name ?? ''));

                return in_array($name, [
                    'ថ្នាក់ទី១',
                    'ថ្នាក់ទី1',
                    'ថ្នាក់ទី ១',
                    'ថ្នាក់ទី 1',
                    'Grade1',
                    'grade1',
                    '1',
                ]);
            });

            // If grade 1 is not found, select the first class
            $selectedSchoolClassId = $selectedSchoolClass?->schoolclass_id
                ?? $schoolClasses->first()?->schoolclass_id;
        } else {
            $selectedSchoolClassId = null;
        }

        return view('rooms.index', compact(
            'classTypes',
            'classLevels',
            'schoolClasses',
            'selectedClassTypeId',
            'selectedClassLevelId',
            'selectedSchoolClassId'
        ));
    }

    public function create()
    {
        $classTypes = ClassType::where('status', 1)
            ->orderByRaw("
                CASE
                    WHEN code = 'KH' THEN 1
                    WHEN code = 'AR' THEN 2
                    ELSE 3
                END
            ")
            ->get();

        $classLevels = ClassLevel::where('status', 1)
            ->orderBy('classlevel_id')
            ->get();

        return view('rooms.create', compact(
            'classTypes',
            'classLevels'
        ));
    }

    public function edit($id)
    {
        $room = Room::with([
            'schoolClass.classType',
            'schoolClass.classLevel',
        ])->findOrFail($id);

        $classTypes = ClassType::where('status', 1)
            ->orderByRaw("
                CASE
                    WHEN code = 'KH' THEN 1
                    WHEN code = 'AR' THEN 2
                    ELSE 3
                END
            ")
            ->get();

        $classLevels = ClassLevel::where('status', 1)
            ->orderBy('classlevel_id')
            ->get();

        return view('rooms.edit', compact(
            'room',
            'classTypes',
            'classLevels'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | API: GET ALL ROOMS
    |--------------------------------------------------------------------------
    */

    public function apiIndex(Request $request)
    {
        $rooms = Room::with([
            'schoolClass.classType',
            'schoolClass.classLevel',
        ])
            ->when($request->filled('class_type_id'), function ($query) use ($request) {
                $query->whereHas('schoolClass', function ($subQuery) use ($request) {
                    $subQuery->where(
                        'class_type_id',
                        $request->class_type_id
                    );
                });
            })
            ->when($request->filled('classlevel_id'), function ($query) use ($request) {
                $query->whereHas('schoolClass', function ($subQuery) use ($request) {
                    $subQuery->where(
                        'classlevel_id',
                        $request->classlevel_id
                    );
                });
            })
            ->when($request->filled('schoolclass_id'), function ($query) use ($request) {
                $query->where(
                    'schoolclass_id',
                    $request->schoolclass_id
                );
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('room_name', 'like', "%{$search}%")
                        ->orWhereHas('schoolClass', function ($subQuery) use ($search) {
                            $subQuery->where(
                                'class_name',
                                'like',
                                "%{$search}%"
                            );
                        });
                });
            })
            ->orderByDesc('room_id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $rooms,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API: GET SCHOOL CLASSES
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
                'nullable',
                'exists:class_levels,classlevel_id',
            ],
        ]);

        $schoolClasses = SchoolClass::with([
            'classType',
            'classLevel',
        ])
            ->where('class_type_id', $request->class_type_id)
            ->where('status', 1)
            ->when($request->filled('classlevel_id'), function ($query) use ($request) {
                $query->where(
                    'classlevel_id',
                    $request->classlevel_id
                );
            })
            ->orderBy('schoolclass_id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $schoolClasses,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API: GET ONE ROOM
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
    | API: CREATE ROOM
    |--------------------------------------------------------------------------
    */

    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'schoolclass_id' => [
                'required',
                'exists:schoolclass,schoolclass_id',
            ],
            'room_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('rooms', 'room_name')
                    ->where(function ($query) use ($request) {
                        return $query->where(
                            'schoolclass_id',
                            $request->schoolclass_id
                        );
                    }),
            ],
            'status' => [
                'nullable',
                'boolean',
            ],
        ], [
            'schoolclass_id.required' => 'សូមជ្រើសរើសថ្នាក់រៀន។',
            'room_name.required' => 'សូមបញ្ចូលឈ្មោះបន្ទប់។',
            'room_name.unique' => 'ឈ្មោះបន្ទប់នេះមានរួចហើយក្នុងថ្នាក់រៀននេះ។',
        ]);

        $room = Room::create([
            'schoolclass_id' => $validated['schoolclass_id'],
            'room_name' => $validated['room_name'],
            'status' => $validated['status'] ?? 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'បង្កើតបន្ទប់បានជោគជ័យ។',
            'data' => $room,
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | API: UPDATE ROOM
    |--------------------------------------------------------------------------
    */

    public function apiUpdate(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $validated = $request->validate([
            'schoolclass_id' => [
                'required',
                'exists:schoolclass,schoolclass_id',
            ],
            'room_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('rooms', 'room_name')
                    ->where(function ($query) use ($request) {
                        return $query->where(
                            'schoolclass_id',
                            $request->schoolclass_id
                        );
                    })
                    ->ignore($room->room_id, 'room_id'),
            ],
            'status' => [
                'nullable',
                'boolean',
            ],
        ], [
            'schoolclass_id.required' => 'សូមជ្រើសរើសថ្នាក់រៀន។',
            'room_name.required' => 'សូមបញ្ចូលឈ្មោះបន្ទប់។',
            'room_name.unique' => 'ឈ្មោះបន្ទប់នេះមានរួចហើយក្នុងថ្នាក់រៀននេះ។',
        ]);

        $room->update([
            'schoolclass_id' => $validated['schoolclass_id'],
            'room_name' => $validated['room_name'],
            'status' => $validated['status'] ?? 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'កែប្រែបន្ទប់បានជោគជ័យ។',
            'data' => $room,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API: DELETE ROOM
    |--------------------------------------------------------------------------
    */

    public function apiDestroy($id)
    {
        $room = Room::findOrFail($id);

        $room->delete();

        return response()->json([
            'success' => true,
            'message' => 'លុបបន្ទប់បានជោគជ័យ។',
        ]);
    }
}
