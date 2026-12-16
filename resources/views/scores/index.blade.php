@extends('layouts.app')

@section('title', 'Score Management')

@section('content')

<div class="container-fluid py-3">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Score Management</h3>
            <p class="text-muted mb-0">Manage student scores</p>
        </div>

        <a href="{{ route('scores.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Enter Scores
        </a>
    </div>

    {{-- FILTER --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-5">
                    <label class="form-label">Academic Year</label>
                    <select id="filterAcademicYear" class="form-select">
                        <option value="">All Academic Years</option>

                        @foreach($academicYears as $year)
                        <option value="{{ $year->academic_year_id }}">
                            {{ $year->year_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-5">
                    <label class="form-label">Subject</label>
                    <select id="filterSubject" class="form-select">
                        <option value="">All Subjects</option>

                        @foreach($subjects as $subject)
                        <option value="{{ $subject->subject_id }}">
                            {{ $subject->subject_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" id="filterScoresBtn" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- SCORE TABLE --}}
    <div class="card shadow-sm">

        <div class="card-header bg-white">
            <h5 class="mb-0">Student Score Records</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-primary">
                        <tr>
                            <th width="60">No.</th>
                            <th>Student Code</th>
                            <th>Student Name</th>
                            <th>Subject</th>
                            <th>Academic Year</th>
                            <th>Score</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>

                    <tbody id="scoreIndexTableBody">

                        @forelse($scores as $index => $score)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ $score->student->student_code ?? '-' }}
                            </td>

                            <td>
                                {{ $score->student->name_kh ?? '-' }}
                            </td>

                            <td>
                                {{ $score->subject->subject_name ?? '-' }}
                            </td>

                            <td>
                                {{ $score->academicYear->year_name ?? '-' }}
                            </td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ number_format((float) $score->score, 2) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('scores.edit', $score->score_id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button type="button" class="btn btn-sm btn-danger deleteScoreBtn" data-id="{{ $score->score_id }}" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No score records found.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/score_api.js') }}"></script>
<script src="{{ asset('js/cud/score_cud.js') }}"></script>
@endpush
