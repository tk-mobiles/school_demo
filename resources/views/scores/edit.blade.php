@extends('layouts.app')

@section('title', 'Edit Student Score')

@section('content')

<div class="container-fluid py-3">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="mb-1">Edit Student Score</h3>
            <p class="text-muted mb-0">
                Update student subject score
            </p>
        </div>

        <a href="{{ route('scores.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>

    </div>

    {{-- EDIT FORM --}}
    <div class="card shadow-sm">

        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="bi bi-pencil-square"></i>
                Student Information
            </h5>
        </div>

        <div class="card-body">

            <form id="scoreEditForm">

                <input type="hidden" id="score_id" value="{{ $score->score_id }}">

                <div class="row g-3">

                    {{-- STUDENT CODE --}}
                    <div class="col-md-6">
                        <label class="form-label">Student Code</label>

                        <input type="text" class="form-control" value="{{ $score->student->student_code ?? '-' }}" readonly>
                    </div>

                    {{-- STUDENT NAME --}}
                    <div class="col-md-6">
                        <label class="form-label">Student Name</label>

                        <input type="text" class="form-control" value="{{ $score->student->name_kh ?? '-' }}" readonly>
                    </div>

                    {{-- SUBJECT --}}
                    <div class="col-md-6">
                        <label class="form-label">Subject</label>

                        <input type="text" class="form-control" value="{{ $score->subject->subject_name ?? '-' }}" readonly>
                    </div>

                    {{-- ACADEMIC YEAR --}}
                    <div class="col-md-6">
                        <label class="form-label">Academic Year</label>

                        <input type="text" class="form-control" value="{{ $score->academicYear->year_name ?? '-' }}" readonly>
                    </div>

                    {{-- SCORE --}}
                    <div class="col-md-6">
                        <label for="score" class="form-label">
                            Score <span class="text-danger">*</span>
                        </label>

                        <input type="number" name="score" id="score" class="form-control" min="0" max="100" step="0.01" value="{{ $score->score }}" required>
                    </div>

                </div>

                {{-- BUTTONS --}}
                <div class="mt-4 d-flex justify-content-end gap-2">

                    <a href="{{ route('scores.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        Update Score
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/score_api.js') }}"></script>
<script src="{{ asset('js/cud/score_cud.js') }}"></script>
@endpush
