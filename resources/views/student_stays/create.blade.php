@extends('layouts.app')

@section('title', 'បន្ថែមប្រភេទស្នាក់នៅ')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/student_stay/create.css') }}">
@endpush

@section('content')

<div class="container-fluid student-stay-page py-4">

    {{-- PAGE HEADER --}}
    <div class="student-stay-header">

        <div class="student-stay-header-info">

            <div class="student-stay-title-icon">
                <i class="bi bi-house-add"></i>
            </div>

            <div>
                <h2 class="student-stay-title">
                    បន្ថែមប្រភេទស្នាក់នៅ
                </h2>

                <p class="student-stay-subtitle">
                    បញ្ចូលព័ត៌មានប្រភេទស្នាក់នៅថ្មី
                </p>
            </div>

        </div>

        <a href="{{ route('student-stays.index') }}" class="btn-back-student-stay">

            <i class="bi bi-arrow-left"></i>
            ត្រឡប់ក្រោយ

        </a>

    </div>

    {{-- MAIN CARD --}}
    <div class="student-stay-card">

        <div class="student-stay-card-header">

            <div class="student-stay-card-heading">

                <div class="student-stay-heading-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>

                <div>
                    <h5>ព័ត៌មានប្រភេទស្នាក់នៅ</h5>

                    <span>
                        សូមបញ្ចូលឈ្មោះប្រភេទស្នាក់នៅ
                    </span>
                </div>

            </div>

        </div>

        {{-- FORM --}}
        <div class="student-stay-form-wrapper">

            <div id="studentStayErrors" class="alert alert-danger d-none"></div>

            <form id="studentStayForm" data-mode="create">

                @csrf

                <div class="mb-4">

                    <label for="student_stay_name" class="form-label">
                        ឈ្មោះប្រភេទស្នាក់នៅ
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text" class="form-control" id="student_stay_name" name="name" maxlength="100" placeholder="បញ្ចូលឈ្មោះប្រភេទស្នាក់នៅ" required>

                </div>

                <div class="student-stay-form-actions">

                    <a href="{{ route('student-stays.index') }}" class="btn-cancel-student-stay">

                        <i class="bi bi-x-circle"></i>
                        បោះបង់

                    </a>

                    <button type="submit" class="btn-save-student-stay" id="btnSaveStudentStay">

                        <i class="bi bi-save"></i>
                        រក្សាទុក

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/student_stay_api.js') }}"></script>
<script src="{{ asset('js/cud/student_stay_cud.js') }}"></script>
@endpush
