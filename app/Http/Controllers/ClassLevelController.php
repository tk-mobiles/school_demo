<?php

namespace App\Http\Controllers;

use App\Models\ClassLevel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassLevelController extends Controller
{
    // =====================
    // CLASS LEVEL LIST
    // =====================
    public function index()
    {
        $classLevels = ClassLevel::latest('classlevel_id')
            ->paginate(10);

        return view('class_levels.index', compact('classLevels'));
    }

    // =====================
    // CREATE FORM
    // =====================
    public function create()
    {
        return view('class_levels.create');
    }

    // =====================
    // EDIT FORM
    // =====================
    public function edit($id)
    {
        $classLevel = ClassLevel::findOrFail($id);

        return view('class_levels.edit', compact('classLevel'));
    }

    // =====================
    // API LIST
    // =====================
    public function apiIndex()
    {
        $classLevels = ClassLevel::latest('classlevel_id')->get();

        return response()->json($classLevels);
    }

    // =====================
    // API SHOW
    // =====================
    public function apiShow($id)
    {
        $classLevel = ClassLevel::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $classLevel,
        ]);
    }

    // =====================
    // VALIDATION RULES
    // =====================
    private function validationRules($id = null): array
    {
        return [
            'level_name_kh' => [
                'required',
                'string',
                'max:100',
                Rule::unique('class_levels', 'level_name_kh')
                    ->ignore($id, 'classlevel_id'),
            ],

            'level_name_arab' => [
                'nullable',
                'string',
                'max:100',
            ],

            'grade_start' => [
                'required',
                'integer',
                'min:0',
                'max:12',
            ],

            'grade_end' => [
                'required',
                'integer',
                'min:0',
                'max:12',
                'gte:grade_start',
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
    private function validationMessages(): array
    {
        return [
            'level_name_kh.required' => 'សូមបញ្ចូលឈ្មោះកម្រិតថ្នាក់ជាភាសាខ្មែរ។',
            'level_name_kh.unique' => 'ឈ្មោះកម្រិតថ្នាក់នេះមានរួចហើយ។',
            'level_name_kh.max' => 'ឈ្មោះកម្រិតថ្នាក់វែងពេក។',

            'level_name_arab.max' => 'ឈ្មោះកម្រិតថ្នាក់អារ៉ាប់វែងពេក។',

            'grade_start.required' => 'សូមបញ្ចូលលេខថ្នាក់ចាប់ផ្ដើម។',
            'grade_start.integer' => 'លេខថ្នាក់ចាប់ផ្ដើមត្រូវតែជាចំនួនគត់។',
            'grade_start.min' => 'លេខថ្នាក់ចាប់ផ្ដើមតូចបំផុតគឺ 0។',
            'grade_start.max' => 'លេខថ្នាក់មិនអាចលើសពី 12 បានទេ។',

            'grade_end.required' => 'សូមបញ្ចូលលេខថ្នាក់បញ្ចប់។',
            'grade_end.integer' => 'លេខថ្នាក់បញ្ចប់ត្រូវតែជាចំនួនគត់។',
            'grade_end.min' => 'លេខថ្នាក់បញ្ចប់តូចបំផុតគឺ 0។',
            'grade_end.max' => 'លេខថ្នាក់មិនអាចលើសពី 12 បានទេ។',
            'grade_end.gte' => 'លេខថ្នាក់បញ្ចប់ត្រូវធំជាង ឬស្មើលេខថ្នាក់ចាប់ផ្ដើម។',

            'status.required' => 'សូមជ្រើសរើសស្ថានភាព។',
            'status.boolean' => 'ស្ថានភាពមិនត្រឹមត្រូវទេ។',
        ];
    }

    // =====================
    // STORE
    // =====================
    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        $validated['level_name'] = $validated['level_name_kh'];

        $classLevel = ClassLevel::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'បន្ថែមកម្រិតថ្នាក់បានជោគជ័យ។',
            'data' => $classLevel,
        ], 201);
    }

    // =====================
    // UPDATE
    // =====================
    public function update(Request $request, $id)
    {
        $classLevel = ClassLevel::findOrFail($id);

        $validated = $request->validate(
            $this->validationRules($id),
            $this->validationMessages()
        );

        $validated['level_name'] = $validated['level_name_kh'];

        $classLevel->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'កែប្រែកម្រិតថ្នាក់បានជោគជ័យ។',
            'data' => $classLevel->fresh(),
        ]);
    }

    // =====================
    // DELETE
    // =====================

    public function destroy($id)
    {
        $classLevel = ClassLevel::findOrFail($id);

        if ($classLevel->schoolClasses()->exists()) {
            return response()->json([
                'message' => 'មិនអាចលុបកម្រិតថ្នាក់នេះបានទេ ព្រោះមានថ្នាក់កំពុងប្រើប្រាស់។',
            ], 422);
        }

        $classLevel->delete();

        return response()->json([
            'message' => 'លុបកម្រិតថ្នាក់បានជោគជ័យ។',
        ]);
    }
}
