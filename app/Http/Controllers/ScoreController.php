<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\ClassType;
use App\Models\Room;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScoreController extends Controller
{
    // =====================
    // INDEX
    // =====================
    public function index(Request $request)
    {
        $academicYears = AcademicYear::orderByDesc('academic_year_id')->get();

        $classTypes = ClassType::where('status', 1)
            ->orderByRaw("CASE code WHEN 'KH' THEN 1 WHEN 'AR' THEN 2 ELSE 3 END")
            ->get();

        $subjects = Subject::where('status', 1)->get();

        $scores = Score::with([
            'student',
            'subject.classType',
            'academicYear',
        ])
            ->when($request->academic_year_id, function ($q) use ($request) {
                $q->where('academic_year_id', $request->academic_year_id);
            })
            ->when($request->subject_id, function ($q) use ($request) {
                $q->where('subject_id', $request->subject_id);
            })
            ->latest('score_id')
            ->get();

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $scores,
            ]);
        }

        return view('scores.index', compact(
            'scores',
            'academicYears',
            'classTypes',
            'subjects'
        ));
    }

    // =====================
    // CREATE
    // =====================
    public function create()
    {
        $academicYears = AcademicYear::orderByDesc('academic_year_id')->get();

        $classTypes = ClassType::where('status', 1)
            ->orderByRaw("CASE code WHEN 'KH' THEN 1 WHEN 'AR' THEN 2 ELSE 3 END")
            ->get();

        return view('scores.create', compact(
            'academicYears',
            'classTypes'
        ));
    }

    // =====================
    // GET CLASS LEVELS
    // =====================
    public function getClassLevels($classTypeId)
    {
        $levels = ClassLevel::where('status', 1)
            ->whereHas('schoolClasses', function ($query) use ($classTypeId) {
                $query->where('class_type_id', '=', $classTypeId, 'and')
                    ->where('status', '=', 1, 'and');
            })
            ->orderBy('grade_start')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $levels,
        ]);
    }

    // =====================
    // GET SCHOOL CLASSES
    // =====================
    public function getSchoolClasses(Request $request)
    {
        $request->validate([
            'class_type_id' => 'required|exists:class_types,class_type_id',
            'classlevel_id' => 'required|exists:class_levels,classlevel_id',
        ]);

        $classes = SchoolClass::where('class_type_id', '=', $request->class_type_id, 'and')
            ->where('classlevel_id', '=', $request->classlevel_id, 'and')
            ->where('status', '=', 1, 'and')
            ->orderBy('class_name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $classes,
        ]);
    }

    // =====================
    // GET ROOMS
    // =====================
    public function getRooms(Request $request)
    {
        $request->validate([
            'schoolclass_id' => 'required|exists:schoolclass,schoolclass_id',
        ]);

        $rooms = Room::where('schoolclass_id', '=', $request->schoolclass_id, 'and')
            ->where('status', '=', 1, 'and')
            ->orderBy('room_name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $rooms,
        ]);
    }

    // =====================
    // GET SCORE SHEET
    // =====================
    public function getScoreSheet(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,academic_year_id',
            'class_type_id' => 'required|exists:class_types,class_type_id',
            'classlevel_id' => 'required|exists:class_levels,classlevel_id',
            'schoolclass_id' => 'required|exists:schoolclass,schoolclass_id',
            'room_id' => 'required|exists:rooms,room_id',
        ]);

        $class = SchoolClass::where('schoolclass_id', '=', $validated['schoolclass_id'], 'and')
            ->where('class_type_id', '=', $validated['class_type_id'], 'and')
            ->where('classlevel_id', '=', $validated['classlevel_id'], 'and')
            ->firstOrFail();

        $room = Room::where('room_id', '=', $validated['room_id'], 'and')
            ->where('schoolclass_id', '=', $class->schoolclass_id, 'and')
            ->firstOrFail();

        $subjects = Subject::where('class_type_id', '=', $class->class_type_id, 'and')
            ->where('status', '=', 1, 'and')
            ->orderBy('subject_name')
            ->get(['subject_id', 'subject_name']);

        $students = Student::query()
            ->whereHas('studentClasses', function ($query) use ($validated, $room) {
                $query->where('academic_year_id', '=', $validated['academic_year_id'], 'and')
                    ->where('schoolclass_id', '=', $validated['schoolclass_id'], 'and')
                    ->whereHas('studentRoom', function ($roomQuery) use ($room) {
                        $roomQuery->where('room_id', '=', $room->room_id, 'and');
                    });
            })
            ->with([
                'studentClasses' => function ($query) use ($validated) {
                    $query->where('academic_year_id', '=', $validated['academic_year_id'], 'and');
                },
            ])
            ->orderBy('name_kh')
            ->get(['id', 'student_code', 'name_kh', 'name_arab']);

        $studentIds = $students->pluck('id');

        $scores = Score::whereIn('student_id', $studentIds, 'and', false)
            ->where('academic_year_id', '=', $validated['academic_year_id'], 'and')
            ->get()
            ->groupBy('student_id');

        $rows = $students->map(function ($student) use ($scores) {
            $studentScores = $scores->get($student->id, collect());

            return [
                'student_id' => $student->id,
                'student_code' => $student->student_code,
                'name_kh' => $student->name_kh,
                'name_arab' => $student->name_arab,
                'scores' => $studentScores->keyBy('subject_id')
                    ->map(function ($score) {
                        return $score->score;
                    }),
            ];
        });

        return response()->json([
            'success' => true,
            'subjects' => $subjects,
            'students' => $rows,
        ]);
    }

    // =====================
    // BULK STORE SCORES
    // =====================
    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,academic_year_id',
            'class_type_id' => 'required|exists:class_types,class_type_id',
            'schoolclass_id' => 'required|exists:schoolclass,schoolclass_id',
            'room_id' => 'required|exists:rooms,room_id',
            'scores' => 'required|array',
            'scores.*.student_id' => 'required|exists:student,id',
            'scores.*.subjects' => 'required|array',
            'scores.*.subjects.*' => 'nullable|numeric|min:0|max:100',
        ]);

        $class = SchoolClass::where('schoolclass_id', '=', $validated['schoolclass_id'], 'and')
            ->where('class_type_id', '=', $validated['class_type_id'], 'and')
            ->firstOrFail();

        $room = Room::where('room_id', '=', $validated['room_id'], 'and')
            ->where('schoolclass_id', '=', $class->schoolclass_id, 'and')
            ->firstOrFail();

        $studentIds = collect($validated['scores'])->pluck('student_id');

        // Verify that submitted students belong to this class and room.
        $assignedIds = Student::query()
            ->whereIn('id', $studentIds, 'and', false)
            ->whereHas('studentClasses', function ($query) use ($validated, $room) {
                $query->where('academic_year_id', '=', $validated['academic_year_id'], 'and')
                    ->where('schoolclass_id', '=', $validated['schoolclass_id'], 'and')
                    ->whereHas('studentRoom', function ($roomQuery) use ($room) {
                        $roomQuery->where('room_id', '=', $room->room_id, 'and');
                    });
            })
            ->pluck('id');

        if ($assignedIds->count() !== $studentIds->unique()->count()) {
            return response()->json([
                'success' => false,
                'message' => 'Some students are not assigned to this room.',
            ], 422);
        }

        $subjectIds = Subject::where('class_type_id', '=', $class->class_type_id, 'and')
            ->where('status', '=', 1, 'and')
            ->pluck('subject_id');

        DB::transaction(function () use ($validated, $subjectIds) {
            foreach ($validated['scores'] as $studentRow) {
                foreach ($studentRow['subjects'] as $subjectId => $scoreValue) {
                    if ($scoreValue === null || $scoreValue === '') {
                        continue;
                    }

                    if (! $subjectIds->contains((int) $subjectId)) {
                        continue;
                    }

                    Score::updateOrCreate(
                        [
                            'student_id' => $studentRow['student_id'],
                            'subject_id' => $subjectId,
                            'academic_year_id' => $validated['academic_year_id'],
                        ],
                        [
                            'score' => $scoreValue,
                        ]
                    );
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'All student scores saved successfully.',
        ]);
    }

    // =====================
    // GET SUBJECTS
    // =====================
    public function getSubjects($classTypeId)
    {
        $subjects = Subject::where('class_type_id', '=', $classTypeId, 'and')
            ->where('status', '=', 1, 'and')
            ->orderBy('subject_name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $subjects,
        ]);
    }

    // =====================
    // GET STUDENTS
    // =====================
    public function getStudents(Request $request)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,academic_year_id',
            'class_type_id' => 'required|exists:class_types,class_type_id',
        ]);

        $students = Student::query()
            ->whereHas('studentClasses', function ($query) use ($request) {
                $query->where('academic_year_id', '=', $request->academic_year_id, 'and')
                    ->whereHas('schoolClass', function ($classQuery) use ($request) {
                        $classQuery->where('class_type_id', '=', $request->class_type_id, 'and');
                    });
            })
            ->orderBy('name_kh')
            ->get(['id', 'student_code', 'name_kh', 'name_arab']);

        return response()->json([
            'success' => true,
            'data' => $students,
        ]);
    }

    // =====================
    // STORE SINGLE SCORE
    // =====================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:student,id',
            'subject_id' => 'required|exists:subjects,subject_id',
            'academic_year_id' => 'required|exists:academic_years,academic_year_id',
            'score' => 'required|numeric|min:0|max:100',
        ]);

        $subject = Subject::findOrFail($validated['subject_id']);

        $assigned = Student::query()
            ->where('id', '=', $validated['student_id'], 'and')
            ->whereHas('studentClasses', function ($query) use ($validated, $subject) {
                $query->where('academic_year_id', '=', $validated['academic_year_id'], 'and')
                    ->whereHas('schoolClass', function ($q) use ($subject) {
                        $q->where('class_type_id', '=', $subject->class_type_id, 'and');
                    });
            })
            ->exists();

        if (! $assigned) {
            return response()->json([
                'success' => false,
                'message' => 'Student is not assigned to this class.',
            ], 422);
        }

        $score = Score::updateOrCreate(
            [
                'student_id' => $validated['student_id'],
                'subject_id' => $validated['subject_id'],
                'academic_year_id' => $validated['academic_year_id'],
            ],
            [
                'score' => $validated['score'],
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Student score saved successfully.',
            'data' => $score,
        ]);
    }

    // =====================
    // SHOW
    // =====================
    public function show($id)
    {
        return response()->json([
            'success' => true,
            'data' => Score::with([
                'student',
                'subject',
                'academicYear',
            ])->findOrFail($id),
        ]);
    }

    // =====================
    // EDIT
    // =====================
    public function edit($id)
    {
        $score = Score::with([
            'student',
            'subject',
            'academicYear',
        ])->findOrFail($id);

        return view('scores.edit', compact('score'));
    }

    // =====================
    // UPDATE
    // =====================
    public function update(Request $request, $id)
    {
        $score = Score::findOrFail($id);

        $validated = $request->validate([
            'score' => 'required|numeric|min:0|max:100',
        ]);

        $score->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Student score updated successfully.',
            'data' => $score,
        ]);
    }

    // =====================
    // DESTROY
    // =====================
    public function destroy($id)
    {
        Score::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Student score deleted successfully.',
        ]);
    }
}
