@extends('layouts.app')

@section('title', 'ចាត់សិស្សច្រើនចូលថ្នាក់')

@push('styles')
<style>
    .bulk-page {
        color: #344767;
    }

    .bulk-page .page-title {
        font-weight: 700;
        color: #344767;
    }

    .bulk-page .page-subtitle {
        color: #8392a5;
        font-size: 14px;
    }

    .bulk-page .form-card,
    .bulk-page .student-card {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
    }

    .bulk-page .form-label {
        font-weight: 600;
        color: #344767;
        font-size: 14px;
    }

    .bulk-page .form-control,
    .bulk-page .form-select {
        min-height: 42px;
        border-radius: 8px;
        font-size: 14px;
    }

    .bulk-page .student-list {
        max-height: 520px;
        overflow-y: auto;
    }

    .bulk-page .student-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border-bottom: 1px solid #edf0f5;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .bulk-page .student-item:last-child {
        border-bottom: 0;
    }

    .bulk-page .student-item:hover {
        background: #f8faff;
    }

    .bulk-page .student-item.selected {
        background: #f0f5ff;
    }

    .bulk-page .student-checkbox {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        cursor: pointer;
    }

    .bulk-page .student-photo {
        width: 45px;
        height: 55px;
        object-fit: contain;
        border-radius: 6px;
        border: 1px solid #e5e7eb;
        background: #fff;
        flex-shrink: 0;
    }

    .bulk-page .student-info {
        min-width: 0;
        flex: 1;
    }

    .bulk-page .student-name {
        font-size: 14px;
        font-weight: 600;
        color: #344767;
        overflow-wrap: anywhere;
    }

    .bulk-page .student-code {
        color: #8392a5;
        font-size: 12px;
    }

    .bulk-page .selected-count {
        background: #e8f0ff;
        color: #2563eb;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .bulk-page .student-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .bulk-page .empty-students {
        padding: 45px 15px;
        text-align: center;
        color: #8392a5;
    }

    .bulk-page .empty-students i {
        font-size: 40px;
    }

    .bulk-page .required {
        color: #dc3545;
    }

    @media (max-width: 768px) {
        .bulk-page .page-header {
            align-items: flex-start !important;
            flex-direction: column;
            gap: 12px;
        }

        .bulk-page .page-header .btn {
            width: 100%;
        }

        .bulk-page .student-list {
            max-height: 450px;
        }
    }

</style>
@endpush


@section('content')

<div class="container-fluid py-4 bulk-page">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 page-header">

        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-people-fill text-primary me-2"></i>
                ចាត់សិស្សច្រើនចូលថ្នាក់
            </h3>

            <p class="page-subtitle mb-0">
                ជ្រើសរើសសិស្សច្រើននាក់ ដើម្បីចាត់ចូល
                {{ $classTypeCode === 'KH' ? 'ថ្នាក់ខ្មែរ' : 'ថ្នាក់អារ៉ាប់' }}
                ក្នុងពេលតែមួយ។
            </p>
        </div>

        <a href="{{ route('studentclass.index', [
            'class_type' => $classTypeCode,
            'academic_year_id' => $selectedAcademicYearId
        ]) }}" class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            ត្រឡប់ក្រោយ

        </a>

    </div>


    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-bold mb-2">
            សូមពិនិត្យព័ត៌មានខាងក្រោម៖
        </div>

        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif


    {{-- BULK FORM --}}
    <form action="{{ route('studentclass.bulkStore') }}" method="POST" id="bulkStudentForm">

        @csrf

        {{-- CLASS TYPE --}}
        <input type="hidden" name="class_type" value="{{ $classTypeCode }}">


        {{-- CLASS AND ACADEMIC YEAR --}}
        <div class="card form-card mb-4">

            <div class="card-header bg-white border-0 pt-4 px-4">

                <h5 class="fw-bold mb-1">
                    <i class="bi bi-gear-fill text-primary me-2"></i>
                    ព័ត៌មានការចាត់ថ្នាក់
                </h5>

                <small class="text-muted">
                    ជ្រើសរើសឆ្នាំសិក្សា និងថ្នាក់ដែលត្រូវចាត់សិស្សចូល
                </small>

            </div>


            <div class="card-body px-4 pb-4">

                <div class="row g-3">

                    {{-- ACADEMIC YEAR --}}
                    <div class="col-lg-6 col-md-6">

                        <label for="academicYear" class="form-label">
                            <i class="bi bi-calendar3 me-1 text-primary"></i>
                            ឆ្នាំសិក្សា
                            <span class="required">*</span>
                        </label>

                        <select name="academic_year_id" id="academicYear" class="form-select" required>

                            <option value="">
                                -- ជ្រើសរើសឆ្នាំសិក្សា --
                            </option>

                            @foreach($academicYears as $year)

                            <option value="{{ $year->academic_year_id }}" {{ old('academic_year_id', $selectedAcademicYearId) == $year->academic_year_id ? 'selected' : '' }}>
                                {{ $year->year_name }}

                                @if($year->status == 1)
                                (ឆ្នាំសកម្ម)
                                @endif

                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- SCHOOL CLASS --}}
                    <div class="col-lg-6 col-md-6">

                        <label for="schoolClass" class="form-label">

                            <i class="bi bi-book-fill me-1 text-primary"></i>

                            {{ $classTypeCode === 'KH' ? 'ថ្នាក់ខ្មែរ' : 'ថ្នាក់អារ៉ាប់' }}

                            <span class="required">*</span>

                        </label>

                        <select name="schoolclass_id" id="schoolClass" class="form-select" required>

                            <option value="">
                                -- ជ្រើសរើសថ្នាក់ --
                            </option>

                            @foreach($schoolClasses as $class)

                            <option value="{{ $class->schoolclass_id }}" {{ old('schoolclass_id') == $class->schoolclass_id ? 'selected' : '' }}>

                                {{ $class->class_name }}

                                @if($class->classLevel)
                                -
                                {{ $class->classLevel->level_name_kh
                                            ?? $class->classLevel->level_name
                                            ?? '' }}
                                @endif

                            </option>

                            @endforeach

                        </select>

                        @if($schoolClasses->isEmpty())

                        <small class="text-danger d-block mt-2">
                            មិនមានថ្នាក់សកម្មសម្រាប់ប្រភេទនេះទេ។
                        </small>

                        @endif

                    </div>

                </div>

            </div>

        </div>


        {{-- STUDENT SELECTION --}}
        <div class="card student-card">

            {{-- STUDENT HEADER --}}
            <div class="card-header bg-white border-0 pt-4 px-4">

                <div class="student-toolbar">

                    <div>

                        <h5 class="fw-bold mb-1">
                            <i class="bi bi-person-check-fill text-primary me-2"></i>
                            ជ្រើសរើសសិស្ស
                        </h5>

                        <small class="text-muted">
                            ជ្រើសរើសសិស្សម្នាក់ ឬច្រើននាក់
                        </small>

                    </div>

                    <span class="selected-count">

                        បានជ្រើសរើស
                        <span id="selectedCount">0</span>
                        នាក់

                    </span>

                </div>

            </div>


            {{-- SEARCH AND SELECT ALL --}}
            <div class="card-body px-4 pb-3">

                <div class="row g-3 align-items-center">

                    <div class="col-md-7">

                        <div class="input-group">

                            <span class="input-group-text bg-white">
                                <i class="bi bi-search text-muted"></i>
                            </span>

                            <input type="text" id="studentSearch" class="form-control" placeholder="ស្វែងរកតាមលេខកូដ ឬឈ្មោះសិស្ស...">

                        </div>

                    </div>


                    <div class="col-md-5">

                        <div class="d-flex gap-2">

                            <button type="button" id="selectAllBtn" class="btn btn-outline-primary btn-sm">

                                <i class="bi bi-check-all me-1"></i>
                                ជ្រើសរើសទាំងអស់

                            </button>

                            <button type="button" id="unselectAllBtn" class="btn btn-outline-secondary btn-sm">

                                <i class="bi bi-x-circle me-1"></i>
                                ដកជម្រើសទាំងអស់

                            </button>

                        </div>

                    </div>

                </div>

            </div>


            {{-- STUDENT LIST --}}
            <div class="student-list" id="studentList">

                @forelse($students as $student)

                <label class="student-item" data-search="{{ strtolower(
                            ($student->student_code ?? '') . ' ' .
                            ($student->name_kh ?? '') . ' ' .
                            ($student->name_arab ?? '')
                        ) }}">


                    <input type="checkbox" class="form-check-input student-checkbox" name="student_ids[]" value="{{ $student->id }}" {{ in_array($student->id, old('student_ids', [])) ? 'checked' : '' }}>

                    {{-- STUDENT PHOTO --}}
                    <img src="{{ $student->image
                                ? \Illuminate\Support\Facades\Storage::url($student->image)
                                : asset('images/student_default.png') }}" alt="Student" class="student-photo" onerror="this.onerror=null;this.src='{{ asset('images/student_default.png') }}';">


                    {{-- STUDENT INFORMATION --}}
                    <div class="student-info">

                        <div class="student-name">
                            {{ $student->name_kh ?? '-' }}
                        </div>

                        @if(!empty($student->name_arab))

                        <div class="text-muted small">
                            {{ $student->name_arab }}
                        </div>

                        @endif

                        <div class="student-code">
                            {{ $student->student_code ?? '-' }}
                        </div>

                    </div>

                    <i class="bi bi-person-check text-primary"></i>

                </label>

                @empty

                <div class="empty-students">

                    <i class="bi bi-people"></i>

                    <p class="mt-2 mb-0">
                        មិនមានទិន្នន័យសិស្សទេ។
                    </p>

                </div>

                @endforelse


                <div class="empty-students d-none" id="noSearchResult">

                    <i class="bi bi-search"></i>

                    <p class="mt-2 mb-0">
                        រកមិនឃើញសិស្សដែលត្រូវនឹងការស្វែងរកទេ។
                    </p>

                </div>

            </div>


            {{-- FOOTER --}}
            <div class="card-footer bg-white border-0 px-4 py-3">

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                    <div class="text-muted small">

                        <i class="bi bi-info-circle me-1"></i>

                        សិស្សដែលបានចាត់ចូល
                        {{ $classTypeCode === 'KH' ? 'ថ្នាក់ខ្មែរ' : 'ថ្នាក់អារ៉ាប់' }}
                        រួចហើយក្នុងឆ្នាំសិក្សានេះ នឹងត្រូវបានរំលងដោយស្វ័យប្រវត្តិ។

                    </div>


                    <div class="d-flex gap-2">

                        <a href="{{ route('studentclass.index', [
                                'class_type' => $classTypeCode,
                                'academic_year_id' => $selectedAcademicYearId
                            ]) }}" class="btn btn-light">
                            បោះបង់
                        </a>


                        <button type="submit" id="saveAllBtn" class="btn btn-primary" {{ $schoolClasses->isEmpty() || $students->isEmpty() ? 'disabled' : '' }}>

                            <i class="bi bi-save me-1"></i>
                            រក្សាទុកការចាត់ថ្នាក់

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection


{{-- JAVASCRIPT --}}
@push('scripts')

<script src="{{ asset('js/api/studentclass_api.js') }}"></script>
<script src="{{ asset('js/cud/studentclass_cud.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const searchInput = document.getElementById('studentSearch');

        const studentItems = Array.from(
            document.querySelectorAll('.student-item')
        );

        const checkboxes = Array.from(
            document.querySelectorAll('.student-checkbox')
        );

        const selectedCount = document.getElementById('selectedCount');
        const selectAllBtn = document.getElementById('selectAllBtn');
        const unselectAllBtn = document.getElementById('unselectAllBtn');
        const noSearchResult = document.getElementById('noSearchResult');


        // UPDATE SELECTED COUNT
        function updateSelectedCount() {

            const count = checkboxes.filter(function(checkbox) {
                return checkbox.checked;
            }).length;

            selectedCount.textContent = count;

            checkboxes.forEach(function(checkbox) {

                const item = checkbox.closest('.student-item');

                if (item) {
                    item.classList.toggle('selected', checkbox.checked);
                }

            });
        }


        // CHECKBOX CHANGE
        checkboxes.forEach(function(checkbox) {

            checkbox.addEventListener('change', updateSelectedCount);

        });


        // SELECT ALL VISIBLE
        selectAllBtn.addEventListener('click', function() {

            studentItems.forEach(function(item) {

                if (item.style.display !== 'none') {

                    const checkbox = item.querySelector('.student-checkbox');

                    if (checkbox) {
                        checkbox.checked = true;
                    }

                }

            });

            updateSelectedCount();

        });


        // UNSELECT ALL
        unselectAllBtn.addEventListener('click', function() {

            checkboxes.forEach(function(checkbox) {
                checkbox.checked = false;
            });

            updateSelectedCount();

        });


        // SEARCH STUDENTS
        searchInput.addEventListener('input', function() {

            const keyword = this.value.toLowerCase().trim();

            let visibleCount = 0;

            studentItems.forEach(function(item) {

                const searchText = item.dataset.search || '';
                const matched = searchText.includes(keyword);

                item.style.display = matched ? 'flex' : 'none';

                if (matched) {
                    visibleCount++;
                }

            });

            noSearchResult.classList.toggle(
                'd-none'
                , visibleCount > 0 || studentItems.length === 0
            );

        });


        // INITIAL COUNT
        updateSelectedCount();

    });

</script>

@endpush
