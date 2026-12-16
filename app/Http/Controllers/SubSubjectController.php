<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\SubSubject;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class SubSubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::orderBy('subject_name')->get();

        return view('sub_subjects.index', compact('subjects'));
    }

    public function create()
    {
        $subjects = Subject::where('status', 1)
            ->orderBy('subject_name')
            ->get();

        return view('sub_subjects.create', compact('subjects'));
    }

    public function edit($id)
    {
        $subSubject = SubSubject::findOrFail($id);

        $subjects = Subject::where('status', 1)
            ->orWhere('subject_id', $subSubject->subject_id)
            ->orderBy('subject_name')
            ->get();

        return view(
            'sub_subjects.edit',
            compact('subSubject', 'subjects')
        );
    }

    // GET ALL
    public function apiIndex(Request $request)
    {
        $query = SubSubject::with('subject');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('sub_subject_name', 'like', "%{$search}%")
                    ->orWhereHas('subject', function ($subQuery) use ($search) {
                        $subQuery->where(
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

        return response()->json(
            $query->orderBy('sub_subject_name')->get()
        );
    }

    // GET ONE
    public function apiShow($id)
    {
        $subSubject = SubSubject::with('subject')->find($id);

        if (! $subSubject) {
            return response()->json([
                'message' => 'Sub Subject not found.',
            ], 404);
        }

        return response()->json($subSubject);
    }

    // CREATE
    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,subject_id',
            'sub_subject_name' => 'required|string|max:150',
            'status' => 'required|boolean',
        ]);

        $exists = SubSubject::where(
            'subject_id',
            $validated['subject_id']
        )->where(
            'sub_subject_name',
            $validated['sub_subject_name']
        )->exists();

        if ($exists) {
            return response()->json([
                'message' => 'This sub subject already exists for this subject.',
            ], 422);
        }

        $subSubject = SubSubject::create($validated);

        return response()->json([
            'message' => 'Sub Subject created successfully.',
            'data' => $subSubject->load('subject'),
        ], 201);
    }

    // UPDATE
    public function apiUpdate(Request $request, $id)
    {
        $subSubject = SubSubject::find($id);

        if (! $subSubject) {
            return response()->json([
                'message' => 'Sub Subject not found.',
            ], 404);
        }

        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,subject_id',
            'sub_subject_name' => 'required|string|max:150',
            'status' => 'required|boolean',
        ]);

        $exists = SubSubject::where(
            'subject_id',
            $validated['subject_id']
        )->where(
            'sub_subject_name',
            $validated['sub_subject_name']
        )->where(
            'sub_subject_id',
            '!=',
            $id
        )->exists();

        if ($exists) {
            return response()->json([
                'message' => 'This sub subject already exists for this subject.',
            ], 422);
        }

        $subSubject->update($validated);

        return response()->json([
            'message' => 'Sub Subject updated successfully.',
            'data' => $subSubject->load('subject'),
        ]);
    }

    // DELETE
    public function apiDestroy($id)
    {
        $subSubject = SubSubject::find($id);

        if (! $subSubject) {
            return response()->json([
                'message' => 'Sub Subject not found.',
            ], 404);
        }

        try {
            $subSubject->delete();

            return response()->json([
                'message' => 'Sub Subject deleted successfully.',
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Cannot delete this sub subject because it is being used.',
            ], 409);
        }
    }
}
