<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentType;
use App\Models\StudentStay;
use App\Models\AcademicYear;
use App\Models\Enrollment;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    // =====================
    // GENERATE STUDENT CODE
    // =====================
    private function generateStudentCode()
    {
        $lastStudent = Student::withTrashed()
            ->where('student_code', 'like', 'STU%')
            ->orderByRaw(
                'CAST(SUBSTRING(student_code, 4) AS UNSIGNED) DESC'
            )
            ->first();

        $nextNumber = $lastStudent
            ? ((int) substr($lastStudent->student_code, 3)) + 1
            : 1;

        return 'STU' . str_pad(
            $nextNumber,
            5,
            '0',
            STR_PAD_LEFT
        );
    }


    // =====================
    // STUDENT LIST PAGE
    // =====================
    public function index()
    {
        $students = Student::with([
            'studentType',
            'studentStay',
            'enrollments'
        ])->get();

        return view('students.index', compact('students'));
    }


    // =====================
    // API STUDENT LIST
    // =====================
    public function apiIndex()
    {
        $students = Student::with([
            'studentType',
            'studentStay',
            'enrollments'
        ])->get();

        return response()->json($students);
    }


    // =====================
    // CREATE FORM
    // =====================
    public function create()
    {
        $studentTypes = StudentType::all();
        $studentStays = StudentStay::all();
        $academicYears = AcademicYear::all();

        $studentCode = $this->generateStudentCode();

        return view('students.create', compact(
            'studentTypes',
            'studentStays',
            'academicYears',
            'studentCode'
        ));
    }


    // =====================
    // EDIT FORM
    // =====================
    public function edit($id)
    {
        $student = Student::with([
            'studentType',
            'studentStay',
            'enrollments'
        ])->findOrFail($id);

        $studentTypes = StudentType::all();
        $studentStays = StudentStay::all();

        return view('students.edit', compact(
            'student',
            'studentTypes',
            'studentStays'
        ));
    }


    // =====================
    // STORE STUDENT + ENROLLMENT
    // =====================
    public function store(Request $request)
    {
        $validated = $request->validate([

            // Student Information
            'name_kh' => 'required|string|max:255',
            'name_arab' => 'nullable|string|max:255',
            'dob' => 'nullable|date',
            'pob' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',

            'student_type_id' => 'required|exists:student_types,student_type_id',
            'student_stay_id' => 'required|exists:student_stays,student_stay_id',

            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',

            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            // Enrollment Information
            'academic_year_id' => 'required|exists:academic_years,academic_year_id',
            'enrollment_date' => 'required|date',
            'enrollment_status' => 'required|in:Pending,Active',
        ]);

        $imagePath = null;

        try {

            $result = DB::transaction(function () use (
                $request,
                $validated,
                &$imagePath
            ) {

                // Generate Student Code
                $studentCode = $this->generateStudentCode();

                // Upload Image
                if ($request->hasFile('image')) {
                    $imagePath = $request->file('image')
                        ->store('students', 'public');
                }

                // 1. Create Student
                $student = Student::create([

                    'student_code' => $studentCode,

                    'name_kh' => $validated['name_kh'],
                    'name_arab' => $validated['name_arab'] ?? null,
                    'dob' => $validated['dob'] ?? null,
                    'pob' => $validated['pob'] ?? null,
                    'phone' => $validated['phone'] ?? null,

                    'student_type_id' => $validated['student_type_id'],
                    'student_stay_id' => $validated['student_stay_id'],

                    'father_name' => $validated['father_name'] ?? null,
                    'mother_name' => $validated['mother_name'] ?? null,
                    'address' => $validated['address'] ?? null,

                    'image' => $imagePath,
                    'status' => true,
                ]);

                // 2. Create Enrollment
                $enrollment = Enrollment::create([

                    'stu_id' => $student->id,

                    'academic_year_id' => $validated['academic_year_id'],

                    'enrollment_date' => $validated['enrollment_date'],

                    'status' => $validated['enrollment_status'],
                ]);

                return [
                    'student' => $student,
                    'enrollment' => $enrollment,
                ];

            }, 5);

            return response()->json([
                'message' => 'Student and Enrollment created successfully',
                'data' => $result,
            ], 201);

        } catch (\Throwable $e) {

            // Delete uploaded image if transaction fails
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            report($e);

            return response()->json([
                'message' => 'Student registration failed. Please try again.',
            ], 500);
        }
    }


    // =====================
    // UPDATE STUDENT
    // =====================
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([

            // Student Information
            'name_kh' => 'required|string|max:255',
            'name_arab' => 'nullable|string|max:255',
            'dob' => 'nullable|date',
            'pob' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',

            'student_type_id' => 'required|exists:student_types,student_type_id',
            'student_stay_id' => 'required|exists:student_stays,student_stay_id',

            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',

            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'status' => 'required|boolean',
        ]);

        $oldImage = $student->image;
        $newImage = null;

        try {

            DB::transaction(function () use (
                $request,
                $student,
                $validated,
                &$newImage
            ) {

                // Upload New Image
                if ($request->hasFile('image')) {

                    $newImage = $request->file('image')
                        ->store('students', 'public');

                    $validated['image'] = $newImage;
                }

                // Update Student
                $student->update($validated);

            });

            // Delete Old Image After Successful Update
            if ($newImage && $oldImage) {
                Storage::disk('public')->delete($oldImage);
            }

            return response()->json([
                'message' => 'Updated successfully',
                'data' => $student->fresh([
                    'studentType',
                    'studentStay'
                ]),
            ]);

        } catch (\Throwable $e) {

            // Delete New Image If Update Fails
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            report($e);

            return response()->json([
                'message' => 'Student update failed. Please try again.',
            ], 500);
        }
    }


    // =====================
    // DELETE STUDENT
    // =====================
    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        // Prevent deleting student with enrollment
        if ($student->enrollments()->exists()) {

            return response()->json([
                'message' => 'Cannot delete student because enrollment exists.',
            ], 409);

        }

        $image = $student->image;

        // Soft Delete Student
        $student->delete();

        // Delete Image After Successful Delete
        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return response()->json([
            'message' => 'Deleted successfully',
        ]);
    }


    // =====================
    // SHOW STUDENT
    // =====================
    public function show($id)
    {
        $student = Student::with([
            'studentType',
            'studentStay',
            'enrollments'
        ])->findOrFail($id);

        return response()->json($student);
    }
}