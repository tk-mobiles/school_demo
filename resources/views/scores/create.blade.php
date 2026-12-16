@extends('layouts.app')

@section('title', 'Enter Student Scores')

@section('content')

<div class="container-fluid py-3">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Enter Student Scores</h3>
            <p class="text-muted mb-0">
                Enter all subject scores for students
            </p>
        </div>

        <a href="{{ route('scores.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    {{-- FILTER CARD --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="bi bi-funnel"></i> Class Information
            </h5>
        </div>

        <div class="card-body">

            <div class="row g-3">

                {{-- ACADEMIC YEAR --}}
                <div class="col-md-4">
                    <label for="academic_year_id" class="form-label">
                        Academic Year <span class="text-danger">*</span>
                    </label>

                    <select id="academic_year_id" class="form-select">
                        <option value="">Select Academic Year</option>

                        @foreach($academicYears as $year)
                        <option value="{{ $year->academic_year_id }}">
                            {{ $year->year_name }}
                        </option>
                        @endforeach

                    </select>
                </div>

                {{-- CLASS TYPE --}}
                <div class="col-md-4">
                    <label for="class_type_id" class="form-label">
                        Class Type <span class="text-danger">*</span>
                    </label>

                    <select id="class_type_id" class="form-select">
                        <option value="">Select Class Type</option>

                        @foreach($classTypes as $type)
                        <option value="{{ $type->class_type_id }}">
                            {{ $type->name }}
                        </option>
                        @endforeach

                    </select>
                </div>

                {{-- CLASS LEVEL --}}
                <div class="col-md-4">
                    <label for="classlevel_id" class="form-label">
                        Class Level <span class="text-danger">*</span>
                    </label>

                    <select id="classlevel_id" class="form-select" disabled>
                        <option value="">Select Class Level</option>
                    </select>
                </div>

                {{-- SCHOOL CLASS --}}
                <div class="col-md-4">
                    <label for="schoolclass_id" class="form-label">
                        School Class <span class="text-danger">*</span>
                    </label>

                    <select id="schoolclass_id" class="form-select" disabled>
                        <option value="">Select School Class</option>
                    </select>
                </div>

                {{-- ROOM --}}
                <div class="col-md-4">
                    <label for="room_id" class="form-label">
                        Room <span class="text-danger">*</span>
                    </label>

                    <select id="room_id" class="form-select" disabled>
                        <option value="">Select Room</option>
                    </select>
                </div>

                {{-- LOAD BUTTON --}}
                <div class="col-md-4 d-flex align-items-end">
                    <button type="button" id="loadScoreSheetBtn" class="btn btn-primary w-100">

                        <i class="bi bi-search"></i>
                        Load Students

                    </button>
                </div>

            </div>

        </div>
    </div>

    {{-- SCORE SHEET --}}
    <div class="card shadow-sm" id="scoreSheetCard" style="display: none;">

        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div>
                <h5 class="mb-1">Student Score Sheet</h5>
                <small class="text-muted">
                    Enter scores for all subjects
                </small>
            </div>

            <button type="button" id="saveAllScoresBtn" class="btn btn-success">

                <i class="bi bi-save"></i>
                Save All Scores

            </button>

        </div>

        <div class="card-body">

            {{-- INFORMATION --}}
            <div id="scoreSheetInfo" class="alert alert-light border mb-3">
                Please load students.
            </div>

            {{-- SCORE TABLE --}}
            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle" id="scoreSheetTable">

                    <thead class="table-primary">
                        <tr id="scoreTableHeader">
                            <th width="60">No.</th>
                            <th>Student Code</th>
                            <th>Student Name</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody id="scoreTableBody">

                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No students loaded.
                            </td>
                        </tr>

                    </tbody>

                    <tfoot class="table-light">
                        <tr id="scoreTableFooter">
                            <th colspan="3" class="text-end">
                                Total Students
                            </th>
                            <th id="totalStudents">0</th>
                        </tr>
                    </tfoot>

                </table>

            </div>

            {{-- SUMMARY --}}
            <div class="d-flex justify-content-between flex-wrap gap-2 mt-3">

                <div>
                    <span class="text-muted">Total Students:</span>
                    <strong id="totalStudentsSummary">0</strong>
                </div>

                <div>
                    <span class="text-muted">Total Subjects:</span>
                    <strong id="totalSubjects">0</strong>
                </div>

            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/score_api.js') }}"></script>
<script src="{{ asset('js/cud/score_cud.js') }}"></script>
@endpush
