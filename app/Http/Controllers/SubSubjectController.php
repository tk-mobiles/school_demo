<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\SubSubject;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class SubSubjectController extends Controller
{
    // =====================================================
    // WEB INDEX
    // =====================================================

    public function index()
    {
        $subjects = Subject::with([
            'subSubjects' => function ($query) {
                $query->orderBy('sub_subject_id');
            },
        ])
            ->orderBy('subject_name')
            ->get();

        return view('sub_subjects.index', compact('subjects'));
    }

    // =====================================================
    // WEB CREATE
    // =====================================================

    public function create()
    {
        $subjects = Subject::where('status', 1)
            ->orderBy('subject_name')
            ->get();

        return view('sub_subjects.create', compact('subjects'));
    }

    // =====================================================
    // WEB EDIT
    // =====================================================

    public function edit($id)
    {
        $selected = SubSubject::with('subject')
            ->findOrFail($id);

        $subSubjects = SubSubject::where(
            'subject_id',
            $selected->subject_id
        )
            ->orderBy('sub_subject_id')
            ->get();

        $subjects = Subject::where('status', 1)
            ->orderBy('subject_name')
            ->get();

        return view(
            'sub_subjects.edit',
            compact('selected', 'subSubjects', 'subjects')
        );
    }

    // =====================================================
    // API INDEX
    // =====================================================

    public function apiIndex(Request $request)
    {
        $query = SubSubject::with('subject');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where(
                    'sub_subject_name',
                    'like',
                    "%{$search}%"
                )->orWhereHas('subject', function ($subjectQuery) use ($search) {
                    $subjectQuery->where(
                        'subject_name',
                        'like',
                        "%{$search}%"
                    );
                });
            });
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $subSubjects = $query
            ->orderBy('subject_id')
            ->orderBy('sub_subject_id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $subSubjects,
        ]);
    }

    // =====================================================
    // API SHOW
    // =====================================================

    public function apiShow($id)
    {
        $subSubject = SubSubject::with('subject')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $subSubject,
        ]);
    }

    // =====================================================
    // API STORE - MULTIPLE SUB SUBJECTS
    // =====================================================

    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => [
                'required',
                'integer',
                'exists:subjects,subject_id',
            ],

            'sub_subject_names' => [
                'required',
                'array',
                'min:1',
            ],

            'sub_subject_names.*' => [
                'required',
                'string',
                'max:255',
            ],

            'statuses' => [
                'required',
                'array',
                'min:1',
            ],

            'statuses.*' => [
                'required',
                'in:0,1',
            ],
        ]);

        $names = array_map(
            fn ($name) => trim($name),
            $validated['sub_subject_names']
        );

        if (count($names) !== count($validated['statuses'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Sub Subject data.',
            ], 422);
        }

        if (in_array('', $names, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Sub Subject name cannot be empty.',
            ], 422);
        }

        if (count($names) !== count(array_unique($names))) {
            return response()->json([
                'success' => false,
                'message' => 'Duplicate Sub Subject names are not allowed.',
            ], 422);
        }

        try {
            $created = DB::transaction(function () use ($validated, $names) {

                $items = [];

                foreach ($names as $index => $name) {

                    $exists = SubSubject::where(
                        'subject_id',
                        $validated['subject_id']
                    )
                        ->where('sub_subject_name', $name)
                        ->exists();

                    if ($exists) {
                        throw ValidationException::withMessages([
                            "sub_subject_names.$index" => [
                                "Sub Subject '{$name}' already exists.",
                            ],
                        ]);
                    }

                    $items[] = SubSubject::create([
                        'subject_id' => $validated['subject_id'],
                        'sub_subject_name' => $name,
                        'status' => $validated['statuses'][$index],
                    ]);
                }

                return $items;
            });

            return response()->json([
                'success' => true,
                'message' => 'Sub Subjects created successfully.',
                'data' => $created,
            ], 201);

        } catch (ValidationException $e) {
            throw $e;
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to save Sub Subjects. Duplicate data may exist.',
            ], 409);

        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while creating Sub Subjects.',
            ], 500);
        }
    }

    // =====================================================
    // API UPDATE - MULTIPLE SUB SUBJECTS
    // =====================================================

    public function apiUpdate(Request $request, $id)
    {
        $selected = SubSubject::findOrFail($id);

        $validated = $request->validate([
            'sub_subject_ids' => [
                'present',
                'array',
            ],

            'sub_subject_ids.*' => [
                'nullable',
                'integer',
            ],

            'sub_subject_names' => [
                'required',
                'array',
                'min:1',
            ],

            'sub_subject_names.*' => [
                'required',
                'string',
                'max:255',
            ],

            'statuses' => [
                'required',
                'array',
                'min:1',
            ],

            'statuses.*' => [
                'required',
                'in:0,1',
            ],
        ]);

        $ids = $validated['sub_subject_ids'];

        $names = array_map(
            fn ($name) => trim($name),
            $validated['sub_subject_names']
        );

        $statuses = $validated['statuses'];

        if (
            count($ids) !== count($names) ||
            count($names) !== count($statuses)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Sub Subject data.',
            ], 422);
        }

        if (in_array('', $names, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Sub Subject name cannot be empty.',
            ], 422);
        }

        if (count($names) !== count(array_unique($names))) {
            return response()->json([
                'success' => false,
                'message' => 'Duplicate Sub Subject names are not allowed.',
            ], 422);
        }

        $submittedIds = array_filter(
            $ids,
            fn ($value) => $value !== null && $value !== ''
        );

        $submittedIds = array_map('intval', $submittedIds);

        if (count($submittedIds) !== count(array_unique($submittedIds))) {
            return response()->json([
                'success' => false,
                'message' => 'Duplicate Sub Subject IDs are not allowed.',
            ], 422);
        }

        try {
            $updatedItems = DB::transaction(function () use (
                $selected,
                $ids,
                $names,
                $statuses,
                $submittedIds
            ) {
                $existingItems = SubSubject::where(
                    'subject_id',
                    $selected->subject_id
                )
                    ->lockForUpdate()
                    ->get();

                $existingIds = $existingItems
                    ->pluck('sub_subject_id')
                    ->map(fn ($value) => (int) $value)
                    ->all();

                $invalidIds = array_diff(
                    $submittedIds,
                    $existingIds
                );

                if (! empty($invalidIds)) {
                    throw ValidationException::withMessages([
                        'sub_subject_ids' => [
                            'Invalid Sub Subject ID submitted.',
                        ],
                    ]);
                }

                $updated = [];

                foreach ($names as $index => $name) {

                    $subSubjectId = $ids[$index];

                    // CREATE NEW ROW
                    if ($subSubjectId === null || $subSubjectId === '') {

                        $exists = SubSubject::where(
                            'subject_id',
                            $selected->subject_id
                        )
                            ->where('sub_subject_name', $name)
                            ->exists();

                        if ($exists) {
                            throw ValidationException::withMessages([
                                "sub_subject_names.$index" => [
                                    "Sub Subject '{$name}' already exists.",
                                ],
                            ]);
                        }

                        $item = SubSubject::create([
                            'subject_id' => $selected->subject_id,
                            'sub_subject_name' => $name,
                            'status' => $statuses[$index],
                        ]);

                    } else {

                        // UPDATE EXISTING ROW
                        $item = SubSubject::where(
                            'subject_id',
                            $selected->subject_id
                        )
                            ->where('sub_subject_id', $subSubjectId)
                            ->firstOrFail();

                        $exists = SubSubject::where(
                            'subject_id',
                            $selected->subject_id
                        )
                            ->where('sub_subject_name', $name)
                            ->where('sub_subject_id', '!=', $subSubjectId)
                            ->exists();

                        if ($exists) {
                            throw ValidationException::withMessages([
                                "sub_subject_names.$index" => [
                                    "Sub Subject '{$name}' already exists.",
                                ],
                            ]);
                        }

                        $item->update([
                            'sub_subject_name' => $name,
                            'status' => $statuses[$index],
                        ]);
                    }

                    $updated[] = $item;
                }

                // DELETE REMOVED ROWS
                $deleteIds = array_diff(
                    $existingIds,
                    $submittedIds
                );

                if (! empty($deleteIds)) {
                    SubSubject::whereIn(
                        'sub_subject_id',
                        $deleteIds
                    )->delete();
                }

                return $updated;
            });

            return response()->json([
                'success' => true,
                'message' => 'Sub Subjects updated successfully.',
                'data' => $updatedItems,
            ]);

        } catch (ValidationException $e) {
            throw $e;
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to update Sub Subjects. Related data or duplicate data may exist.',
            ], 409);

        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while updating Sub Subjects.',
            ], 500);
        }
    }

    // =====================================================
    // API DESTROY
    // =====================================================

    public function apiDestroy($id)
    {
        try {
            $subSubject = SubSubject::findOrFail($id);

            $subSubject->delete();

            return response()->json([
                'success' => true,
                'message' => 'Sub Subject deleted successfully.',
            ]);

        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete this Sub Subject because it is being used.',
            ], 409);

        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while deleting Sub Subject.',
            ], 500);
        }
    }
}
