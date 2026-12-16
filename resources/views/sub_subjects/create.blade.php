@extends('layouts.app')

@section('title', 'Create Sub Subject')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Create Sub Subject</h4>
        <a href="{{ route('sub-subjects.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div id="subSubjectAlert" class="alert d-none"></div>

            <form id="subSubjectCreateForm">
                @csrf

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
                    <label class="form-label">Sub Subject Name <span class="text-danger">*</span></label>
                    <input type="text" name="sub_subject_name" class="form-control" maxlength="150" required placeholder="Enter sub subject name">
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="1" selected>Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <button type="submit" id="btnSaveSubSubject" class="btn btn-primary">
                    <i class="bi bi-save"></i> Save
                </button>

                <a href="{{ route('sub-subjects.index') }}" class="btn btn-light">
                    Cancel
                </a>
            </form>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/api/sub_subject_api.js') }}"></script>
<script src="{{ asset('js/cud/sub_subject_cud.js') }}"></script>
@endpush
