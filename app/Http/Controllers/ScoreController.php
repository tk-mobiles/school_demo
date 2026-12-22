<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ScoreController extends Controller
{
    public function index()
    {
        $filters = $this->defaultFilters();

        return view('scores.index', compact('filters'));
    }

    public function create()
    {
        $filters = $this->defaultFilters();

        return view('scores.create', compact('filters'));
    }

    public function edit($id)
    {
        $score = DB::table('scores as s')
            ->join('student_classes as sc', 'sc.student_class_id', '=', 's.student_class_id')
            ->join('student as st', 'st.id', '=', 'sc.student_id')
            ->join('sub_subjects as ss', 'ss.sub_subject_id', '=', 's.sub_subject_id')
            ->join('subjects as sub', 'sub.subject_id', '=', 'ss.subject_id')
            ->whereNull('st.deleted_at')
            ->where('s.score_id', $id)
            ->select(
                's.score_id',
                's.score',
                's.score_month',
                'st.student_code',
                'st.name_kh',
                'sub.subject_name',
                'ss.sub_subject_name'
            )
            ->first();

        abort_if(! $score, 404);

        return view('scores.edit', compact('score'));
    }

    /*
    |--------------------------------------------------------------------------
    | DEFAULT FILTERS
    |--------------------------------------------------------------------------
    */

    private function defaultFilters(): array
    {
        $academicYear = DB::table('academic_years')
            ->where('status', 1)
            ->orderByDesc('academic_year_id')
            ->first();

        if (! $academicYear) {
            $academicYear = DB::table('academic_years')
                ->orderByDesc('academic_year_id')
                ->first();
        }

        $classTypeId = DB::table('class_types')
            ->where('code', 'KH')
            ->where('status', 1)
            ->value('class_type_id');

        // រកកម្រិតថ្នាក់ "បឋម" តាម level_name។
        $primaryLevel = DB::table('class_levels')
            ->where('level_name', 'បឋម')
            ->where('status', 1)
            ->first();

        $classlevelId = $primaryLevel->classlevel_id ?? null;

        // រកថ្នាក់រៀនដំបូងក្នុងកម្រិត "បឋម"។
        $schoolClass = ($classTypeId && $classlevelId)
            ? DB::table('schoolclass')
                ->where('class_type_id', $classTypeId)
                ->where('classlevel_id', $classlevelId)
                ->where('status', 1)
                ->orderBy('schoolclass_id')
                ->first()
            : null;

        // រកបន្ទប់ "ក" ជា Default។
        $room = $schoolClass
            ? DB::table('rooms')
                ->where('schoolclass_id', $schoolClass->schoolclass_id)
                ->where('room_name', 'ក')
                ->where('status', 1)
                ->first()
            : null;

        return [
            'academic_year_id' => $academicYear->academic_year_id ?? '',
            'class_type' => 'KH',
            'classlevel_id' => $classlevelId ?? '',
            'schoolclass_id' => $schoolClass->schoolclass_id ?? '',
            'room_id' => $room->room_id ?? '',
            'score_month' => (int) date('n'),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | API OPTIONS
    |--------------------------------------------------------------------------
    */

    public function apiOptions(Request $request)
    {
        $academicYears = DB::table('academic_years')
            ->orderByDesc('academic_year_id')
            ->get([
                'academic_year_id',
                'year_name',
                'status',
            ]);

        $classTypes = DB::table('class_types')
            ->where('status', 1)
            ->orderByRaw("
                CASE
                    WHEN code = 'KH' THEN 1
                    WHEN code = 'AR' THEN 2
                    ELSE 3
                END
            ")
            ->get([
                'class_type_id',
                'name',
                'code',
            ]);

        $classTypeId = DB::table('class_types')
            ->where('code', $request->class_type ?: 'KH')
            ->where('status', 1)
            ->value('class_type_id');

        // ទាញយកកម្រិតថ្នាក់ពី class_levels
        // ដោយយកតែកម្រិតដែលមានថ្នាក់រៀនក្នុងប្រភេទ KH ឬ AR។
        $levels = DB::table('class_levels as cl')
            ->join('schoolclass as c', 'c.classlevel_id', '=', 'cl.classlevel_id')
            ->where('c.class_type_id', $classTypeId)
            ->where('c.status', 1)
            ->where('cl.status', 1)
            ->select(
                'cl.classlevel_id',
                'cl.level_name',
                'cl.grade_start',
                'cl.grade_end'
            )
            ->distinct()
            ->orderBy('cl.classlevel_id')
            ->get();

        // ទាញយកថ្នាក់រៀនតាមកម្រិតថ្នាក់ដែលបានជ្រើស។
        $schoolClasses = DB::table('schoolclass')
            ->where('class_type_id', $classTypeId)
            ->where('status', 1)
            ->when($request->filled('classlevel_id'), function ($query) use ($request) {
                $query->where('classlevel_id', $request->classlevel_id);
            })
            ->orderBy('schoolclass_id')
            ->get([
                'schoolclass_id',
                'class_name',
                'class_type_id',
                'classlevel_id',
            ]);

        // ទាញយកបន្ទប់តាមថ្នាក់រៀន។
        $rooms = DB::table('rooms')
            ->where('status', 1)
            ->when($request->filled('schoolclass_id'), function ($query) use ($request) {
                $query->where('schoolclass_id', $request->schoolclass_id);
            })
            ->orderBy('room_name')
            ->get([
                'room_id',
                'room_name',
                'schoolclass_id',
            ]);

        return response()->json([
            'success' => true,
            'data' => [
                'academic_years' => $academicYears,
                'class_types' => $classTypes,
                'levels' => $levels,
                'school_classes' => $schoolClasses,
                'rooms' => $rooms,
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API STUDENTS
    |--------------------------------------------------------------------------
    */

    public function apiStudents(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'academic_year_id' => ['required', 'integer'],
            'class_type' => ['required', 'string'],
            'classlevel_id' => ['required', 'integer'],
            'schoolclass_id' => ['required', 'integer'],
            'room_id' => ['required', 'integer'],
            'score_month' => ['required', 'integer', 'between:1,12'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $classTypeId = DB::table('class_types')
            ->where('code', $request->class_type)
            ->value('class_type_id');

        if (! $classTypeId) {
            return response()->json([
                'success' => false,
                'message' => 'Class type not found.',
            ], 404);
        }

        $validClass = DB::table('schoolclass')
            ->where('schoolclass_id', $request->schoolclass_id)
            ->where('class_type_id', $classTypeId)
            ->where('classlevel_id', $request->classlevel_id)
            ->where('status', 1)
            ->exists();

        if (! $validClass) {
            return response()->json([
                'success' => false,
                'message' => 'Selected class is invalid.',
            ], 422);
        }

        $validRoom = DB::table('rooms')
            ->where('room_id', $request->room_id)
            ->where('schoolclass_id', $request->schoolclass_id)
            ->where('status', 1)
            ->exists();

        if (! $validRoom) {
            return response()->json([
                'success' => false,
                'message' => 'Selected room is invalid.',
            ], 422);
        }

        $students = DB::table('student_classes as sc')
            ->join('student_room as sr', 'sr.student_class_id', '=', 'sc.student_class_id')
            ->join('student as st', 'st.id', '=', 'sc.student_id')
            ->join('schoolclass as c', 'c.schoolclass_id', '=', 'sc.schoolclass_id')
            ->where('sc.academic_year_id', $request->academic_year_id)
            ->where('c.class_type_id', $classTypeId)
            ->where('c.classlevel_id', $request->classlevel_id)
            ->where('sc.schoolclass_id', $request->schoolclass_id)
            ->where('sr.room_id', $request->room_id)
            ->whereNull('st.deleted_at')
            ->select(
                'sc.student_class_id',
                'st.id as student_id',
                'st.student_code',
                'st.name_kh'
            )
            ->orderBy('st.student_code')
            ->get();

        $subjects = DB::table('class_subjects as cs')
            ->join('subjects as sub', 'sub.subject_id', '=', 'cs.subject_id')
            ->join('sub_subjects as ss', 'ss.subject_id', '=', 'sub.subject_id')
            ->where('cs.schoolclass_id', $request->schoolclass_id)
            ->where('cs.status', 1)
            ->where('sub.status', 1)
            ->where('ss.status', 1)
            ->select(
                'sub.subject_id',
                'sub.subject_name',
                'ss.sub_subject_id',
                'ss.sub_subject_name'
            )
            ->orderBy('sub.subject_id')
            ->orderBy('ss.sub_subject_id')
            ->get()
            ->groupBy('subject_id')
            ->map(function ($items) {
                return [
                    'subject_id' => $items->first()->subject_id,
                    'subject_name' => $items->first()->subject_name,
                    'sub_subjects' => $items->map(function ($item) {
                        return [
                            'sub_subject_id' => $item->sub_subject_id,
                            'sub_subject_name' => $item->sub_subject_name,
                        ];
                    })->values(),
                ];
            })
            ->values();

        $studentClassIds = $students->pluck('student_class_id');

        $scores = DB::table('scores')
            ->whereIn('student_class_id', $studentClassIds)
            ->where('score_month', $request->score_month)
            ->get([
                'score_id',
                'student_class_id',
                'sub_subject_id',
                'score',
            ]);

        return response()->json([
            'success' => true,
            'data' => [
                'students' => $students,
                'subjects' => $subjects,
                'scores' => $scores,
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API SCORE INDEX
    |--------------------------------------------------------------------------
    */

    public function apiIndex(Request $request)
    {
        $scores = DB::table('scores as s')
            ->join('student_classes as sc', 'sc.student_class_id', '=', 's.student_class_id')
            ->join('student as st', 'st.id', '=', 'sc.student_id')
            ->join('sub_subjects as ss', 'ss.sub_subject_id', '=', 's.sub_subject_id')
            ->join('subjects as sub', 'sub.subject_id', '=', 'ss.subject_id')
            ->join('schoolclass as c', 'c.schoolclass_id', '=', 'sc.schoolclass_id')
            ->join('academic_years as ay', 'ay.academic_year_id', '=', 'sc.academic_year_id')
            ->whereNull('st.deleted_at')
            ->when($request->filled('score_month'), function ($query) use ($request) {
                $query->where('s.score_month', $request->score_month);
            })
            ->when($request->filled('academic_year_id'), function ($query) use ($request) {
                $query->where('sc.academic_year_id', $request->academic_year_id);
            })
            ->when($request->filled('schoolclass_id'), function ($query) use ($request) {
                $query->where('sc.schoolclass_id', $request->schoolclass_id);
            })
            ->select(
                's.score_id',
                's.score',
                's.score_month',
                'sc.student_class_id',
                'st.student_code',
                'st.name_kh',
                'sub.subject_name',
                'ss.sub_subject_name',
                'c.class_name',
                'ay.year_name'
            )
            ->orderByDesc('s.score_id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $scores,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API STORE SCORES
    |--------------------------------------------------------------------------
    */

    public function apiStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,academic_year_id'],
            'class_type' => ['required', 'string', 'exists:class_types,code'],
            'classlevel_id' => ['required', 'integer'],
            'schoolclass_id' => ['required', 'integer', 'exists:schoolclass,schoolclass_id'],
            'room_id' => ['required', 'integer', 'exists:rooms,room_id'],
            'score_month' => ['required', 'integer', 'between:1,12'],
            'scores' => ['required', 'array', 'min:1'],
            'scores.*.student_class_id' => ['required', 'integer', 'exists:student_classes,student_class_id'],
            'scores.*.sub_subject_id' => ['required', 'integer', 'exists:sub_subjects,sub_subject_id'],
            'scores.*.score' => ['nullable', 'numeric', 'between:0,100'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $classTypeId = DB::table('class_types')
            ->where('code', $request->class_type)
            ->value('class_type_id');

        $validClass = DB::table('schoolclass')
            ->where('schoolclass_id', $request->schoolclass_id)
            ->where('class_type_id', $classTypeId)
            ->where('classlevel_id', $request->classlevel_id)
            ->where('status', 1)
            ->exists();

        $validRoom = DB::table('rooms')
            ->where('room_id', $request->room_id)
            ->where('schoolclass_id', $request->schoolclass_id)
            ->where('status', 1)
            ->exists();

        if (! $validClass || ! $validRoom) {
            return response()->json([
                'success' => false,
                'message' => 'Selected class or room is invalid.',
            ], 422);
        }

        foreach ($request->scores as $item) {
            $validStudent = DB::table('student_classes as sc')
                ->join('student_room as sr', 'sr.student_class_id', '=', 'sc.student_class_id')
                ->join('student as st', 'st.id', '=', 'sc.student_id')
                ->where('sc.student_class_id', $item['student_class_id'])
                ->where('sc.academic_year_id', $request->academic_year_id)
                ->where('sc.schoolclass_id', $request->schoolclass_id)
                ->where('sr.room_id', $request->room_id)
                ->whereNull('st.deleted_at')
                ->exists();

            if (! $validStudent) {
                return response()->json([
                    'success' => false,
                    'message' => 'A selected student does not belong to this room or class.',
                ], 422);
            }

            $validSubSubject = DB::table('class_subjects as cs')
                ->join('sub_subjects as ss', 'ss.subject_id', '=', 'cs.subject_id')
                ->where('cs.schoolclass_id', $request->schoolclass_id)
                ->where('cs.status', 1)
                ->where('ss.status', 1)
                ->where('ss.sub_subject_id', $item['sub_subject_id'])
                ->exists();

            if (! $validSubSubject) {
                return response()->json([
                    'success' => false,
                    'message' => 'A selected sub-subject does not belong to this class.',
                ], 422);
            }
        }

        DB::transaction(function () use ($request) {
            foreach ($request->scores as $item) {
                if (! isset($item['score']) || $item['score'] === '') {
                    continue;
                }

                $existing = DB::table('scores')
                    ->where('student_class_id', $item['student_class_id'])
                    ->where('sub_subject_id', $item['sub_subject_id'])
                    ->where('score_month', $request->score_month)
                    ->first();

                if ($existing) {
                    DB::table('scores')
                        ->where('score_id', $existing->score_id)
                        ->update([
                            'score' => $item['score'],
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('scores')->insert([
                        'student_class_id' => $item['student_class_id'],
                        'sub_subject_id' => $item['sub_subject_id'],
                        'score_month' => $request->score_month,
                        'score' => $item['score'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Scores saved successfully.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API SHOW SCORE
    |--------------------------------------------------------------------------
    */

    public function apiShow($id)
    {
        $score = DB::table('scores as s')
            ->join('student_classes as sc', 'sc.student_class_id', '=', 's.student_class_id')
            ->join('student as st', 'st.id', '=', 'sc.student_id')
            ->join('sub_subjects as ss', 'ss.sub_subject_id', '=', 's.sub_subject_id')
            ->join('subjects as sub', 'sub.subject_id', '=', 'ss.subject_id')
            ->whereNull('st.deleted_at')
            ->where('s.score_id', $id)
            ->select(
                's.*',
                'st.student_code',
                'st.name_kh',
                'sub.subject_name',
                'ss.sub_subject_name'
            )
            ->first();

        if (! $score) {
            return response()->json([
                'success' => false,
                'message' => 'Score not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $score,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API UPDATE SCORE
    |--------------------------------------------------------------------------
    */

    public function apiUpdate(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'score' => ['required', 'numeric', 'between:0,100'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $exists = DB::table('scores')
            ->where('score_id', $id)
            ->exists();

        if (! $exists) {
            return response()->json([
                'success' => false,
                'message' => 'Score not found.',
            ], 404);
        }

        DB::table('scores')
            ->where('score_id', $id)
            ->update([
                'score' => $request->score,
                'updated_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Score updated successfully.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | API DELETE SCORE
    |--------------------------------------------------------------------------
    */

    public function apiDestroy($id)
    {
        $deleted = DB::table('scores')
            ->where('score_id', $id)
            ->delete();

        if (! $deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Score not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Score deleted successfully.',
        ]);
    }
}