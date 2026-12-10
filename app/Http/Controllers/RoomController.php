<?php

namespace App\Http\Controllers;

use App\Models\ClassLevel;
use App\Models\ClassType;
use App\Models\Room;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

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
            ->orderBy('name')
            ->get();

        $classLevels = ClassLevel::where('status', 1)
            ->orderBy('classlevel_id')
            ->get();

        return view('rooms.index', compact(
            'classTypes',
            'classLevels'
        ));
    }

    public function create()
    {
        $classTypes = ClassType::where('status', 1)
            ->orderBy('name')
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
        $room = Room::with('schoolClass')->findOrFail($id);

        $classTypes = ClassType::where('status', 1)
            ->orderBy('name')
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
    | API: ROOM LIST
    |--------------------------------------------------------------------------
    */

    public function apiIndex(Request $request)
    {
        $rooms = Room::with([
            'schoolClass.classType',
            'schoolClass.classLevel',
        ])
            ->when($request->search, function ($query, $search) {
                $query->where('room_name', 'like', "%{$search}%")
                    ->orWhereHas('schoolClass', function ($q) use ($search) {
                        $q->where('class_name', 'like', "%{$search}%");
                    });
            })
            ->when($request->class_type_id, function ($query, $id) {
                $query->whereHas('schoolClass', function ($q) use ($id) {
                    $q->where('class_type_id', $id);
                });
            })
            ->when($request->classlevel_id, function ($query, $id) {
                $query->whereHas('schoolClass', function ($q) use ($id) {
                    $q->where('classlevel_id', $id);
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
    | API: SCHOOL CLASS OPTIONS
    |--------------------------------------------------------------------------
    */

    public function apiSchoolClasses(Request $request)
    {
        $request->validate([
            'class_type_id' => ['required', 'integer'],
            'classlevel_id' => ['required', 'integer'],
        ]);

        $schoolClasses = SchoolClass::with([
            'classType',
            'classLevel',
        ])
            ->where('class_type_id', $request->class_type_id)
            ->where('classlevel_id', $request->classlevel_id)
            ->where('status', 1)
            ->orderBy('schoolclass_id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $schoolClasses,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API: SHOW ROOM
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
    | API: STORE ROOM
    |--------------------------------------------------------------------------
    */

    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'schoolclass_id' => [
                'required',
                'integer',
                'exists:schoolclass,schoolclass_id',
            ],

            'room_name' => [
                'required',
                'string',
                'max:100',
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ], [
            'schoolclass_id.required' => 'សូមជ្រើសរើសថ្នាក់។',
            'schoolclass_id.exists' => 'ថ្នាក់ដែលបានជ្រើសរើសមិនត្រឹមត្រូវទេ។',
            'room_name.required' => 'សូមបញ្ចូលឈ្មោះបន្ទប់។',
            'room_name.max' => 'ឈ្មោះបន្ទប់មិនអាចលើស 100 តួអក្សរទេ។',
        ]);

        $exists = Room::where('schoolclass_id', $validated['schoolclass_id'])
            ->where('room_name', $validated['room_name'])
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'ឈ្មោះបន្ទប់នេះមានរួចហើយក្នុងថ្នាក់នេះ។',
                'errors' => [
                    'room_name' => [
                        'ឈ្មោះបន្ទប់នេះមានរួចហើយក្នុងថ្នាក់នេះ។',
                    ],
                ],
            ], 422);
        }

        $room = Room::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'បន្ថែមបន្ទប់បានជោគជ័យ។',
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
                'integer',
                'exists:schoolclass,schoolclass_id',
            ],

            'room_name' => [
                'required',
                'string',
                'max:100',
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ], [
            'schoolclass_id.required' => 'សូមជ្រើសរើសថ្នាក់។',
            'room_name.required' => 'សូមបញ្ចូលឈ្មោះបន្ទប់។',
        ]);

        $exists = Room::where('schoolclass_id', $validated['schoolclass_id'])
            ->where('room_name', $validated['room_name'])
            ->where('room_id', '!=', $room->room_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'ឈ្មោះបន្ទប់នេះមានរួចហើយក្នុងថ្នាក់នេះ។',
                'errors' => [
                    'room_name' => [
                        'ឈ្មោះបន្ទប់នេះមានរួចហើយក្នុងថ្នាក់នេះ។',
                    ],
                ],
            ], 422);
        }

        $room->update($validated);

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
