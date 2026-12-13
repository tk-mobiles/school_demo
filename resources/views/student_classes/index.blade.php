@extends('layouts.app')

@section('title', 'Student Class List')

@section('content')

<div class="container-fluid py-4">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">
            បញ្ជីសិស្សតាមថ្នាក់
        </h3>

        <a href="{{ route('studentclass.bulkCreate', [
            'class_type' => $classTypeCode,
            'academic_year_id' => $selectedAcademicYearId,
            'schoolclass_id' => $selectedSchoolClassId
        ]) }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>
            ចាត់សិស្សចូលថ្នាក់
        </a>
    </div>


    {{-- CLASS TYPE BUTTONS --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <div class="d-flex flex-wrap gap-2">

                @foreach($classTypes as $type)

                <a href="{{ route('studentclass.index', [
                        'class_type' => $type->code,
                        'academic_year_id' => $selectedAcademicYearId
                    ]) }}" class="btn {{ $classTypeCode === $type->code ? 'btn-primary' : 'btn-outline-primary' }}">

                    {{ $type->name }}

                </a>

                @endforeach

            </div>

        </div>
    </div>


    {{-- FILTERS --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <form id="studentClassFilterForm" method="GET" action="{{ route('studentclass.index') }}">

                <input type="hidden" name="class_type" value="{{ $classTypeCode }}">

                <div class="row g-3">

                    {{-- SEARCH --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            ស្វែងរកសិស្ស
                        </label>

                        <input type="text" id="studentClassSearch" class="form-control" placeholder="ស្វែងរកតាមលេខកូដ ឬឈ្មោះ..." autocomplete="off">

                    </div>


                    {{-- ACADEMIC YEAR --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            ឆ្នាំសិក្សា
                        </label>

                        <select name="academic_year_id" id="academic_year_id" class="form-select">

                            @foreach($academicYears as $year)

                            <option value="{{ $year->academic_year_id }}" {{ (string)$selectedAcademicYearId === (string)$year->academic_year_id ? 'selected' : '' }}>

                                {{ $year->year_name }}

                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- SCHOOL CLASS --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            ថ្នាក់រៀន
                        </label>

                        <select name="schoolclass_id" id="schoolclass_id" class="form-select">

                            <option value="">
                                ថ្នាក់ទាំងអស់
                            </option>

                            @foreach($schoolClasses as $class)

                            <option value="{{ $class->schoolclass_id }}" {{ (string)$selectedSchoolClassId === (string)$class->schoolclass_id ? 'selected' : '' }}>

                                {{ $class->class_name }}
                                -
                                {{ $class->classLevel->level_name_kh ?? $class->classLevel->level_name ?? '' }}

                            </option>

                            @endforeach

                        </select>

                    </div>

                </div>

            </form>

        </div>
    </div>


    {{-- STUDENT TABLE --}}
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle text-nowrap" id="studentClassTable" style="width: max-content; min-width: 100%;">

                    <thead class="table-primary">

                        <tr>
                            <th>ល.រ</th>
                            <th>លេខកូដសិស្ស</th>
                            <th>ឈ្មោះខ្មែរ</th>
                            <th>ឈ្មោះអារ៉ាប់</th>
                            <th>ថ្នាក់រៀន</th>
                            <th>ប្រភេទថ្នាក់</th>
                            <th>ឆ្នាំសិក្សា</th>
                            <th class="text-center">សកម្មភាព</th>
                        </tr>

                    </thead>


                    <tbody id="studentClassTableBody">

                        @forelse($studentClasses as $item)

                        <tr class="student-class-row" data-code="{{ $item->student->student_code ?? '' }}" data-kh="{{ $item->student->name_kh ?? '' }}" data-ar="{{ $item->student->name_arab ?? '' }}">

                            {{-- NUMBER --}}
                            <td>
                                {{ $studentClasses->firstItem() + $loop->index }}
                            </td>


                            {{-- STUDENT CODE --}}
                            <td>
                                {{ $item->student->student_code ?? '-' }}
                            </td>


                            {{-- KHMER NAME --}}
                            <td>
                                {{ $item->student->name_kh ?? '-' }}
                            </td>


                            {{-- ARABIC NAME --}}
                            <td dir="rtl" class="text-end">
                                {{ $item->student->name_arab ?? '-' }}
                            </td>


                            {{-- SCHOOL CLASS --}}
                            <td>
                                {{ $item->schoolClass->class_name ?? '-' }}
                            </td>


                            {{-- CLASS TYPE --}}
                            <td>
                                {{ $item->schoolClass->classType->name ?? '-' }}
                            </td>


                            {{-- ACADEMIC YEAR --}}
                            <td>
                                {{ $item->academicYear->year_name ?? '-' }}
                            </td>


                            {{-- ACTIONS --}}
                            <td>
                                <div class="d-flex justify-content-center gap-1">

                                    <a href="{{ route('studentclass.edit', $item->student_class_id) }}" class="btn btn-warning btn-sm" title="Edit">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeStudentClass({{ $item->student_class_id }})" title="Delete">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </div>
                            </td>

                        </tr>

                        @empty

                        <tr id="emptyStudentClassRow">
                            <td colspan="8" class="text-center text-muted py-3">

                                មិនមានទិន្នន័យសិស្សទេ។

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- NO SEARCH RESULT --}}
            <div id="noStudentClassResult" class="text-center text-muted py-3" style="display: none;">

                <i class="bi bi-search fs-4 d-block mb-2"></i>

                រកមិនឃើញទិន្នន័យសិស្សទេ។

            </div>


            {{-- PAGINATION --}}
            <div id="studentClassPagination" class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-3">

                <div class="text-muted">

                    Showing
                    {{ $studentClasses->firstItem() ?? 0 }}

                    to
                    {{ $studentClasses->lastItem() ?? 0 }}

                    of
                    {{ $studentClasses->total() }}

                    students

                </div>

                <div>
                    {{ $studentClasses->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </div>
    </div>

</div>

@endsection


{{-- =========================
    JAVASCRIPT
========================= --}}
@push('scripts')

<script src="{{ asset('js/api/studentclass_api.js') }}"></script>
<script src="{{ asset('js/cud/studentclass_cud.js') }}"></script>

<script>
    $(document).ready(function() {

        // =========================
        // LIVE SEARCH - NO RELOAD
        // =========================

        function filterStudentClasses() {

            let search = $('#studentClassSearch')
                .val()
                .toLowerCase()
                .trim();

            let visibleCount = 0;

            $('#studentClassTableBody .student-class-row').each(function() {

                let row = $(this);

                let studentCode = String(row.data('code') || '')
                    .toLowerCase();

                let khmerName = String(row.data('kh') || '')
                    .toLowerCase();

                let arabicName = String(row.data('ar') || '')
                    .toLowerCase();

                let matchSearch =
                    studentCode.includes(search) ||
                    khmerName.includes(search) ||
                    arabicName.includes(search);

                row.toggle(matchSearch);

                if (matchSearch) {
                    visibleCount++;
                }

            });


            let hasSearch = search !== '';

            // Hide pagination while searching
            $('#studentClassPagination').toggle(!hasSearch);

            // Show no result message
            $('#noStudentClassResult').toggle(
                hasSearch && visibleCount === 0
            );

        }


        // Search while typing
        $('#studentClassSearch').on('input', filterStudentClasses);


        // =========================
        // FILTER BY ACADEMIC YEAR
        // =========================

        $('#academic_year_id').on('change', function() {

            $('#studentClassFilterForm').trigger('submit');

        });


        // =========================
        // FILTER BY SCHOOL CLASS
        // =========================

        $('#schoolclass_id').on('change', function() {

            $('#studentClassFilterForm').trigger('submit');

        });


    });

</script>

@endpush
