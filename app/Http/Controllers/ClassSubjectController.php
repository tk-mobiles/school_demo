<?php

namespace App\Http\Controllers;

use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ClassSubjectController extends Controller
{
    public function index()
    {
        $schoolClasses = SchoolClass::orderBy('class_name')->get();

        $subjects = Subject::orderBy('subject_name')->get();

        return view(
            'class_subjects.index',
            compact('schoolClasses', 'subjects')
        );
    }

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

    public function edit($id)
    {
        $classSubject = ClassSubject::findOrFail($id);

        $schoolClasses = SchoolClass::where('status', 1)
            ->orWhere('schoolclass_id', $classSubject->schoolclass_id)
            ->orderBy('class_name')
            ->get();

        $subjects = Subject::where('status', 1)
            ->orWhere('subject_id', $classSubject->subject_id)
            ->orderBy('subject_name')
            ->get();

        return view(
            'class_subjects.edit',
            compact('classSubject', 'schoolClasses', 'subjects')
        );
    }

    // GET ALL
    public function apiIndex(Request $request)
    {
        $query = ClassSubject::with([
            'schoolClass',
            'subject',
        ]);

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

        if ($request->filled('schoolclass_id')) {
            $query->where('schoolclass_id', $request->schoolclass_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return response()->json(
            $query->orderBy('class_subject_id', 'desc')->get()
        );
    }

    // GET ONE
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

        return response()->json($classSubject);
    }

    // CREATE
    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'schoolclass_id' => 'required|exists:schoolclass,schoolclass_id',
            'subject_id' => 'required|exists:subjects,subject_id',
            'status' => 'required|boolean',
        ]);

        $exists = ClassSubject::where(
            'schoolclass_id',
            $validated['schoolclass_id']
        )->where(
            'subject_id',
            $validated['subject_id']
        )->exists();

        if ($exists) {
            return response()->json([
                'message' => 'This subject is already assigned to this class.',
            ], 422);
        }

        $classSubject = ClassSubject::create($validated);

        return response()->json([
            'message' => 'Class Subject created successfully.',
            'data' => $classSubject->load([
                'schoolClass',
                'subject',
            ]),
        ], 201);
    }

    // UPDATE
    public function apiUpdate(Request $request, $id)
    {
        $classSubject = ClassSubject::find($id);

        if (! $classSubject) {
            return response()->json([
                'message' => 'Class Subject not found.',
            ], 404);
        }

        $validated = $request->validate([
            'schoolclass_id' => 'required|exists:schoolclass,schoolclass_id',
            'subject_id' => 'required|exists:subjects,subject_id',
            'status' => 'required|boolean',
        ]);

        $exists = ClassSubject::where(
            'schoolclass_id',
            $validated['schoolclass_id']
        )->where(
            'subject_id',
            $validated['subject_id']
        )->where(
            'class_subject_id',
            '!=',
            $id
        )->exists();

        if ($exists) {
            return response()->json([
                'message' => 'This subject is already assigned to this class.',
            ], 422);
        }

        $classSubject->update($validated);

        return response()->json([
            'message' => 'Class Subject updated successfully.',
            'data' => $classSubject->load([
                'schoolClass',
                'subject',
            ]),
        ]);
    }

    // DELETE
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
                'message' => 'Class Subject deleted successfully.',
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Cannot delete this class subject because it is being used.',
            ], 409);
        }
    }
}
