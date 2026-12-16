<?php

namespace App\Http\Controllers;

use App\Models\ClassType;
use App\Models\Subject;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | WEB PAGES
    |--------------------------------------------------------------------------
    */

    /**
     * Display subject list page.
     */
    public function index()
    {
        $classTypes = ClassType::orderByRaw("
            CASE
                WHEN code = 'KH' THEN 1
                WHEN code = 'AR' THEN 2
                ELSE 3
            END
        ")->get();

        return view('subjects.index', compact('classTypes'));
    }

    /**
     * Display create subject page.
     */
    public function create()
    {
        $classTypes = ClassType::where('status', true)
            ->orderByRaw("
                CASE
                    WHEN code = 'KH' THEN 1
                    WHEN code = 'AR' THEN 2
                    ELSE 3
                END
            ")
            ->get();

        return view('subjects.create', compact('classTypes'));
    }

    /**
     * Display edit subject page.
     */
    public function edit($id)
    {
        $subject = Subject::findOrFail($id);

        $classTypes = ClassType::where('status', true)
            ->orWhere('class_type_id', $subject->class_type_id)
            ->orderByRaw("
                CASE
                    WHEN code = 'KH' THEN 1
                    WHEN code = 'AR' THEN 2
                    ELSE 3
                END
            ")
            ->get();

        return view('subjects.edit', compact(
            'subject',
            'classTypes'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | API METHODS
    |--------------------------------------------------------------------------
    */

    /**
     * GET: /api/subjects
     * Get all subjects with search and filters.
     */
    public function apiIndex(Request $request)
    {
        $query = Subject::with('classType');

        // Search by subject name
        if ($request->filled('search')) {
            $search = trim($request->search);

            if ($search !== '') {
                $query->where(
                    'subject_name',
                    'like',
                    "%{$search}%"
                );
            }
        }

        // Filter by class type
        if ($request->filled('class_type_id')) {
            $query->where(
                'class_type_id',
                $request->class_type_id
            );
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        $subjects = $query
            ->orderBy('subject_name', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $subjects,
        ]);
    }

    /**
     * GET: /api/subjects/{id}
     * Get one subject.
     */
    public function apiShow($id)
    {
        $subject = Subject::with('classType')->find($id);

        if (! $subject) {
            return response()->json([
                'success' => false,
                'message' => 'Subject not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $subject,
        ]);
    }

    /**
     * POST: /api/subjects
     * Create new subject.
     */
    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'subject_name' => [
                'required',
                'string',
                'max:150',
            ],

            'class_type_id' => [
                'required',
                'integer',
                'exists:class_types,class_type_id',
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ]);

        $subject = Subject::create($validated);

        $subject->load('classType');

        return response()->json([
            'success' => true,
            'message' => 'Subject created successfully.',
            'data' => $subject,
        ], 201);
    }

    /**
     * PUT: /api/subjects/{id}
     * Update existing subject.
     */
    public function apiUpdate(Request $request, $id)
    {
        $subject = Subject::find($id);

        if (! $subject) {
            return response()->json([
                'success' => false,
                'message' => 'Subject not found.',
            ], 404);
        }

        $validated = $request->validate([
            'subject_name' => [
                'required',
                'string',
                'max:150',
            ],

            'class_type_id' => [
                'required',
                'integer',
                'exists:class_types,class_type_id',
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ]);

        $subject->update($validated);

        $subject->load('classType');

        return response()->json([
            'success' => true,
            'message' => 'Subject updated successfully.',
            'data' => $subject,
        ]);
    }

    /**
     * DELETE: /api/subjects/{id}
     * Delete subject.
     */
    public function apiDestroy($id)
    {
        $subject = Subject::find($id);

        if (! $subject) {
            return response()->json([
                'success' => false,
                'message' => 'Subject not found.',
            ], 404);
        }

        try {
            $subject->delete();

            return response()->json([
                'success' => true,
                'message' => 'Subject deleted successfully.',
            ]);

        } catch (QueryException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Cannot delete this subject because it is being used by another record.',
            ], 409);
        }
    }
}
