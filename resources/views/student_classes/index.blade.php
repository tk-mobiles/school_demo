@extends('layouts.app')

@section('title', 'ការចាត់ថ្នាក់សិស្ស')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-people-fill text-primary me-2"></i>
                ការចាត់ថ្នាក់សិស្ស
            </h3>

            <p class="text-muted mb-0">
                គ្រប់គ្រងការចាត់សិស្សចូលថ្នាក់តាមឆ្នាំសិក្សា
            </p>
        </div>

        {{-- BULK ASSIGNMENT --}}
        <a href="{{ route('studentclass.bulkCreate', [
            'class_type' => $classTypeCode,
            'academic_year_id' => $selectedAcademicYearId,
            'schoolclass_id' => $selectedSchoolClassId
        ]) }}" class="btn btn-primary">

            <i class="bi bi-people-fill me-1"></i>
            ចាត់សិស្សច្រើននាក់

        </a>

    </div>


    {{-- CLASS TYPE BUTTONS --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <div class="d-flex flex-wrap gap-2">

                @foreach ($classTypes as $classType)

                <a href="{{ route('studentclass.index', [
                        'class_type' => $classType->code,
                        'academic_year_id' => $selectedAcademicYearId
                    ]) }}" class="btn {{ $classTypeCode == $classType->code ? 'btn-primary' : 'btn-outline-primary' }}">

                    <i class="bi bi-book me-1"></i>
                    {{ $classType->name }}

                </a>

                @endforeach

            </div>

        </div>

    </div>


    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">

            <h5 class="fw-bold mb-0">
                <i class="bi bi-funnel me-2"></i>
                ស្វែងរក និងច្រោះទិន្នន័យ
            </h5>

        </div>

        <div class="card-body">

            <form id="studentClassFilterForm" method="GET" action="{{ route('studentclass.index') }}">

                <input type="hidden" name="class_type" value="{{ $classTypeCode }}">

                <div class="row g-3">

                    {{-- SEARCH --}}
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            ស្វែងរកសិស្ស
                        </label>

                        <input type="text" id="studentClassSearch" name="search" class="form-control" value="{{ request('search') }}" placeholder="លេខកូដ ឬឈ្មោះសិស្ស...">

                    </div>


                    {{-- ACADEMIC YEAR --}}
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            ឆ្នាំសិក្សា
                        </label>

                        <select name="academic_year_id" id="academicYearFilter" class="form-select" required>

                            @foreach ($academicYears as $year)

                            <option value="{{ $year->academic_year_id }}" {{ (string) $selectedAcademicYearId === (string) $year->academic_year_id ? 'selected' : '' }}>

                                {{ $year->year_name }}

                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- SCHOOL CLASS --}}
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            ថ្នាក់រៀន
                        </label>

                        <select name="schoolclass_id" id="schoolClassFilter" class="form-select" required>

                            @foreach ($schoolClasses as $class)

                            <option value="{{ $class->schoolclass_id }}" {{ (string) $selectedSchoolClassId === (string) $class->schoolclass_id ? 'selected' : '' }}>

                                {{ $class->class_name }}

                                - {{ optional($class->classLevel)->level_name_kh
                                            ?? optional($class->classLevel)->level_name
                                            ?? '' }}

                            </option>

                            @endforeach

                        </select>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- STUDENT CLASS TABLE --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="fw-bold mb-0">
                <i class="bi bi-table me-2"></i>
                បញ្ជីសិស្សដែលបានចាត់ថ្នាក់
            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th class="text-center" width="60">ល.រ</th>
                            <th>លេខកូដសិស្ស</th>
                            <th>ឈ្មោះសិស្ស</th>
                            <th>ថ្នាក់រៀន</th>
                            <th>ប្រភេទថ្នាក់</th>
                            <th>កម្រិតថ្នាក់</th>
                            <th>ឆ្នាំសិក្សា</th>
                            <th class="text-center" width="120">សកម្មភាព</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($studentClasses as $key => $studentClass)

                        <tr>

                            <td class="text-center">
                                {{ $studentClasses->firstItem() + $key }}
                            </td>

                            <td>
                                {{ $studentClass->student->student_code ?? '-' }}
                            </td>

                            <td>
                                {{ $studentClass->student->name_kh ?? '-' }}
                            </td>

                            <td>
                                {{ $studentClass->schoolClass->class_name ?? '-' }}
                            </td>

                            <td>
                                {{ $studentClass->schoolClass->classType->name ?? '-' }}
                            </td>

                            <td>
                                {{ $studentClass->schoolClass->classLevel->level_name_kh
                                            ?? $studentClass->schoolClass->classLevel->level_name
                                            ?? '-' }}
                            </td>

                            <td>
                                {{ $studentClass->academicYear->year_name ?? '-' }}
                            </td>

                            <td class="text-center">

                                <div class="d-flex justify-content-center gap-1">

                                    {{-- EDIT --}}
                                    <a href="{{ route('studentclass.edit', [
                                            'id' => $studentClass->student_class_id,
                                            'class_type' => $classTypeCode
                                        ]) }}" class="btn btn-sm btn-outline-primary" title="កែប្រែ">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    {{-- DELETE --}}
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-student-class" data-id="{{ $studentClass->student_class_id }}" title="លុប">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                មិនទាន់មានទិន្នន័យការចាត់ថ្នាក់សិស្សក្នុងថ្នាក់នេះទេ។
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="d-flex justify-content-end mt-3">

                {{ $studentClasses->withQueryString()->links() }}

            </div>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script src="{{ asset('js/api/studentclass_api.js') }}"></script>
<script src="{{ asset('js/cud/studentclass_cud.js') }}"></script>

<script>
    $(document).ready(function() {

        let searchTimer = null;


        // ==========================================
        // AUTO SEARCH
        // ==========================================

        $('#studentClassSearch').on('input', function() {

            clearTimeout(searchTimer);

            searchTimer = setTimeout(function() {
                $('#studentClassFilterForm').trigger('submit');
            }, 500);

        });


        // ==========================================
        // FILTER ACADEMIC YEAR
        // ==========================================

        $('#academicYearFilter').on('change', function() {

            $('#studentClassFilterForm').trigger('submit');

        });


        // ==========================================
        // FILTER SCHOOL CLASS
        // ==========================================

        $('#schoolClassFilter').on('change', function() {

            $('#studentClassFilterForm').trigger('submit');

        });


        // ==========================================
        // DELETE STUDENT CLASS
        // ==========================================

        $(document).on('click', '.btn-delete-student-class', function() {

            const id = $(this).data('id');

            removeStudentClass(id);

        });

    });

</script>

@endpush
