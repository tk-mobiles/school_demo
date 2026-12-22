@extends('layouts.app')

@section('title', 'Enter Scores')

@push('styles')
<style>
    #scoreEntryTable {
        min-width: 1100px;
        width: 100%;
        border-collapse: collapse;
    }

    #scoreEntryTable th,
    #scoreEntryTable td {
        vertical-align: middle;
        text-align: center;
        white-space: nowrap;
        padding: 8px;
    }

    #scoreEntryTable thead th {
        background-color: #f1f5f9;
        font-weight: 600;
    }

    #scoreEntryTable .score-student-name {
        min-width: 180px;
        text-align: start;
    }

    #scoreEntryTable .score-input {
        width: 75px;
        min-width: 65px;
        text-align: center;
    }

    #scoreEntryTable .score-total,
    #scoreEntryTable .score-average,
    #scoreEntryTable .score-rank {
        font-weight: 600;
        min-width: 90px;
    }

    #scoreEntryTable .score-summary {
        background-color: #f8fafc;
    }

</style>
@endpush

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color:#07518b;">
                បញ្ចូលពិន្ទុសិស្ស
            </h3>
            <p class="text-muted mb-0">
                ជ្រើសរើសថ្នាក់ និងបន្ទប់ដើម្បីបញ្ចូលពិន្ទុ
            </p>
        </div>

        <a href="{{ route('scores.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-list-ul me-1"></i>
            បញ្ជីពិន្ទុ
        </a>
    </div>

    <div id="scoreEntryAlert"></div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">

                {{-- Academic Year --}}
                <div class="col-md-4 col-lg-2">
                    <label for="scoreAcademicYear" class="form-label">
                        ឆ្នាំសិក្សា
                    </label>

                    <select id="scoreAcademicYear" class="form-select" data-default="{{ $filters['academic_year_id'] ?? '' }}">
                    </select>
                </div>

                {{-- Class Type --}}
                <div class="col-md-4 col-lg-2">
                    <label class="form-label d-block">
                        ប្រភេទថ្នាក់
                    </label>

                    <div class="btn-group w-100" role="group">
                        <button type="button" class="btn btn-outline-primary btn-score-class-type" data-code="KH" aria-pressed="false">
                            ខ្មែរ
                        </button>

                        <button type="button" class="btn btn-outline-primary btn-score-class-type" data-code="AR" aria-pressed="false">
                            អារ៉ាប់
                        </button>
                    </div>
                </div>

                {{-- Class Level --}}
                <div class="col-md-4 col-lg-2">
                    <label for="scoreClassLevel" class="form-label">
                        កម្រិតថ្នាក់
                    </label>

                    <select id="scoreClassLevel" class="form-select" data-default="{{ $filters['classlevel_id'] ?? '' }}">
                    </select>
                </div>

                {{-- School Class --}}
                <div class="col-md-4 col-lg-2">
                    <label for="scoreSchoolClass" class="form-label">
                        ថ្នាក់រៀន
                    </label>

                    <select id="scoreSchoolClass" class="form-select" data-default="{{ $filters['schoolclass_id'] ?? '' }}">
                    </select>
                </div>

                {{-- Room --}}
                <div class="col-md-4 col-lg-2">
                    <label for="scoreRoom" class="form-label">
                        បន្ទប់
                    </label>

                    <select id="scoreRoom" class="form-select" data-default="{{ $filters['room_id'] ?? '' }}">
                    </select>
                </div>

                {{-- Month --}}
                <div class="col-md-4 col-lg-2">
                    <label for="scoreMonth" class="form-label">
                        ខែ
                    </label>

                    <select id="scoreMonth" class="form-select" data-default="{{ $filters['score_month'] ?? date('n') }}">

                        @foreach(range(1, 12) as $month)
                        <option value="{{ $month }}" @selected((int) ($filters['score_month'] ?? date('n'))===$month)>
                            ខែ {{ $month }}
                        </option>
                        @endforeach

                    </select>
                </div>

            </div>
        </div>
    </div>

    {{-- Score Entry Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong>តារាងបញ្ចូលពិន្ទុ</strong>

            <span class="badge bg-primary">
                សិស្ស៖ <span id="scoreStudentCount">0</span> នាក់
            </span>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center mb-0" id="scoreEntryTable">

                    <thead class="table-light" id="scoreEntryHead">
                        <tr>
                            <th rowspan="2">ល.រ</th>
                            <th rowspan="2">លេខកូដ</th>
                            <th rowspan="2">ឈ្មោះសិស្ស</th>
                            <th rowspan="2">សរុប</th>
                            <th rowspan="2">មធ្យម</th>
                            <th rowspan="2">ចំណាត់ថ្នាក់</th>
                        </tr>
                        <tr></tr>
                    </thead>

                    <tbody id="scoreEntryBody">
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                សូមជ្រើសរើសឆ្នាំសិក្សា ប្រភេទថ្នាក់ កម្រិត ថ្នាក់ និងបន្ទប់
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

            {{-- Save Button --}}
            <div class="d-flex justify-content-end mt-3">
                <button type="button" id="btnSaveScores" class="btn btn-primary">

                    <i class="bi bi-save me-1"></i>
                    រក្សាទុកពិន្ទុ
                </button>
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('js/api/score_api.js') }}"></script>
<script src="{{ asset('js/cud/score_cud.js') }}"></script>
@endpush
