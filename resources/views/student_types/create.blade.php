
@extends('layouts.app')

@section('title', 'បន្ថែមប្រភេទសិស្ស')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/student_type/create.css') }}">
@endpush

@section('content')

<div class="container-fluid student-type-page student-type-create-page py-4">

    {{-- PAGE HEADER --}}
    <div class="student-type-header mb-4">

        <div class="student-type-header-info">
            <div class="student-type-title-icon">
                <i class="bi bi-person-plus-fill"></i>
            </div>

            <div>
                <h4 class="student-type-title mb-1">បន្ថែមប្រភេទសិស្ស</h4>
                <p class="student-type-subtitle mb-0">
                    បញ្ចូលព័ត៌មានប្រភេទសិស្សថ្មី
                </p>
            </div>
        </div>

        <a href="{{ route('student-types.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            ត្រឡប់ក្រោយ
        </a>

    </div>

    {{-- CREATE FORM --}}
    <div class="student-type-card">

        <div class="student-type-card-header">
            <h5 class="mb-0">
                <i class="bi bi-pencil-square me-2"></i>
                ព័ត៌មានប្រភេទសិស្ស
            </h5>
        </div>

        <div class="student-type-card-body p-4">

            <form id="studentTypeForm" data-mode="create">

                @csrf

                {{-- STUDENT TYPE NAME --}}
                <div class="mb-4">
                    <label for="student_type_name" class="form-label">
                        ឈ្មោះប្រភេទសិស្ស <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="student_type_name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        placeholder="បញ្ចូលឈ្មោះប្រភេទសិស្ស"
                        maxlength="100"
                        required
                    >

                    @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                {{-- AJAX VALIDATION ERRORS --}}
                <div id="studentTypeErrors" class="alert alert-danger d-none"></div>

                {{-- BUTTONS --}}
                <div class="student-type-form-actions d-flex justify-content-end gap-2">

                    <a href="{{ route('student-types.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i>
                        បោះបង់
                    </a>

                    <button type="submit" class="btn btn-primary" id="btnSaveStudentType">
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
<script src="{{ asset('js/api/student_type_api.js') }}"></script>
<script src="{{ asset('js/cud/student_type_cud.js') }}"></script>
@endpush
