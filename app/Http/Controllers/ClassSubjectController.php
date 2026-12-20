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
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $schoolClasses = SchoolClass::orderBy('class_name')->get();

        $subjects = Subject::orderBy('subject_name')->get();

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

    public function create()
    {
        $schoolClasses = SchoolClass::where('status', 1)
            ->orderBy('class_name')
            ->get();

        $subjects = Subject::where('status', 1)
            ->orderBy('subject_name')
            ->get();

        return view(
            'class_subjects.create',
            compact('schoolClasses', 'subjects')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        // Find selected assignment
        $classSubject = ClassSubject::with('schoolClass')
            ->findOrFail($id);

        // Get all assignments belonging to the same class
        $classSubjects = ClassSubject::with('subject')
            ->where(
                'schoolclass_id',
                $classSubject->schoolclass_id
            )
            ->orderBy('class_subject_id')
            ->get();

        // Include active subjects and already assigned subjects
        $assignedSubjectIds = $classSubjects->pluck('subject_id');

        $subjects = Subject::where('status', 1)
            ->orWhereIn('subject_id', $assignedSubjectIds)
            ->orderBy('subject_name')
            ->get();

        return view(
            'class_subjects.edit',
            compact('classSubject', 'classSubjects', 'subjects')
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
            'schoolClass',
            'subject',
        ]);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('schoolClass', function ($subQuery) use ($search) {
                    $subQuery->where(
                        'class_name',
                        'like',
                        "%{$search}%"
                    );
                })->orWhereHas('subject', function ($subQuery) use ($search) {
                    $subQuery->where(
                        'subject_name',
                        'like',
                        "%{$search}%"
                    );
                });
            });
        }

        // Class filter
        if ($request->filled('schoolclass_id')) {
            $query->where(
                'schoolclass_id',
                $request->schoolclass_id
            );
        }

        // Subject filter
        if ($request->filled('subject_id')) {
            $query->where(
                'subject_id',
                $request->subject_id
            );
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        $classSubjects = $query
            ->orderBy('schoolclass_id')
            ->orderBy('class_subject_id')
            ->get();

        // Group by class
        $grouped = $classSubjects
            ->groupBy('schoolclass_id')
            ->map(function ($items) {

                $first = $items->first();

                return [
                    'schoolclass_id' => $first->schoolclass_id,

                    'class_name' => $first->schoolClass->class_name ?? '',

                    // Use first assignment ID for edit route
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
            })
            ->values();

        return response()->json($grouped);
    }

    /*
    |--------------------------------------------------------------------------
    | API SHOW
    |--------------------------------------------------------------------------
    */

    public function apiShow($id)
    {
        $classSubject = ClassSubject::with([
            'schoolClass',
            'subject',
        ])->find($id);

        if (! $classSubject) {
            return response()->json([
                'message' => 'Class Subject not found.',
            ], 404);
        }

        return response()->json([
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

        if (count($validated['subject_ids']) !== count($validated['statuses'])) {
            throw ValidationException::withMessages([
                'statuses' => [
                    'The number of statuses must match the number of subjects.',
                ],
            ]);
        }

        try {
            $classSubjects = DB::transaction(function () use ($validated) {

                $schoolclassId = $validated['schoolclass_id'];

                // Check duplicate assignments
                $exists = ClassSubject::where(
                    'schoolclass_id',
                    $schoolclassId
                )->whereIn(
                    'subject_id',
                    $validated['subject_ids']
                )->exists();

                if ($exists) {
                    throw ValidationException::withMessages([
                        'subject_ids' => [
                            'One or more subjects are already assigned to this class.',
                        ],
                    ]);
                }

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
        $classSubject = ClassSubject::find($id);

        if (! $classSubject) {
            return response()->json([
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

        if (count($validated['subject_ids']) !== count($validated['statuses'])) {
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

                // Lock existing assignments
                $existing = ClassSubject::where(
                    'schoolclass_id',
                    $schoolclassId
                )->lockForUpdate()->get();

                $submittedIds = $validated['subject_ids'];

                // Remove assignments not submitted
                ClassSubject::where(
                    'schoolclass_id',
                    $schoolclassId
                )->whereNotIn(
                    'subject_id',
                    $submittedIds
                )->delete();

                // Update existing or create new assignments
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

                return ClassSubject::with([
                    'schoolClass',
                    'subject',
                ])->where(
                    'schoolclass_id',
                    $schoolclassId
                )->orderBy('class_subject_id')->get();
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

        if (! $classSubject) {
            return response()->json([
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
