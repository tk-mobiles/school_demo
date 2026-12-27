
@extends('layouts.app')

@section('title', 'កែប្រែការចាត់តាំងគ្រូបង្រៀន')

@push('styles')
<style>
    .teacher-class-edit-page {
        color: #344767;
    }

    .teacher-class-edit-page .page-title {
        color: #344767;
        font-weight: 700;
    }

    .teacher-class-edit-page .page-subtitle {
        color: #8392a5;
        font-size: 14px;
    }

    .teacher-class-edit-page .edit-card {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
    }

    .teacher-class-edit-page .form-label {
        color: #344767;
        font-size: 14px;
        font-weight: 600;
    }

    .teacher-class-edit-page .form-control,
    .teacher-class-edit-page .form-select {
        min-height: 43px;
        border-radius: 8px;
        font-size: 14px;
    }

    .teacher-class-edit-page .required {
        color: #dc3545;
    }

    .teacher-class-edit-page .class-type-display {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 8px;
        background: #e8f0ff;
        color: #2563eb;
        font-size: 14px;
        font-weight: 600;
    }

    .teacher-class-edit-page .form-text {
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .teacher-class-edit-page .page-header {
            align-items: flex-start !important;
            flex-direction: column;
            gap: 12px;
        }

        .teacher-class-edit-page .page-header .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid py-4 teacher-class-edit-page">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 page-header">

        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-pencil-square text-primary me-2"></i>
                កែប្រែការចាត់តាំងគ្រូបង្រៀន
            </h3>

            <p class="page-subtitle mb-0">
                កែប្រែព័ត៌មានគ្រូបង្រៀន ថ្នាក់រៀន និងឆ្នាំសិក្សា
            </p>
        </div>

        <a href="{{ route('teacherclass.index', [
            'class_type' => $classTypeCode,
            'academic_year_id' => $teacherClass->academic_year_id,
            'schoolclass_id' => $teacherClass->schoolclass_id
        ]) }}" class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            ត្រឡប់ក្រោយ

        </a>
    </div>

    {{-- FORM CARD --}}
    <div class="card edit-card">

        <div class="card-header bg-white border-0 pt-4 px-4">

            <h5 class="fw-bold mb-1">
                <i class="bi bi-gear-fill text-primary me-2"></i>
                ព័ត៌មានការចាត់តាំងគ្រូ
            </h5>

            <small class="text-muted">
                សូមពិនិត្យព័ត៌មានមុនពេលរក្សាទុកការកែប្រែ
            </small>

        </div>

        <div class="card-body px-4 pb-4">

            {{-- AJAX ALERT --}}
            <div id="teacherClassAlert"></div>

            {{-- VALIDATION ERRORS --}}
            <div id="teacherClassFormErrors" class="alert alert-danger d-none">
                <div class="fw-bold mb-2">
                    សូមពិនិត្យព័ត៌មានខាងក្រោម៖
                </div>

                <ul class="mb-0" id="teacherClassErrorList"></ul>
            </div>

            {{-- EDIT FORM --}}
            <form id="teacherClassEditForm">

                @csrf

                {{-- TEACHER CLASS ID --}}
                <input type="hidden"
                       id="teacher_class_id"
                       name="id"
                       value="{{ $teacherClass->id }}">

                {{-- CLASS TYPE --}}
                <div class="mb-4">

                    <label class="form-label">
                        ប្រភេទថ្នាក់
                        <span class="required">*</span>
                    </label>

                    @php
                        $selectedClassType = $classTypes->firstWhere(
                            'code',
                            $classTypeCode
                        );
                    @endphp

                    @if($selectedClassType)

                        <div>
                            <div class="class-type-display">
                                <i class="bi bi-book-fill"></i>
                                {{ $selectedClassType->name }}
                            </div>
                        </div>

                        <div class="form-text text-muted">
                            ប្រភេទថ្នាក់មិនអាចប្ដូរបានទេក្នុងការកែប្រែនេះ។
                        </div>

                    @else

                        <div class="alert alert-warning mb-0">
                            មិនអាចរកឃើញប្រភេទថ្នាក់នេះទេ។
                        </div>

                    @endif

                </div>

                <div class="row g-3">

                    {{-- TEACHER --}}
                    <div class="col-md-12">

                        <label for="teacher_id" class="form-label">
                            <i class="bi bi-person-fill text-primary me-1"></i>
                            ជ្រើសរើសគ្រូបង្រៀន
                            <span class="required">*</span>
                        </label>

                        <select name="teacher_id"
                                id="teacher_id"
                                class="form-select"
                                required>

                            <option value="">
                                -- ជ្រើសរើសគ្រូបង្រៀន --
                            </option>

                            @foreach($teachers as $teacher)

                                <option value="{{ $teacher->id }}"
                                    {{ $teacherClass->teacher_id == $teacher->id ? 'selected' : '' }}>

                                    {{ $teacher->teacher_code }}
                                    - {{ $teacher->name_khmer }}

                                    @if($teacher->name_arabic)
                                        ({{ $teacher->name_arabic }})
                                    @endif

                                </option>

                            @endforeach

                        </select>

                        <div class="invalid-feedback"></div>

                    </div>

                    {{-- SCHOOL CLASS --}}
                    <div class="col-md-6">

                        <label for="schoolclass_id" class="form-label">
                            <i class="bi bi-book text-primary me-1"></i>
                            ថ្នាក់រៀន
                            <span class="required">*</span>
                        </label>

                        <select name="schoolclass_id"
                                id="schoolclass_id"
                                class="form-select"
                                required>

                            <option value="">
                                -- ជ្រើសរើសថ្នាក់រៀន --
                            </option>

                            @foreach($schoolClasses as $class)

                                <option value="{{ $class->schoolclass_id }}"
                                    {{ $teacherClass->schoolclass_id == $class->schoolclass_id ? 'selected' : '' }}>

                                    {{ $class->class_name }}
                                    - {{ optional($class->classType)->name }}
                                    - {{ optional($class->classLevel)->level_name_kh
                                        ?? optional($class->classLevel)->level_name
                                        ?? '' }}

                                </option>

                            @endforeach

                        </select>

                        <div class="invalid-feedback"></div>

                    </div>

                    {{-- ACADEMIC YEAR --}}
                    <div class="col-md-6">

                        <label for="academic_year_id" class="form-label">
                            <i class="bi bi-calendar3 text-primary me-1"></i>
                            ឆ្នាំសិក្សា
                            <span class="required">*</span>
                        </label>

                        <select name="academic_year_id"
                                id="academic_year_id"
                                class="form-select"
                                required>

                            <option value="">
                                -- ជ្រើសរើសឆ្នាំសិក្សា --
                            </option>

                            @foreach($academicYears as $year)

                                <option value="{{ $year->academic_year_id }}"
                                    {{ $teacherClass->academic_year_id == $year->academic_year_id ? 'selected' : '' }}>

                                    {{ $year->year_name }}

                                    @if($year->status == 1)
                                        (ឆ្នាំសកម្ម)
                                    @endif

                                </option>

                            @endforeach

                        </select>

                        <div class="invalid-feedback"></div>

                    </div>

                </div>

                {{-- BUTTONS --}}
                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ route('teacherclass.index', [
                        'class_type' => $classTypeCode,
                        'academic_year_id' => $teacherClass->academic_year_id,
                        'schoolclass_id' => $teacherClass->schoolclass_id
                    ]) }}" class="btn btn-light border">

                        <i class="bi bi-x-circle me-1"></i>
                        បោះបង់

                    </a>

                    <button type="submit"
                            id="btnUpdateTeacherClass"
                            class="btn btn-primary"
                            {{ !$selectedClassType ? 'disabled' : '' }}>

                        <i class="bi bi-save me-1"></i>
                        រក្សាទុកការកែប្រែ

                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection

@push('scripts')

<script src="{{ asset('js/api/teacherclass_api.js') }}"></script>
<script src="{{ asset('js/cud/teacherclass_cud.js') }}"></script>

@endpush
