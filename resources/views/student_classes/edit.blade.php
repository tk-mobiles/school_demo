@extends('layouts.app')

@section('title', 'កែប្រែការចាត់ថ្នាក់សិស្ស')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-pencil-square text-primary me-2"></i>
                កែប្រែការចាត់ថ្នាក់សិស្ស
            </h3>

            <p class="text-muted mb-0">
                កែប្រែព័ត៌មានសិស្ស ថ្នាក់រៀន និងឆ្នាំសិក្សា
            </p>
        </div>

        <a href="{{ route('studentclass.index', [
            'class_type' => $classTypeCode
        ]) }}" class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            ត្រឡប់ក្រោយ

        </a>

    </div>


    {{-- FORM CARD --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="fw-bold mb-0">
                ព័ត៌មានការចាត់ថ្នាក់
            </h5>

        </div>


        <div class="card-body">

            {{-- ALERT --}}
            <div id="studentClassAlert"></div>


            <form id="studentClassEditForm">

                @csrf
                @method('PUT')

                <input type="hidden" id="student_class_id" name="student_class_id" value="{{ $studentClass->student_class_id }}">


                {{-- CLASS TYPE BUTTON --}}
                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        ប្រភេទថ្នាក់
                        <span class="text-danger">*</span>
                    </label>

                    @php
                    $selectedClassType = $classTypes->firstWhere(
                    'code',
                    $classTypeCode
                    );
                    @endphp

                    @if($selectedClassType)

                    <div>
                        <button type="button" class="btn btn-primary" disabled>

                            <i class="bi bi-book me-1"></i>

                            {{ $selectedClassType->name }}

                        </button>
                    </div>

                    @else

                    <div class="alert alert-warning mb-0">
                        មិនអាចរកឃើញប្រភេទថ្នាក់នេះទេ។
                    </div>

                    @endif

                </div>


                <div class="row g-3">

                    {{-- STUDENT --}}
                    <div class="col-md-12">

                        <label class="form-label fw-semibold">
                            ជ្រើសរើសសិស្ស
                            <span class="text-danger">*</span>
                        </label>

                        <select name="student_id" class="form-select" required>

                            <option value="">
                                -- ជ្រើសរើសសិស្ស --
                            </option>

                            @foreach($students as $student)

                            <option value="{{ $student->id }}" {{ $studentClass->student_id == $student->id ? 'selected' : '' }}>

                                {{ $student->student_code }}
                                - {{ $student->name_kh }}

                                @if($student->name_arab)
                                ({{ $student->name_arab }})
                                @endif

                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- SCHOOL CLASS --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            ថ្នាក់រៀន
                            <span class="text-danger">*</span>
                        </label>

                        <select name="schoolclass_id" id="schoolclass_id" class="form-select" required>

                            <option value="">
                                -- ជ្រើសរើសថ្នាក់រៀន --
                            </option>

                            @foreach($schoolClasses as $class)

                            <option value="{{ $class->schoolclass_id }}" {{ $studentClass->schoolclass_id == $class->schoolclass_id ? 'selected' : '' }}>

                                {{ $class->class_name }}

                                - {{ optional($class->classType)->name ?? '' }}

                                - {{
                                        optional($class->classLevel)->level_name_kh
                                        ?? optional($class->classLevel)->level_name
                                        ?? ''
                                    }}

                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- ACADEMIC YEAR --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            ឆ្នាំសិក្សា
                            <span class="text-danger">*</span>
                        </label>

                        <select name="academic_year_id" class="form-select" required>

                            <option value="">
                                -- ជ្រើសរើសឆ្នាំសិក្សា --
                            </option>

                            @foreach($academicYears as $year)

                            <option value="{{ $year->academic_year_id }}" {{ $studentClass->academic_year_id == $year->academic_year_id ? 'selected' : '' }}>

                                {{ $year->year_name }}

                            </option>

                            @endforeach

                        </select>

                    </div>

                </div>


                {{-- BUTTONS --}}
                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ route('studentclass.index', [
                        'class_type' => $classTypeCode
                    ]) }}" class="btn btn-light border">

                        បោះបង់

                    </a>

                    <button type="submit" id="btnUpdateStudentClass" class="btn btn-primary">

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

{{-- API --}}
<script src="{{ asset('js/api/studentclass_api.js') }}"></script>

{{-- CREATE / UPDATE / DELETE --}}
<script src="{{ asset('js/cud/studentclass_cud.js') }}"></script>

@endpush
