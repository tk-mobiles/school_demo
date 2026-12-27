
@extends('layouts.app')

@section('title', 'ចាត់គ្រូបង្រៀនចូលថ្នាក់ជាក្រុម')

@section('content')

<div class="container-fluid bulk-page py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-people-fill text-primary me-2"></i>
                ចាត់គ្រូបង្រៀនចូលថ្នាក់ជាក្រុម
            </h3>
            <p class="text-muted mb-0">
                ជ្រើសរើសគ្រូបង្រៀនដើម្បីចាត់ចូលថ្នាក់តាមឆ្នាំសិក្សា
            </p>
        </div>

        <a href="{{ route('teacherclass.index', [
            'class_type' => $classTypeCode,
            'academic_year_id' => $selectedAcademicYearId,
            'schoolclass_id' => $selectedSchoolClassId
        ]) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            ត្រឡប់ក្រោយ
        </a>
    </div>

    {{-- FILTER FORM --}}
    <form action="{{ route('teacherclass.bulkCreate') }}"
          method="GET"
          id="bulkFilterForm">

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

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ប្រភេទថ្នាក់</label>
                        <input type="text"
                               class="form-control bg-light"
                               value="{{ $classTypeCode ?: 'មិនបានកំណត់' }}"
                               readonly>
                    </div>

                    <div class="col-md-4">
                        <label for="academic_year_id" class="form-label fw-semibold">
                            ឆ្នាំសិក្សា
                        </label>

                        <select name="academic_year_id"
                                id="academic_year_id"
                                class="form-select"
                                required>

                            @foreach($academicYears as $year)
                                <option value="{{ $year->academic_year_id }}"
                                    {{ (string)$selectedAcademicYearId === (string)$year->academic_year_id ? 'selected' : '' }}>
                                    {{ $year->year_name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="schoolclass_id" class="form-label fw-semibold">
                            ថ្នាក់រៀន
                        </label>

                        <select name="schoolclass_id"
                                id="schoolclass_id"
                                class="form-select"
                                required>

                            @foreach($schoolClasses as $schoolClass)
                                <option value="{{ $schoolClass->schoolclass_id }}"
                                    {{ (string)$selectedSchoolClassId === (string)$schoolClass->schoolclass_id ? 'selected' : '' }}>
                                    {{ $schoolClass->class_name }}

                                    @if($schoolClass->classLevel)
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
    <form id="bulkTeacherForm"
          action="{{ route('teacherclass.bulkStore') }}"
          method="POST">

        @csrf

        <input type="hidden" name="class_type" value="{{ $classTypeCode }}">
        <input type="hidden" name="academic_year_id" value="{{ $selectedAcademicYearId }}">
        <input type="hidden" name="schoolclass_id" value="{{ $selectedSchoolClassId }}">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div>
                        <h5 class="fw-bold mb-1">
                            <i class="bi bi-person-lines-fill me-2"></i>
                            បញ្ជីគ្រូបង្រៀន
                        </h5>
                        <small class="text-muted">
                            ជ្រើសរើសគ្រូដែលមិនទាន់បានចាត់ចូលថ្នាក់នេះ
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
                                {{ $teachers->count() - $assignedTeacherIds->count() }}
                            </span>
                        </span>

                        <span class="badge bg-secondary fs-6">
                            បានចាត់រួច:
                            <span id="assignedCount">
                                {{ $assignedTeacherIds->count() }}
                            </span>
                        </span>
                    </div>

                </div>
            </div>

            <div class="card-body">

                {{-- SEARCH --}}
                <div class="row g-3 mb-3">

                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-search"></i>
                            </span>

                            <input type="text"
                                   id="teacherSearch"
                                   class="form-control"
                                   placeholder="ស្វែងរកតាមលេខកូដ ឬឈ្មោះគ្រូ...">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex justify-content-md-end gap-2">
                            <button type="button"
                                    id="selectAllBtn"
                                    class="btn btn-outline-primary">
                                <i class="bi bi-check2-square me-1"></i>
                                ជ្រើសរើសទាំងអស់
                            </button>

                            <button type="button"
                                    id="unselectAllBtn"
                                    class="btn btn-outline-secondary">
                                <i class="bi bi-square me-1"></i>
                                ដោះជ្រើសទាំងអស់
                            </button>
                        </div>
                    </div>

                </div>

                {{-- TEACHER LIST --}}
                <div id="teacherList" class="teacher-list">

                    @php
                        $sortedTeachers = $teachers
                            ->sortBy(function($teacher) use ($assignedTeacherIds) {
                                return $assignedTeacherIds->contains($teacher->id) ? 1 : 0;
                            })
                            ->values();
                    @endphp

                    @forelse($sortedTeachers as $teacher)

                        @php
                            $isAssigned = $assignedTeacherIds->contains($teacher->id);
                        @endphp

                        <div class="teacher-item {{ $isAssigned ? 'already-assigned' : '' }}"
                             data-search="{{ strtolower(
                                ($teacher->teacher_code ?? $teacher->id) . ' ' .
                                ($teacher->name_kh ?? '') . ' ' .
                                ($teacher->name_arab ?? '')
                             ) }}">

                            <label class="teacher-card">

                                <div class="teacher-checkbox">
                                    <input type="checkbox"
                                           class="form-check-input teacher-checkbox-input"
                                           name="teacher_ids[]"
                                           value="{{ $teacher->id }}"
                                           {{ $isAssigned ? 'disabled' : '' }}>
                                </div>

                                <div class="teacher-information">
                                    <div class="teacher-name">
                                        {{ $teacher->name_kh ?? '-' }}
                                    </div>

                                    <div class="teacher-meta">
                                        <span>
                                            <i class="bi bi-person-badge me-1"></i>
                                            {{ $teacher->teacher_code ?? $teacher->id }}
                                        </span>

                                        @if($teacher->name_arab)
                                            <span class="ms-2">
                                                {{ $teacher->name_arab }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="teacher-status">
                                    @if($isAssigned)
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-check-circle me-1"></i>
                                            បានចាត់រួច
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
                            មិនទាន់មានទិន្នន័យគ្រូបង្រៀនទេ។
                        </div>

                    @endforelse

                </div>

                <div id="noSearchResult"
                     class="text-center text-muted py-5 d-none">
                    <i class="bi bi-search display-5 d-block mb-2"></i>
                    មិនមានគ្រូបង្រៀនដែលត្រូវនឹងការស្វែងរកទេ។
                </div>

                {{-- FOOTER --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4 pt-3 border-top">

                    <div class="text-muted small">
                        <i class="bi bi-info-circle me-1"></i>
                        គ្រូដែលបានចាត់ក្នុងថ្នាក់ និងឆ្នាំសិក្សានេះ
                        មិនអាចជ្រើសរើសម្ដងទៀតបានទេ។
                    </div>

                    <button type="submit"
                            id="btnBulkAssign"
                            class="btn btn-primary px-4">

                        <i class="bi bi-person-plus-fill me-1"></i>
                        ចាត់គ្រូបង្រៀនដែលបានជ្រើសរើស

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

.teacher-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.teacher-item {
    width: 100%;
}

.teacher-card {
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

.teacher-card:hover {
    border-color: #4e73df;
    background: #f8faff;
}

.teacher-checkbox {
    display: flex;
    align-items: center;
    justify-content: center;
}

.teacher-checkbox-input {
    width: 19px;
    height: 19px;
    cursor: pointer;
}

.teacher-information {
    flex: 1;
    min-width: 0;
}

.teacher-name {
    font-weight: 600;
    font-size: 15px;
    color: #343a40;
    margin-bottom: 4px;
}

.teacher-meta {
    font-size: 13px;
    color: #6c757d;
}

.teacher-status {
    white-space: nowrap;
}

.teacher-item.selected .teacher-card {
    border-color: #4e73df;
    background: #f0f4ff;
}

.teacher-item.already-assigned .teacher-card {
    background: #f8f9fa;
    cursor: not-allowed;
    opacity: .75;
}

@media (max-width: 576px) {
    .teacher-card {
        padding: 12px;
        gap: 10px;
    }

    .teacher-status .badge {
        font-size: 10px;
    }

    .teacher-name {
        font-size: 14px;
    }

    .teacher-meta {
        font-size: 11px;
    }
}
</style>
@endpush

@push('scripts')

<script src="{{ asset('js/api/teacherclass_api.js') }}"></script>
<script src="{{ asset('js/cud/teacherclass_cud.js') }}"></script>

<script>
$(document).ready(function () {

    function updateSelectedCount() {

        let selectedCount = $(
            '#teacherList input[name="teacher_ids[]"]:checked:not(:disabled)'
        ).length;

        $('#selectedCount').text(selectedCount);

        $('.teacher-item').each(function () {
            let checkbox = $(this).find('input[name="teacher_ids[]"]');

            $(this).toggleClass('selected', checkbox.is(':checked'));
        });
    }

    // FILTER CHANGE
    $('#academic_year_id, #schoolclass_id').on('change', function () {
        $('#bulkFilterForm').trigger('submit');
    });

    // CHECKBOX CHANGE
    $('#teacherList').on('change', 'input[name="teacher_ids[]"]', function () {
        updateSelectedCount();
    });

    // SELECT ALL VISIBLE
    $('#selectAllBtn').on('click', function () {
        $('#teacherList .teacher-item:visible')
            .find('input[name="teacher_ids[]"]:enabled')
            .prop('checked', true);

        updateSelectedCount();
    });

    // UNSELECT ALL
    $('#unselectAllBtn').on('click', function () {
        $('#teacherList input[name="teacher_ids[]"]:enabled')
            .prop('checked', false);

        updateSelectedCount();
    });

    // SEARCH
    $('#teacherSearch').on('input', function () {

        let searchValue = $.trim($(this).val()).toLowerCase();
        let visibleCount = 0;

        $('.teacher-item').each(function () {

            let searchText = $(this).attr('data-search') || '';
            let matched = searchText.indexOf(searchValue) !== -1;

            $(this).toggle(matched);

            if (matched) visibleCount++;
        });

        $('#noSearchResult').toggleClass(
            'd-none',
            visibleCount > 0 || $('.teacher-item').length === 0
        );
    });

    updateSelectedCount();

});
</script>

@endpush
