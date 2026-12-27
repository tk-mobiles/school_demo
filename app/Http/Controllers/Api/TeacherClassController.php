<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TeacherClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TeacherClassController extends Controller
{
    // ==========================================
    // RELATIONSHIPS
    // ==========================================
    private function teacherClassRelations()
    {
        return [
            'teacher',
            'schoolClass.classType',
            'schoolClass.classLevel',
            'academicYear'
        ];
    }

    // ==========================================
    // GET ALL TEACHER CLASSES
    // ==========================================
    public function apiIndex()
    {
        $data = TeacherClass::with($this->teacherClassRelations())
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'ទាញយកទិន្នន័យបានជោគជ័យ។',
            'data' => $data
        ], 200);
    }

    // ==========================================
    // GET TEACHER CLASS BY ID
    // ==========================================
    public function apiShow($id)
    {
        $data = TeacherClass::with($this->teacherClassRelations())
            ->find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'រកមិនឃើញការចាត់ថ្នាក់គ្រូបង្រៀនទេ។'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'ទាញយកទិន្នន័យបានជោគជ័យ។',
            'data' => $data
        ], 200);
    }

    // ==========================================
    // VALIDATION RULES
    // ==========================================
    private function validateTeacherClass(Request $request)
    {
        return Validator::make($request->all(), [
            'teacher_id' => [
                'required',
                'exists:teachers,id'
            ],
            'schoolclass_id' => [
                'required',
                'exists:schoolclass,schoolclass_id'
            ],
            'academic_year_id' => [
                'required',
                'exists:academic_years,academic_year_id'
            ],
        ], [
            'teacher_id.required' => 'សូមជ្រើសរើសគ្រូបង្រៀន។',
            'teacher_id.exists' => 'គ្រូបង្រៀនមិនមានក្នុងប្រព័ន្ធទេ។',

            'schoolclass_id.required' => 'សូមជ្រើសរើសថ្នាក់រៀន។',
            'schoolclass_id.exists' => 'ថ្នាក់រៀនមិនមានក្នុងប្រព័ន្ធទេ។',

            'academic_year_id.required' => 'សូមជ្រើសរើសឆ្នាំសិក្សា។',
            'academic_year_id.exists' => 'ឆ្នាំសិក្សាមិនមានក្នុងប្រព័ន្ធទេ។',
        ]);
    }

    // ==========================================
    // CHECK DUPLICATE
    // ==========================================
    private function checkTeacherClass(
        $teacherId,
        $schoolClassId,
        $academicYearId,
        $excludeId = null
    ) {
        $query = TeacherClass::where('teacher_id', $teacherId)
            ->where('schoolclass_id', $schoolClassId)
            ->where('academic_year_id', $academicYearId);

        if ($excludeId !== null) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    // ==========================================
    // CREATE TEACHER CLASS
    // ==========================================
    public function store(Request $request)
    {
        $validator = $this->validateTeacherClass($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'ទិន្នន័យមិនត្រឹមត្រូវទេ។',
                'errors' => $validator->errors()
            ], 422);
        }

        if ($this->checkTeacherClass(
            $request->teacher_id,
            $request->schoolclass_id,
            $request->academic_year_id
        )) {
            return response()->json([
                'success' => false,
                'message' => 'គ្រូបង្រៀននេះត្រូវបានចាត់តាំងក្នុងថ្នាក់នេះរួចហើយ។'
            ], 409);
        }

        $data = TeacherClass::create([
            'teacher_id' => $request->teacher_id,
            'schoolclass_id' => $request->schoolclass_id,
            'academic_year_id' => $request->academic_year_id,
        ]);

        $data->load($this->teacherClassRelations());

        return response()->json([
            'success' => true,
            'message' => 'បង្កើតការចាត់ថ្នាក់គ្រូបង្រៀនបានជោគជ័យ។',
            'data' => $data
        ], 201);
    }

    // ==========================================
    // UPDATE TEACHER CLASS
    // ==========================================
    public function update(Request $request, $id)
    {
        $data = TeacherClass::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'រកមិនឃើញការចាត់ថ្នាក់គ្រូបង្រៀនទេ។'
            ], 404);
        }

        $validator = $this->validateTeacherClass($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'ទិន្នន័យមិនត្រឹមត្រូវទេ។',
                'errors' => $validator->errors()
            ], 422);
        }

        if ($this->checkTeacherClass(
            $request->teacher_id,
            $request->schoolclass_id,
            $request->academic_year_id,
            $id
        )) {
            return response()->json([
                'success' => false,
                'message' => 'គ្រូបង្រៀននេះត្រូវបានចាត់តាំងក្នុងថ្នាក់នេះរួចហើយ។'
            ], 409);
        }

        $data->update([
            'teacher_id' => $request->teacher_id,
            'schoolclass_id' => $request->schoolclass_id,
            'academic_year_id' => $request->academic_year_id,
        ]);

        $data->load($this->teacherClassRelations());

        return response()->json([
            'success' => true,
            'message' => 'កែប្រែការចាត់ថ្នាក់គ្រូបង្រៀនបានជោគជ័យ។',
            'data' => $data
        ], 200);
    }

    // ==========================================
    // DELETE TEACHER CLASS
    // ==========================================
    public function destroy($id)
    {
        $data = TeacherClass::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'រកមិនឃើញការចាត់ថ្នាក់គ្រូបង្រៀនទេ។'
            ], 404);
        }

        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'លុបការចាត់ថ្នាក់គ្រូបង្រៀនបានជោគជ័យ។'
        ], 200);
    }
}
