<?php

namespace App\Http\Controllers;

use App\Models\ClassLevel;
use App\Models\ClassType;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SchoolClassController extends Controller
{
    // =========================
    // INDEX
    // =========================

    public function index(Request $request)
    {
        // Get active class types
        $classTypes = ClassType::where('status', 1)
            ->orderByRaw("
                CASE
                    WHEN code = 'KH' THEN 1
                    WHEN code = 'AR' THEN 2
                    ELSE 3
                END
          ")
            ->get();

        // Default Class KH
        $classTypeCode = $request->input('class_type', 'KH');

        // Check selected class type
        $selectedType = $classTypes->firstWhere('code', $classTypeCode);

        // If selected type does not exist, use KH
        if (! $selectedType) {
            $selectedType = $classTypes->firstWhere('code', 'KH');
            $classTypeCode = $selectedType?->code;
        }

        // Query school classes
        $query = SchoolClass::with([
            'classType',
            'classLevel',
        ]);

        // Filter by class type code
        if ($classTypeCode) {
            $query->whereHas('classType', function ($q) use ($classTypeCode) {
                $q->where('code', $classTypeCode)
                    ->where('status', 1);
            });
        } else {
            // No available class type
            $query->whereRaw('1 = 0');
        }

        // Search class name
        if ($request->filled('search')) {
            $query->where(
                'class_name',
                'like',
                '%'.$request->search.'%'
            );
        }

        // Pagination
        $schoolClasses = $query
            ->orderByDesc('schoolclass_id')
            ->paginate(10)
            ->withQueryString();

        return view('schoolclass.index', compact(
            'schoolClasses',
            'classTypes',
            'classTypeCode'
        ));
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        $classTypes = ClassType::orderBy('class_type_id')->get();

        $classLevels = ClassLevel::orderBy('classlevel_id')->get();

        return view('schoolclass.create', compact(
            'classTypes',
            'classLevels'
        ));
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $schoolClass = SchoolClass::findOrFail($id);

        $classTypes = ClassType::orderBy('class_type_id')->get();

        $classLevels = ClassLevel::orderBy('classlevel_id')->get();

        return view('schoolclass.edit', compact(
            'schoolClass',
            'classTypes',
            'classLevels'
        ));
    }

    // =========================
    // API INDEX
    // =========================
    public function apiIndex()
    {
        $schoolClasses = SchoolClass::with([
            'classType',
            'classLevel',
        ])
            ->orderByDesc('schoolclass_id')
            ->get();

        return response()->json($schoolClasses);
    }

    // =========================
    // API SHOW
    // =========================
    public function apiShow($id)
    {
        $schoolClass = SchoolClass::with([
            'classType',
            'classLevel',
        ])->findOrFail($id);

        return response()->json($schoolClass);
    }

    // =========================
    // VALIDATION
    // =========================
    private function validationRules(): array
    {
        return [
            'class_name' => 'required|string|max:100',

            'class_type_id' => 'required|exists:class_types,class_type_id',

            'classlevel_id' => 'required|exists:class_levels,classlevel_id',

            'status' => 'required|boolean',
        ];
    }

    private function validationMessages(): array
    {
        return [
            'class_name.required' => 'សូមបញ្ចូលឈ្មោះថ្នាក់។',

            'class_type_id.required' => 'សូមជ្រើសរើសប្រភេទថ្នាក់។',
            'class_type_id.exists' => 'ប្រភេទថ្នាក់មិនត្រឹមត្រូវទេ។',

            'classlevel_id.required' => 'សូមជ្រើសរើសកម្រិតថ្នាក់។',
            'classlevel_id.exists' => 'កម្រិតថ្នាក់មិនត្រឹមត្រូវទេ។',

            'status.required' => 'សូមជ្រើសរើសស្ថានភាព។',
        ];
    }

    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        $schoolClass = SchoolClass::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'បន្ថែមថ្នាក់រៀនបានជោគជ័យ។',
            'data' => $schoolClass,
        ], 201);
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $schoolClass = SchoolClass::findOrFail($id);

        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        $schoolClass->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'កែប្រែថ្នាក់រៀនបានជោគជ័យ។',
            'data' => $schoolClass->fresh(),
        ]);
    }

    // =========================
    // DESTROY
    // =========================
    public function destroy($id)
    {
        $schoolClass = SchoolClass::findOrFail($id);

        // Prevent deletion when students are assigned to this class.
        if (
            Schema::hasTable('student_classes') &&
            DB::table('student_classes')
                ->where('schoolclass_id', $schoolClass->schoolclass_id)
                ->exists()
        ) {
            return response()->json([
                'success' => false,
                'message' => 'មិនអាចលុបថ្នាក់នេះបានទេ ព្រោះមានសិស្សកំពុងសិក្សា។',
            ], 422);
        }

        $schoolClass->delete();

        return response()->json([
            'success' => true,
            'message' => 'លុបថ្នាក់រៀនបានជោគជ័យ។',
        ]);
    }
}
