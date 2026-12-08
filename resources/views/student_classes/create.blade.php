@extends('layouts.app')

@section('title', 'ចាត់សិស្សចូលថ្នាក់')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-person-plus-fill text-primary me-2"></i>
                ចាត់សិស្សចូលថ្នាក់
            </h3>
            <p class="text-muted mb-0">
                បំពេញព័ត៌មានសិស្ស ថ្នាក់រៀន និងឆ្នាំសិក្សា
            </p>
        </div>

        <a href="{{ route('studentclass.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            ត្រឡប់ក្រោយ
        </a>
    </div>

    {{-- FORM --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">ព័ត៌មានការចាត់ថ្នាក់</h5>
        </div>

        <div class="card-body">

            <div id="studentClassAlert"></div>

            <form id="studentClassCreateForm">
                @csrf

                {{-- CLASS TYPE BUTTONS --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        ប្រភេទថ្នាក់ <span class="text-danger">*</span>
                    </label>

                    <div class="d-flex flex-wrap gap-2">
                        @foreach($classTypes as $classType)
                        <button type="button" class="btn {{ $loop->first ? 'btn-primary' : 'btn-outline-primary' }} class-type-btn" data-code="{{ $classType->code }}">
                            <i class="bi bi-book me-1"></i>
                            {{ $classType->name }}
                        </button>
                        @endforeach
                    </div>
                </div>

                <div class="row g-3">

                    {{-- STUDENT --}}
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">
                            ជ្រើសរើសសិស្ស <span class="text-danger">*</span>
                        </label>

                        <select name="student_id" class="form-select" required>
                            <option value="">-- ជ្រើសរើសសិស្ស --</option>

                            @foreach($students as $student)
                            <option value="{{ $student->id }}">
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
                            ថ្នាក់រៀន <span class="text-danger">*</span>
                        </label>

                        <select name="schoolclass_id" id="schoolclass_id" class="form-select" required>
                            <option value="">-- ជ្រើសរើសថ្នាក់រៀន --</option>

                            @foreach($schoolClasses as $class)
                            <option value="{{ $class->schoolclass_id }}" data-type="{{ $class->classType->code ?? '' }}">
                                {{ $class->class_name }}
                                - {{ optional($class->classType)->name ?? '' }}
                                - {{ optional($class->classLevel)->level_name_kh
                                            ?? optional($class->classLevel)->level_name
                                            ?? '' }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- ACADEMIC YEAR --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            ឆ្នាំសិក្សា <span class="text-danger">*</span>
                        </label>

                        <select name="academic_year_id" class="form-select" required>
                            <option value="">-- ជ្រើសរើសឆ្នាំសិក្សា --</option>

                            @foreach($academicYears as $year)
                            <option value="{{ $year->academic_year_id }}" {{ $year->status ? 'selected' : '' }}>
                                {{ $year->year_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                {{-- BUTTONS --}}
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('studentclass.index') }}" class="btn btn-light border">
                        បោះបង់
                    </a>

                    <button type="submit" id="btnSaveStudentClass" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        រក្សាទុក
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/studentclass_api.js') }}"></script>
<script src="{{ asset('js/cud/studentclass_cud.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const typeButtons = document.querySelectorAll('.class-type-btn');
        const classSelect = document.getElementById('schoolclass_id');

        function filterClasses(selectedCode) {

            // Update buttons
            typeButtons.forEach(button => {
                const active = button.dataset.code === selectedCode;

                button.classList.toggle('btn-primary', active);
                button.classList.toggle('btn-outline-primary', !active);
            });

            // Filter class options
            classSelect.value = '';

            Array.from(classSelect.options).forEach(option => {

                if (!option.value) {
                    option.hidden = false;
                    return;
                }

                option.hidden = option.dataset.type !== selectedCode;
            });
        }

        // Default KH, otherwise first available type
        const defaultButton =
            document.querySelector('.class-type-btn[data-code="KH"]') ||
            typeButtons[0];

        if (defaultButton) {
            filterClasses(defaultButton.dataset.code);
        }

        // Click class type buttons
        typeButtons.forEach(button => {
            button.addEventListener('click', function() {
                filterClasses(this.dataset.code);
            });
        });

    });

</script>
@endpush
