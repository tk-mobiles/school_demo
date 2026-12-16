@extends('layouts.app')

@section('title', 'Assign Subject to Class')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Assign Subject to Class</h4>

        <a href="{{ route('class-subjects.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div id="classSubjectAlert" class="alert d-none"></div>

            <form id="classSubjectCreateForm">
                @csrf

                <div class="mb-3">
                    <label class="form-label">School Class <span class="text-danger">*</span></label>
                    <select name="schoolclass_id" class="form-select" required>
                        <option value="">Select Class</option>
                        @foreach($schoolClasses as $class)
                        <option value="{{ $class->schoolclass_id }}">
                            {{ $class->class_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Subject <span class="text-danger">*</span></label>
                    <select name="subject_id" class="form-select" required>
                        <option value="">Select Subject</option>
                        @foreach($subjects as $subject)
                        <option value="{{ $subject->subject_id }}">
                            {{ $subject->subject_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="1" selected>Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <button type="submit" id="btnSaveClassSubject" class="btn btn-primary">
                    <i class="bi bi-save"></i> Save
                </button>

                <a href="{{ route('class-subjects.index') }}" class="btn btn-light">
                    Cancel
                </a>
            </form>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/api/class_subject_api.js') }}"></script>
<script src="{{ asset('js/cud/class_subject_cud.js') }}"></script>
@endpush
