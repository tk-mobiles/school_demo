<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\StudentStay;
use App\Models\StudentType;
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

        return 'STU'.str_pad(
            $nextNumber,
            5,
            '0',
            STR_PAD_LEFT
        );
    }

    // =====================
    // STUDENT LIST PAGE
    // =====================
    public function index(Request $request)
    {
        $search = $request->input('search');

        $students = Student::with([
            'studentType',
            'studentStay',
        ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('student_code', 'like', "%{$search}%")
                        ->orWhere('name_kh', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('students.index', compact(
            'students',
            'search'
        ));
    }

    // =====================
    // API STUDENT LIST
    // =====================
    public function apiIndex()
    {
        $students = Student::with([
            'studentType',
            'studentStay',
            'studentClasses.academicYear',
            'studentClasses.schoolClass.classType',
            'studentClasses.schoolClass.classLevel',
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

        $studentCode = $this->generateStudentCode();

        return view('students.create', compact(
            'studentTypes',
            'studentStays',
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
            'studentClasses.academicYear',
            'studentClasses.schoolClass.classType',
            'studentClasses.schoolClass.classLevel',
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
    // STORE STUDENT
    // =====================
    public function store(Request $request)
    {
        $validated = $request->validate([

            // Student Information
            'name_kh' => 'required|string|max:255',
            'name_arab' => 'nullable|string|max:255',

            'dob' => 'nullable|date',

            'pob_kh' => 'nullable|string|max:255',
            'pob_arab' => 'nullable|string|max:255',

            'phone' => 'nullable|string|max:20',

            'student_type_id' => 'required|exists:student_types,student_type_id',
            'student_stay_id' => 'required|exists:student_stays,student_stay_id',

            'father_name_kh' => 'nullable|string|max:255',
            'father_name_arab' => 'nullable|string|max:255',

            'mother_name_kh' => 'nullable|string|max:255',
            'mother_name_arab' => 'nullable|string|max:255',

            'address_kh' => 'nullable|string',
            'address_arab' => 'nullable|string',

            'enrollment_date' => 'required|date',

            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        ]);

        $imagePath = null;

        try {

            $student = DB::transaction(function () use (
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

                // Create Student
                return Student::create([

                    'student_code' => $studentCode,

                    'name_kh' => $validated['name_kh'],
                    'name_arab' => $validated['name_arab'] ?? null,

                    'dob' => $validated['dob'] ?? null,

                    'pob_kh' => $validated['pob_kh'] ?? null,
                    'pob_arab' => $validated['pob_arab'] ?? null,

                    'phone' => $validated['phone'] ?? null,

                    'enrollment_date' => $validated['enrollment_date'],

                    'student_type_id' => $validated['student_type_id'],
                    'student_stay_id' => $validated['student_stay_id'],

                    'father_name_kh' => $validated['father_name_kh'] ?? null,
                    'father_name_arab' => $validated['father_name_arab'] ?? null,

                    'mother_name_kh' => $validated['mother_name_kh'] ?? null,
                    'mother_name_arab' => $validated['mother_name_arab'] ?? null,

                    'address_kh' => $validated['address_kh'] ?? null,
                    'address_arab' => $validated['address_arab'] ?? null,

                    'image' => $imagePath,
                    'status' => true,

                ]);

            }, 5);

            return response()->json([
                'message' => 'Student registered successfully',
                'data' => $student->load([
                    'studentType',
                    'studentStay',
                ]),
            ], 201);

        } catch (\Throwable $e) {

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

            'pob_kh' => 'nullable|string|max:255',
            'pob_arab' => 'nullable|string|max:255',

            'phone' => 'nullable|string|max:20',

            'student_type_id' => 'required|exists:student_types,student_type_id',
            'student_stay_id' => 'required|exists:student_stays,student_stay_id',

            'father_name_kh' => 'nullable|string|max:255',
            'father_name_arab' => 'nullable|string|max:255',

            'mother_name_kh' => 'nullable|string|max:255',
            'mother_name_arab' => 'nullable|string|max:255',

            'address_kh' => 'nullable|string',
            'address_arab' => 'nullable|string',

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
                    'studentStay',
                    'studentClasses.academicYear',
                    'studentClasses.schoolClass.classType',
                    'studentClasses.schoolClass.classLevel',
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

        // 1. Check Payment Records
        $hasPayment = DB::table('payment')
            ->join(
                'student_fees',
                'payment.student_fee_id',
                '=',
                'student_fees.student_fee_id'
            )
            ->where('student_fees.student_id', $student->id)
            ->exists();

        if ($hasPayment) {

            return response()->json([
                'success' => false,
                'message' => 'Cannot delete this student because payment records already exist.',
            ], 409);
        }

        // 2. Check Student Class Assignments
        if ($student->studentClasses()->exists()) {

            return response()->json([
                'success' => false,
                'message' => 'Cannot delete this student because class assignments exist.',
            ], 409);
        }

        // 3. Soft Delete Student
        $student->delete();

        // Keep image so it can be used if student is restored

        return response()->json([
            'success' => true,
            'message' => 'Student deleted successfully.',
        ]);
    }

    // =====================
    // SHOW STUDENT
    // =====================
    public function show(Request $request, $id)
    {
        // Get Student Information
        $student = Student::with([
            'studentType',
            'studentStay',
        ])->findOrFail($id);

        // Get Academic Years
        $academicYears = AcademicYear::orderByDesc('academic_year_id')
            ->get();

        // Default: Latest Academic Year
        $selectedAcademicYearId = $request->query('academic_year_id')
            ?? $academicYears->first()?->academic_year_id;

        // Get Student Classroom Information
        $studentClasses = $student->studentClasses()
            ->with([
                'academicYear',
                'schoolClass.classType',
                'schoolClass.classLevel',
            ])
            ->when($selectedAcademicYearId, function ($query) use ($selectedAcademicYearId) {
                $query->where('academic_year_id', $selectedAcademicYearId);
            })
            ->get();

        return view('students.show', compact(
            'student',
            'academicYears',
            'studentClasses',
            'selectedAcademicYearId'
        ));
    }
}
