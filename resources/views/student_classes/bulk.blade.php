@extends('layouts.app')

@section('title', 'ចាត់ថ្នាក់សិស្សជាក្រុម')

@section('content')

<div class="container-fluid bulk-page py-4">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-people-fill text-primary me-2"></i>
                ចាត់ថ្នាក់សិស្សជាក្រុម
            </h3>

            <p class="text-muted mb-0">
                ជ្រើសរើសសិស្សដើម្បីចាត់ចូលថ្នាក់តាមឆ្នាំសិក្សា
            </p>
        </div>

        <a href="{{ route('studentclass.index', [
            'class_type' => $classTypeCode,
            'academic_year_id' => $selectedAcademicYearId,
            'schoolclass_id' => $selectedSchoolClassId
        ]) }}" class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            ត្រឡប់ក្រោយ

        </a>

    </div>


    {{-- FILTER FORM --}}
    <form action="{{ route('studentclass.bulkCreate') }}" method="GET" id="bulkFilterForm">

        <input type="hidden" name="class_type" value="{{ $classTypeCode }}">

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-funnel me-2"></i>
                    ព័ត៌មានការចាត់ថ្នាក់
                </h5>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    {{-- CLASS TYPE --}}
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            ប្រភេទថ្នាក់
                        </label>

                        <input type="text" class="form-control bg-light" value="{{ $classTypes->firstWhere('code', $classTypeCode)?->name ?? $classTypeCode }}" readonly>

                    </div>


                    {{-- ACADEMIC YEAR --}}
                    <div class="col-md-4">

                        <label for="academic_year_id" class="form-label fw-semibold">
                            ឆ្នាំសិក្សា
                        </label>

                        <select name="academic_year_id" id="academic_year_id" class="form-select" required>

                            @foreach ($academicYears as $year)

                            <option value="{{ $year->academic_year_id }}" {{ (string) $selectedAcademicYearId === (string) $year->academic_year_id ? 'selected' : '' }}>

                                {{ $year->year_name }}

                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- SCHOOL CLASS --}}
                    <div class="col-md-4">

                        <label for="schoolclass_id" class="form-label fw-semibold">
                            ថ្នាក់រៀន
                        </label>

                        <select name="schoolclass_id" id="schoolclass_id" class="form-select" required>

                            @foreach ($schoolClasses as $schoolClass)

                            <option value="{{ $schoolClass->schoolclass_id }}" {{ (string) $selectedSchoolClassId === (string) $schoolClass->schoolclass_id ? 'selected' : '' }}>

                                {{ $schoolClass->class_name }}

                                @if ($schoolClass->classLevel)
                                - {{ $schoolClass->classLevel->level_name_kh
                                            ?? $schoolClass->classLevel->level_name
                                            ?? '' }}
                                @endif

                            </option>

                            @endforeach

                        </select>

                    </div>

                </div>

            </div>

        </div>

    </form>


    {{-- BULK FORM --}}
    <form id="bulkStudentForm" action="{{ route('studentclass.bulkStore') }}" method="POST">

        @csrf

        <input type="hidden" name="class_type" value="{{ $classTypeCode }}">

        <input type="hidden" name="academic_year_id" value="{{ $selectedAcademicYearId }}">

        <input type="hidden" name="schoolclass_id" value="{{ $selectedSchoolClassId }}">


        {{-- STUDENT LIST CARD --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div>
                        <h5 class="fw-bold mb-1">
                            <i class="bi bi-person-lines-fill me-2"></i>
                            បញ្ជីសិស្ស
                        </h5>

                        <small class="text-muted">
                            ជ្រើសរើសសិស្សដែលមិនទាន់បានចាត់ថ្នាក់
                        </small>
                    </div>

                    <div class="d-flex flex-wrap gap-2">

                        <span class="badge bg-primary fs-6">
                            បានជ្រើសរើស:
                            <span id="selectedCount">0</span>
                        </span>

                        <span class="badge bg-success fs-6">
                            មិនទាន់ចាត់ថ្នាក់:
                            <span id="unassignedCount">
                                {{ $students->count() - $assignedStudentIds->count() }}
                            </span>
                        </span>

                        <span class="badge bg-secondary fs-6">
                            បានចាត់ថ្នាក់រួច:
                            <span id="assignedCount">
                                {{ $assignedStudentIds->count() }}
                            </span>
                        </span>

                    </div>

                </div>

            </div>


            <div class="card-body">

                {{-- SEARCH AND ACTIONS --}}
                <div class="row g-3 mb-3">

                    <div class="col-md-6">

                        <div class="input-group">

                            <span class="input-group-text bg-white">
                                <i class="bi bi-search"></i>
                            </span>

                            <input type="text" id="studentSearch" class="form-control" placeholder="ស្វែងរកតាមលេខកូដ ឬឈ្មោះសិស្ស...">

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="d-flex justify-content-md-end gap-2">

                            <button type="button" id="selectAllBtn" class="btn btn-outline-primary">

                                <i class="bi bi-check2-square me-1"></i>
                                ជ្រើសរើសទាំងអស់

                            </button>

                            <button type="button" id="unselectAllBtn" class="btn btn-outline-secondary">

                                <i class="bi bi-square me-1"></i>
                                ដោះជ្រើសទាំងអស់

                            </button>

                        </div>

                    </div>

                </div>


                {{-- STUDENT LIST --}}
                <div id="studentList" class="student-list">

                    @php
                    $sortedStudents = $students
                    ->sortBy(function ($student) use ($assignedStudentIds) {
                    return $assignedStudentIds->contains($student->id) ? 1 : 0;
                    })
                    ->values();
                    @endphp

                    @forelse ($sortedStudents as $student)

                    @php
                    $isAssigned = $assignedStudentIds->contains($student->id);
                    @endphp

                    <div class="student-item {{ $isAssigned ? 'already-assigned' : '' }}" data-search="{{ strtolower(
                                ($student->student_code ?? '') . ' ' .
                                ($student->name_kh ?? '') . ' ' .
                                ($student->name_arab ?? '')
                             ) }}">

                        <label class="student-card">

                            <div class="student-checkbox">

                                <input type="checkbox" class="form-check-input student-checkbox-input" name="student_ids[]" value="{{ $student->id }}" {{ $isAssigned ? 'disabled' : '' }}>

                            </div>


                            <div class="student-information">

                                <div class="student-name">
                                    {{ $student->name_kh ?? '-' }}
                                </div>

                                <div class="student-meta">

                                    <span>
                                        <i class="bi bi-person-badge me-1"></i>
                                        {{ $student->student_code ?? '-' }}
                                    </span>

                                    @if ($student->name_arab)
                                    <span class="ms-2">
                                        {{ $student->name_arab }}
                                    </span>
                                    @endif

                                </div>

                            </div>


                            <div class="student-status">

                                @if ($isAssigned)

                                <span class="badge bg-secondary">
                                    <i class="bi bi-check-circle me-1"></i>
                                    បានចាត់ថ្នាក់រួច
                                </span>

                                @else

                                <span class="badge bg-success">
                                    មិនទាន់ចាត់ថ្នាក់
                                </span>

                                @endif

                            </div>

                        </label>

                    </div>

                    @empty

                    <div class="text-center text-muted py-5">
                        <i class="bi bi-people display-4 d-block mb-3"></i>
                        មិនទាន់មានទិន្នន័យសិស្សទេ។
                    </div>

                    @endforelse

                </div>


                {{-- NO SEARCH RESULT --}}
                <div id="noSearchResult" class="text-center text-muted py-5 d-none">

                    <i class="bi bi-search display-5 d-block mb-2"></i>
                    មិនមានសិស្សដែលត្រូវនឹងការស្វែងរកទេ។

                </div>


                {{-- FOOTER --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4 pt-3 border-top">

                    <div class="text-muted small">
                        <i class="bi bi-info-circle me-1"></i>
                        សិស្សដែលបានចាត់ថ្នាក់រួចក្នុងប្រភេទថ្នាក់ និងឆ្នាំសិក្សានេះ
                        មិនអាចជ្រើសរើសម្ដងទៀតបានទេ។
                    </div>

                    <button type="submit" id="btnBulkAssign" class="btn btn-primary px-4">

                        <i class="bi bi-person-plus-fill me-1"></i>
                        ចាត់ថ្នាក់សិស្សដែលបានជ្រើសរើស

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection


@push('styles')

<style>
    .bulk-page {
        min-height: 100vh;
    }

    .student-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .student-item {
        width: 100%;
    }

    .student-card {
        display: flex;
        align-items: center;
        gap: 15px;
        width: 100%;
        padding: 14px 16px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #fff;
        cursor: pointer;
        transition: all .2s ease;
        margin-bottom: 0;
    }

    .student-card:hover {
        border-color: #4e73df;
        background: #f8faff;
    }

    .student-checkbox {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .student-checkbox-input {
        width: 19px;
        height: 19px;
        cursor: pointer;
    }

    .student-information {
        flex: 1;
        min-width: 0;
    }

    .student-name {
        font-weight: 600;
        font-size: 15px;
        color: #343a40;
        margin-bottom: 4px;
    }

    .student-meta {
        font-size: 13px;
        color: #6c757d;
    }

    .student-status {
        white-space: nowrap;
    }

    .student-item.selected .student-card {
        border-color: #4e73df;
        background: #f0f4ff;
    }

    .student-item.already-assigned .student-card {
        background: #f8f9fa;
        cursor: not-allowed;
        opacity: .75;
    }

    .student-item.already-assigned .student-checkbox-input {
        cursor: not-allowed;
    }

    @media (max-width: 576px) {

        .student-card {
            padding: 12px;
            gap: 10px;
        }

        .student-status .badge {
            font-size: 10px;
        }

        .student-name {
            font-size: 14px;
        }

        .student-meta {
            font-size: 11px;
        }

    }

</style>

@endpush


@push('scripts')

<script src="{{ asset('js/api/studentclass_api.js') }}"></script>
<script src="{{ asset('js/cud/studentclass_cud.js') }}"></script>

<script>
    $(document).ready(function() {

        // ==========================================
        // UPDATE SELECTED COUNT
        // ==========================================

        function updateSelectedCount() {

            var selectedCount = $(
                '#studentList input[name="student_ids[]"]:checked:not(:disabled)'
            ).length;

            $('#selectedCount').text(selectedCount);

            $('.student-item').each(function() {

                var checkbox = $(this).find(
                    'input[name="student_ids[]"]'
                );

                $(this).toggleClass(
                    'selected'
                    , checkbox.is(':checked')
                );

            });

        }


        // ==========================================
        // UPDATE FILTER FORM
        // ==========================================

        $('#academic_year_id, #schoolclass_id').on('change', function() {

            $('#bulkFilterForm').trigger('submit');

        });


        // ==========================================
        // CHECKBOX CHANGE
        // ==========================================

        $('#studentList').on(
            'change'
            , 'input[name="student_ids[]"]'
            , function() {

                updateSelectedCount();

            }
        );


        // ==========================================
        // SELECT ALL VISIBLE STUDENTS
        // ==========================================

        $('#selectAllBtn').on('click', function() {

            $('#studentList .student-item:visible')
                .find('input[name="student_ids[]"]:enabled')
                .prop('checked', true);

            updateSelectedCount();

        });


        // ==========================================
        // UNSELECT ALL STUDENTS
        // ==========================================

        $('#unselectAllBtn').on('click', function() {

            $('#studentList input[name="student_ids[]"]:enabled')
                .prop('checked', false);

            updateSelectedCount();

        });


        // ==========================================
        // LIVE SEARCH
        // ==========================================

        $('#studentSearch').on('input', function() {

            var searchValue = $.trim($(this).val()).toLowerCase();

            var visibleCount = 0;

            $('.student-item').each(function() {

                var searchText = $(this).attr('data-search') || '';

                var matched = searchText.indexOf(searchValue) !== -1;

                $(this).toggle(matched);

                if (matched) {
                    visibleCount++;
                }

            });

            $('#noSearchResult').toggleClass(
                'd-none'
                , visibleCount > 0 || $('.student-item').length === 0
            );

        });


        // ==========================================
        // INITIALIZE
        // ==========================================

        updateSelectedCount();

    });

</script>

@endpush
