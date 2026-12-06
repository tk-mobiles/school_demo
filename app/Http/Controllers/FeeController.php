<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\Fee;
use App\Models\StudentStay;
use App\Models\StudentType;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    // =====================
    // FEE LIST
    // =====================
    public function index()
    {
        $fees = Fee::with([
            'academicYear',
            'studentType',
            'studentStay',
            'classLevel',
        ])
            ->latest('fee_id')
            ->paginate(10);

        return view('fees.index', compact('fees'));
    }

    // =====================
    // CREATE FEE FORM
    // =====================
    public function create()
    {
        $academicYears = AcademicYear::all();
        $studentTypes = StudentType::all();
        $studentStays = StudentStay::all();
        $classLevels = ClassLevel::all();

        return view('fees.create', compact(
            'academicYears',
            'studentTypes',
            'studentStays',
            'classLevels'
        ));
    }

    // =====================
    // EDIT FEE FORM
    // =====================
    public function edit($id)
    {
        $fee = Fee::findOrFail($id);

        $academicYears = AcademicYear::all();
        $studentTypes = StudentType::all();
        $studentStays = StudentStay::all();
        $classLevels = ClassLevel::all();

        return view('fees.edit', compact(
            'fee',
            'academicYears',
            'studentTypes',
            'studentStays',
            'classLevels'
        ));
    }

    // =====================
    // API FEE LIST
    // =====================
    public function apiIndex()
    {
        $fees = Fee::with([
            'academicYear',
            'studentType',
            'studentStay',
            'classLevel',
        ])
            ->latest('fee_id')
            ->get();

        return response()->json($fees);
    }

    // =====================
    // API SHOW ONE FEE
    // =====================
    public function apiShow($id)
    {
        $fee = Fee::with([
            'academicYear',
            'studentType',
            'studentStay',
            'classLevel',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $fee,
        ]);
    }

    // =====================
    // VALIDATION RULES
    // =====================
    private function feeValidationRules(): array
    {
        return [
            'academic_year_id' => [
                'required',
                'integer',
                'exists:academic_years,academic_year_id',
            ],

            'student_type_id' => [
                'required',
                'integer',
                'exists:student_types,student_type_id',
            ],

            'student_stay_id' => [
                'required',
                'integer',
                'exists:student_stays,student_stay_id',
            ],

            'classlevel_id' => [
                'required',
                'integer',
                'exists:class_levels,classlevel_id',
            ],

            'amount' => [
                'required',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ];
    }

    // =====================
    // VALIDATION MESSAGES
    // =====================
    private function feeValidationMessages(): array
    {
        return [
            'academic_year_id.required' => 'សូមជ្រើសរើសឆ្នាំសិក្សា។',
            'academic_year_id.exists' => 'ឆ្នាំសិក្សាមិនត្រឹមត្រូវទេ។',

            'student_type_id.required' => 'សូមជ្រើសរើសប្រភេទសិស្ស។',
            'student_type_id.exists' => 'ប្រភេទសិស្សមិនត្រឹមត្រូវទេ។',

            'student_stay_id.required' => 'សូមជ្រើសរើសការស្នាក់នៅ។',
            'student_stay_id.exists' => 'ការស្នាក់នៅមិនត្រឹមត្រូវទេ។',

            'classlevel_id.required' => 'សូមជ្រើសរើសកម្រិតថ្នាក់។',
            'classlevel_id.exists' => 'កម្រិតថ្នាក់មិនត្រឹមត្រូវទេ។',

            'amount.required' => 'សូមបញ្ចូលតម្លៃសិក្សា។',
            'amount.numeric' => 'តម្លៃសិក្សាត្រូវតែជាលេខ។',
            'amount.min' => 'តម្លៃសិក្សាមិនអាចតិចជាងសូន្យបានទេ.',
            'amount.max' => 'តម្លៃសិក្សាខ្ពស់ពេក។',

            'status.required' => 'សូមជ្រើសរើសស្ថានភាព។',
            'status.boolean' => 'ស្ថានភាពមិនត្រឹមត្រូវទេ។',
        ];
    }

    // =====================
    // CHECK DUPLICATE FEE
    // =====================
    private function feeExists(array $data, $ignoreId = null): bool
    {
        $query = Fee::where('academic_year_id', $data['academic_year_id'])
            ->where('student_type_id', $data['student_type_id'])
            ->where('student_stay_id', $data['student_stay_id'])
            ->where('classlevel_id', $data['classlevel_id']);

        if ($ignoreId !== null) {
            $query->where('fee_id', '!=', $ignoreId);
        }

        return $query->exists();
    }

    // =====================
    // STORE FEE
    // =====================
    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->feeValidationRules(),
            $this->feeValidationMessages()
        );

        // Check duplicate fee combination
        if ($this->feeExists($validated)) {
            return response()->json([
                'success' => false,
                'message' => 'ថ្លៃសិក្សាសម្រាប់ជម្រើសនេះមានរួចហើយ។',
            ], 422);
        }

        $fee = Fee::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'បន្ថែមថ្លៃសិក្សាបានជោគជ័យ។',
            'data' => $fee,
        ], 201);
    }

    // =====================
    // UPDATE FEE
    // =====================
    public function update(Request $request, $id)
    {
        $fee = Fee::findOrFail($id);

        $validated = $request->validate(
            $this->feeValidationRules(),
            $this->feeValidationMessages()
        );

        // Check duplicate except current fee
        if ($this->feeExists($validated, $id)) {
            return response()->json([
                'success' => false,
                'message' => 'ថ្លៃសិក្សាសម្រាប់ជម្រើសនេះមានរួចហើយ។',
            ], 422);
        }

        $fee->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'កែប្រែថ្លៃសិក្សាបានជោគជ័យ។',
            'data' => $fee->fresh(),
        ]);
    }

    // =====================
    // DELETE FEE
    // =====================
    public function destroy($id)
    {
        $fee = Fee::findOrFail($id);

        // Prevent deletion if fee is already assigned to students
        if ($fee->studentFees()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'មិនអាចលុបថ្លៃសិក្សានេះបានទេ ព្រោះមានសិស្សបានភ្ជាប់ជាមួយរួចហើយ។',
            ], 409);
        }

        $fee->delete();

        return response()->json([
            'success' => true,
            'message' => 'លុបថ្លៃសិក្សាបានជោគជ័យ។',
        ]);
    }
}
