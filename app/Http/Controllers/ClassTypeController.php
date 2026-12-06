<?php

namespace App\Http\Controllers;

use App\Models\ClassType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ClassTypeController extends Controller
{
    // Display list
    public function index()
    {
        $classTypes = ClassType::orderBy('class_type_id', 'desc')
            ->paginate(10);

        return view('class_types.index', compact('classTypes'));
    }

    // Create page
    public function create()
    {
        return view('class_types.create');
    }

    // Edit page
    public function edit($id)
    {
        $classType = ClassType::findOrFail($id);

        return view('class_types.edit', compact('classType'));
    }

    // API: Get all
    public function apiIndex()
    {
        $classTypes = ClassType::orderBy('class_type_id', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $classTypes,
        ]);
    }

    // API: Get one
    public function apiShow($id)
    {
        $classType = ClassType::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $classType,
        ]);
    }

    // Validation
    private function validationRules($id = null)
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('class_types', 'name')
                    ->ignore($id, 'class_type_id'),
            ],
            'status' => 'required|boolean',
        ];
    }

    private function validationMessages()
    {
        return [
            'name.required' => 'សូមបញ្ចូលឈ្មោះប្រភេទថ្នាក់។',
            'name.unique' => 'ឈ្មោះប្រភេទថ្នាក់នេះមានរួចហើយ។',
            'name.max' => 'ឈ្មោះប្រភេទថ្នាក់មិនអាចលើស 100 តួអក្សរបានទេ។',
            'status.required' => 'សូមជ្រើសរើសស្ថានភាព។',
        ];
    }

    // Store
    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        $classType = ClassType::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'បង្កើតប្រភេទថ្នាក់បានជោគជ័យ។',
            'data' => $classType,
        ], 201);
    }

    // Update
    public function update(Request $request, $id)
    {
        $classType = ClassType::findOrFail($id);

        $validated = $request->validate(
            $this->validationRules($id),
            $this->validationMessages()
        );

        $classType->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'កែប្រែប្រភេទថ្នាក់បានជោគជ័យ។',
            'data' => $classType->fresh(),
        ]);
    }

    // Delete

    // Delete
    public function destroy($id)
    {
        $classType = ClassType::findOrFail($id);

        // Prevent deletion if a schoolclass is using this class type
        $isUsed = DB::table('schoolclass')
            ->where('class_type_id', $classType->class_type_id)
            ->exists();

        if ($isUsed) {
            return response()->json([
                'success' => false,
                'message' => 'មិនអាចលុបប្រភេទថ្នាក់នេះបានទេ ព្រោះមានថ្នាក់កំពុងប្រើប្រាស់។',
            ], 422);
        }

        $classType->delete();

        return response()->json([
            'success' => true,
            'message' => 'លុបប្រភេទថ្នាក់បានជោគជ័យ។',
        ]);
    }
}
