<?php

namespace App\Http\Controllers;

use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ClassSubjectController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | GET VALID CLASS TYPE
    |--------------------------------------------------------------------------
    */

    private function getClassType(Request $request): string
    {
        $classType = strtoupper(
            $request->query('class_type', 'KH')
        );

        if (!in_array($classType, ['KH', 'AR'])) {
            $classType = 'KH';
        }

        return $classType;
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $schoolClasses = SchoolClass::with('classType')
            ->orderBy('class_name')
            ->get();

        $subjects = Subject::with('classType')
            ->orderBy('subject_name')
            ->get();

        return view(
            'class_subjects.index',
            compact('schoolClasses', 'subjects')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $classType = $this->getClassType($request);

        /*
        |--------------------------------------------------------------------------
        | SCHOOL CLASSES BY CLASS TYPE
        |--------------------------------------------------------------------------
        */

        $schoolClasses = SchoolClass::with('classType')
            ->where('status', 1)
            ->whereHas('classType', function ($query) use ($classType) {
                $query->where('code', $classType);
            })
            ->orderBy('class_name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | SUBJECTS BY CLASS TYPE
        |--------------------------------------------------------------------------
        */

        $subjects = Subject::with('classType')
            ->where('status', 1)
            ->whereHas('classType', function ($query) use ($classType) {
                $query->where('code', $classType);
            })
            ->orderBy('subject_name')
            ->get();

        return view(
            'class_subjects.create',
            compact(
                'schoolClasses',
                'subjects',
                'classType'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        /*
        |--------------------------------------------------------------------------
        | FIND SELECTED ASSIGNMENT
        |--------------------------------------------------------------------------
        */

        $classSubject = ClassSubject::with([
            'schoolClass.classType',
            'subject.classType',
        ])->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | GET CLASS TYPE FROM SCHOOL CLASS
        |--------------------------------------------------------------------------
        */

        $classType = strtoupper(
            $classSubject->schoolClass->classType->code ?? 'KH'
        );

        if (!in_array($classType, ['KH', 'AR'])) {
            abort(404, 'Invalid class type.');
        }

        /*
        |--------------------------------------------------------------------------
        | GET ALL ASSIGNMENTS FOR SAME CLASS
        |--------------------------------------------------------------------------
        */

        $classSubjects = ClassSubject::with([
            'schoolClass',
            'subject.classType',
        ])
            ->where(
                'schoolclass_id',
                $classSubject->schoolclass_id
            )
            ->whereHas('subject.classType', function ($query) use ($classType) {
                $query->where('code', $classType);
            })
            ->orderBy('class_subject_id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | GET ALREADY ASSIGNED SUBJECT IDS
        |--------------------------------------------------------------------------
        */

        $assignedSubjectIds = $classSubjects->pluck('subject_id');

        /*
        |--------------------------------------------------------------------------
        | ACTIVE SUBJECTS + ALREADY ASSIGNED SUBJECTS
        |--------------------------------------------------------------------------
        */

        $subjects = Subject::with('classType')
            ->whereHas('classType', function ($query) use ($classType) {
                $query->where('code', $classType);
            })
            ->where(function ($query) use ($assignedSubjectIds) {

                $query->where('status', 1);

                if ($assignedSubjectIds->isNotEmpty()) {
                    $query->orWhereIn(
                        'subject_id',
                        $assignedSubjectIds
                    );
                }
            })
            ->orderBy('subject_name')
            ->get();

        return view(
            'class_subjects.edit',
            compact(
                'classSubject',
                'classSubjects',
                'subjects',
                'classType'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | API INDEX - GROUP BY CLASS
    |--------------------------------------------------------------------------
    */

    public function apiIndex(Request $request)
    {
        $query = ClassSubject::with([
            'schoolClass.classType',
            'subject.classType',
        ]);

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->whereHas('schoolClass', function ($subQuery) use ($search) {

                    $subQuery->where(
                        'class_name',
                        'like',
                        "%{$search}%"
                    );

                });

                $q->orWhereHas('subject', function ($subQuery) use ($search) {

                    $subQuery->where(
                        'subject_name',
                        'like',
                        "%{$search}%"
                    );

                });

            });
        }

        /*
        |--------------------------------------------------------------------------
        | CLASS FILTER
        |--------------------------------------------------------------------------
        */

        if ($request->filled('schoolclass_id')) {

            $query->where(
                'schoolclass_id',
                $request->schoolclass_id
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SUBJECT FILTER
        |--------------------------------------------------------------------------
        */

        if ($request->filled('subject_id')) {

            $query->where(
                'subject_id',
                $request->subject_id
            );
        }

        /*
        |--------------------------------------------------------------------------
        | STATUS FILTER
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {

            $query->where(
                'status',
                $request->status
            );
        }

        /*
        |--------------------------------------------------------------------------
        | CLASS TYPE FILTER - KH / AR
        |--------------------------------------------------------------------------
        */

        if ($request->filled('class_type')) {

            $classType = strtoupper($request->class_type);

            if (!in_array($classType, ['KH', 'AR'])) {

                return response()->json([
                    'success' => false,
                    'message' => 'Invalid class type.',
                    'data' => [],
                ], 422);
            }

            // Filter by subject class type.
            $query->whereHas('subject.classType', function ($q) use ($classType) {
                $q->where('code', $classType);
            });

            // Also ensure the assigned school class belongs to this type.
            $query->whereHas('schoolClass.classType', function ($q) use ($classType) {
                $q->where('code', $classType);
            });
        }

        /*
        |--------------------------------------------------------------------------
        | GET DATA
        |--------------------------------------------------------------------------
        */

        $classSubjects = $query
            ->orderBy('schoolclass_id')
            ->orderBy('class_subject_id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | GROUP BY SCHOOL CLASS
        |--------------------------------------------------------------------------
        */

        $grouped = $classSubjects
            ->groupBy('schoolclass_id')
            ->map(function ($items) {

                $first = $items->first();

                return [
                    'schoolclass_id' => $first->schoolclass_id,

                    'class_name' => $first->schoolClass->class_name ?? '',

                    'class_subject_id' => $first->class_subject_id,

                    'subjects' => $items->map(function ($item) {

                        return [
                            'class_subject_id' => $item->class_subject_id,

                            'subject_id' => $item->subject_id,

                            'subject_name' => $item->subject->subject_name ?? '',

                            'status' => $item->status,
                        ];

                    })->values(),
                ];

            })->values();

        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'success' => true,
            'data' => $grouped,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API SHOW
    |--------------------------------------------------------------------------
    */

    public function apiShow($id)
    {
        $classSubject = ClassSubject::with([
            'schoolClass.classType',
            'subject.classType',
        ])->find($id);

        if (!$classSubject) {

            return response()->json([
                'success' => false,
                'message' => 'Class Subject not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $classSubject,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API STORE - MULTIPLE SUBJECTS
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

            'subject_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'subject_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:subjects,subject_id',
            ],

            'statuses' => [
                'required',
                'array',
                'min:1',
            ],

            'statuses.*' => [
                'required',
                'boolean',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | CHECK ARRAY LENGTH
        |--------------------------------------------------------------------------
        */

        if (
            count($validated['subject_ids']) !==
            count($validated['statuses'])
        ) {

            throw ValidationException::withMessages([
                'statuses' => [
                    'The number of statuses must match the number of subjects.',
                ],
            ]);
        }

        try {

            $classSubjects = DB::transaction(function () use ($validated) {

                $schoolclassId = $validated['schoolclass_id'];

                /*
                |--------------------------------------------------------------------------
                | GET SCHOOL CLASS TYPE
                |--------------------------------------------------------------------------
                */

                $schoolClass = SchoolClass::with('classType')
                    ->where('schoolclass_id', $schoolclassId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $classType = strtoupper(
                    $schoolClass->classType->code ?? ''
                );

                if (!in_array($classType, ['KH', 'AR'])) {

                    throw ValidationException::withMessages([
                        'schoolclass_id' => [
                            'Invalid school class type.',
                        ],
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | CHECK SUBJECT CLASS TYPE
                |--------------------------------------------------------------------------
                */

                $validSubjectCount = Subject::whereIn(
                    'subject_id',
                    $validated['subject_ids']
                )
                    ->whereHas('classType', function ($query) use ($classType) {
                        $query->where('code', $classType);
                    })
                    ->count();

                if ($validSubjectCount !== count($validated['subject_ids'])) {

                    throw ValidationException::withMessages([
                        'subject_ids' => [
                            'Selected subjects must belong to the same class type as the school class.',
                        ],
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | CHECK DUPLICATE ASSIGNMENTS
                |--------------------------------------------------------------------------
                */

                $exists = ClassSubject::where(
                    'schoolclass_id',
                    $schoolclassId
                )
                    ->whereIn(
                        'subject_id',
                        $validated['subject_ids']
                    )
                    ->exists();

                if ($exists) {

                    throw ValidationException::withMessages([
                        'subject_ids' => [
                            'One or more subjects are already assigned to this class.',
                        ],
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | CREATE ASSIGNMENTS
                |--------------------------------------------------------------------------
                */

                $created = [];

                foreach ($validated['subject_ids'] as $index => $subjectId) {

                    $created[] = ClassSubject::create([

                        'schoolclass_id' => $schoolclassId,

                        'subject_id' => $subjectId,

                        'status' => $validated['statuses'][$index],

                    ]);
                }

                return $created;
            });

            return response()->json([
                'success' => true,
                'message' => 'Subjects assigned to class successfully.',
                'data' => $classSubjects,
            ], 201);

        } catch (QueryException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Unable to assign subjects. Please check duplicate assignments.',
            ], 409);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | API UPDATE - MULTIPLE SUBJECTS
    |--------------------------------------------------------------------------
    */

    public function apiUpdate(Request $request, $id)
    {
        $classSubject = ClassSubject::with('schoolClass.classType')
            ->find($id);

        if (!$classSubject) {

            return response()->json([
                'success' => false,
                'message' => 'Class Subject not found.',
            ], 404);
        }

        $validated = $request->validate([

            'subject_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'subject_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:subjects,subject_id',
            ],

            'statuses' => [
                'required',
                'array',
                'min:1',
            ],

            'statuses.*' => [
                'required',
                'boolean',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | CHECK ARRAY LENGTH
        |--------------------------------------------------------------------------
        */

        if (
            count($validated['subject_ids']) !==
            count($validated['statuses'])
        ) {

            throw ValidationException::withMessages([
                'statuses' => [
                    'The number of statuses must match the number of subjects.',
                ],
            ]);
        }

        try {

            $updatedSubjects = DB::transaction(function () use (
                $validated,
                $classSubject
            ) {

                $schoolclassId = $classSubject->schoolclass_id;

                /*
                |--------------------------------------------------------------------------
                | GET SCHOOL CLASS TYPE
                |--------------------------------------------------------------------------
                */

                $schoolClass = SchoolClass::with('classType')
                    ->where('schoolclass_id', $schoolclassId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $classType = strtoupper(
                    $schoolClass->classType->code ?? ''
                );

                if (!in_array($classType, ['KH', 'AR'])) {

                    throw ValidationException::withMessages([
                        'subject_ids' => [
                            'Invalid school class type.',
                        ],
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | CHECK SUBJECT CLASS TYPE
                |--------------------------------------------------------------------------
                */

                $validSubjectCount = Subject::whereIn(
                    'subject_id',
                    $validated['subject_ids']
                )
                    ->whereHas('classType', function ($query) use ($classType) {
                        $query->where('code', $classType);
                    })
                    ->count();

                if ($validSubjectCount !== count($validated['subject_ids'])) {

                    throw ValidationException::withMessages([
                        'subject_ids' => [
                            'Selected subjects must belong to the same class type as the school class.',
                        ],
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | LOCK EXISTING ASSIGNMENTS
                |--------------------------------------------------------------------------
                */

                $existing = ClassSubject::where(
                    'schoolclass_id',
                    $schoolclassId
                )
                    ->lockForUpdate()
                    ->get();

                $submittedIds = $validated['subject_ids'];

                /*
                |--------------------------------------------------------------------------
                | REMOVE UNSELECTED SUBJECTS
                |--------------------------------------------------------------------------
                */

                ClassSubject::where(
                    'schoolclass_id',
                    $schoolclassId
                )
                    ->whereNotIn(
                        'subject_id',
                        $submittedIds
                    )
                    ->delete();

                /*
                |--------------------------------------------------------------------------
                | UPDATE OR CREATE SUBJECTS
                |--------------------------------------------------------------------------
                */

                foreach ($submittedIds as $index => $subjectId) {

                    $assignment = $existing->firstWhere(
                        'subject_id',
                        $subjectId
                    );

                    if ($assignment) {

                        $assignment->update([
                            'status' => $validated['statuses'][$index],
                        ]);

                    } else {

                        ClassSubject::create([

                            'schoolclass_id' => $schoolclassId,

                            'subject_id' => $subjectId,

                            'status' => $validated['statuses'][$index],

                        ]);
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | RETURN UPDATED DATA
                |--------------------------------------------------------------------------
                */

                return ClassSubject::with([
                    'schoolClass.classType',
                    'subject.classType',
                ])
                    ->where(
                        'schoolclass_id',
                        $schoolclassId
                    )
                    ->orderBy('class_subject_id')
                    ->get();
            });

            return response()->json([
                'success' => true,
                'message' => 'Class Subjects updated successfully.',
                'data' => $updatedSubjects,
            ]);

        } catch (QueryException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Unable to update subjects. Please check duplicate assignments.',
            ], 409);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | API DESTROY - DELETE ONE
    |--------------------------------------------------------------------------
    */

    public function apiDestroy($id)
    {
        $classSubject = ClassSubject::find($id);

        if (!$classSubject) {

            return response()->json([
                'success' => false,
                'message' => 'Class Subject not found.',
            ], 404);
        }

        try {

            $classSubject->delete();

            return response()->json([
                'success' => true,
                'message' => 'Class Subject deleted successfully.',
            ]);

        } catch (QueryException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Cannot delete this class subject because it is being used.',
            ], 409);
        }
    }
}