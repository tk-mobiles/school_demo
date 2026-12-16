@extends('layouts.app')

@section('title', 'Edit Subject')

@section('content')
<div class="container-fluid py-3">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">
            <i class="bi bi-pencil-square text-primary"></i>
            Edit Subject
        </h3>

        <a href="{{ route('subjects.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    {{-- EDIT FORM --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="bi bi-book"></i>
                Update Subject Information
            </h5>
        </div>

        <div class="card-body">

            <div id="subjectAlert"></div>

            <form id="subjectEditForm">

                @csrf
                @method('PUT')

                <input type="hidden" name="subject_id" id="subject_id" value="{{ $subject->subject_id }}">

                <div class="row g-3">

                    {{-- SUBJECT NAME --}}
                    <div class="col-md-6">
                        <label for="subject_name" class="form-label">
                            Subject Name <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="subject_name" id="subject_name" class="form-control" value="{{ old('subject_name', $subject->subject_name) }}" placeholder="Enter subject name" maxlength="150" required>

                        <div class="invalid-feedback" data-error="subject_name"></div>
                    </div>

                    {{-- CLASS TYPE --}}
                    <div class="col-md-6">
                        <label for="class_type_id" class="form-label">
                            Class Type <span class="text-danger">*</span>
                        </label>

                        <select name="class_type_id" id="class_type_id" class="form-select" required>

                            <option value="">Select Class Type</option>

                            @foreach($classTypes as $type)
                            <option value="{{ $type->class_type_id }}" {{ old('class_type_id', $subject->class_type_id) == $type->class_type_id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                            @endforeach

                        </select>

                        <div class="invalid-feedback" data-error="class_type_id"></div>
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-6">
                        <label for="status" class="form-label">
                            Status <span class="text-danger">*</span>
                        </label>

                        <select name="status" id="status" class="form-select" required>

                            <option value="1" {{ old('status', $subject->status ? '1' : '0') == '1' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ old('status', $subject->status ? '1' : '0') == '0' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                        <div class="invalid-feedback" data-error="status"></div>
                    </div>

                </div>

                <hr class="my-4">

                {{-- BUTTONS --}}
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('subjects.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i>
                        Cancel
                    </a>

                    <button type="reset" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </button>

                    <button type="submit" id="btnUpdateSubject" class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        Update Subject
                    </button>

                </div>

            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('js/api/subject_api.js') }}"></script>
<script src="{{ asset('js/cud/subject_cud.js') }}"></script>
@endpush
