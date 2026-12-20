@extends('layouts.app')

@section('title', 'Class Subjects')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color:#07518b;">Class Subjects</h3>
            <p class="text-muted mb-0">Manage subjects assigned to each school class.</p>
        </div>

        <a href="{{ route('class-subjects.create', ['class_type' => 'KH']) }}" id="btnCreateClassSubject" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Assign Subject
        </a>
    </div>

    {{-- Alert --}}
    <div id="classSubjectAlert" class="alert d-none" role="alert"></div>

    {{-- Class Type Buttons --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <button type="button" class="btn classsubject-type-btn active" data-type="KH">
            <i class="bi bi-translate me-1"></i> Khmer (KH)
        </button>

        <button type="button" class="btn classsubject-type-btn" data-type="AR">
            <i class="bi bi-translate me-1"></i> Arabic (AR)
        </button>
    </div>

    {{-- Search --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-9">
                    <label for="classSubjectSearch" class="form-label fw-semibold">
                        Search
                    </label>

                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text" id="classSubjectSearch" class="form-control" placeholder="Search school class or subject...">
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="classSubjectStatusFilter" class="form-label fw-semibold">
                        Status
                    </label>

                    <select id="classSubjectStatusFilter" class="form-select">
                        <option value="">All Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="text-end mt-3">
                <button type="button" id="resetClassSubjectFilter" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </button>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Assigned Subjects</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:80px;">No.</th>
                        <th style="width:25%;">School Class</th>
                        <th>Subjects</th>
                        <th class="text-center" style="width:150px;">Action</th>
                    </tr>
                </thead>

                <tbody id="classSubjectTableBody">
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">
                            Loading data...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    /* Table Border */
    #classSubjectTableBody,
    #classSubjectTableBody tr,
    #classSubjectTableBody td,
    .table thead th {
        border: 1px solid #dee2e6 !important;
    }

    /* Table Header */
    .table thead th {
        background: #f1f5f9;
        color: #07518b;
        font-weight: 700;
        padding: 13px 15px;
    }

    /* Table Body */
    #classSubjectTableBody td {
        padding: 13px 15px;
        vertical-align: middle;
    }

    /* Outer Border */
    .table-responsive {
        border: 1px solid #dee2e6;
        border-radius: 6px;
        overflow: hidden;
    }

    /* Hover */
    .table-hover tbody tr:hover {
        background-color: #f5f9ff;
    }

    .classsubject-type-btn {
        min-width: 135px;
        padding: 10px 22px;
        font-weight: 600;
        color: #07518b;
        background: #fff;
        border: 1px solid #07518b;
        transition: all .2s ease;
    }

    .classsubject-type-btn:hover,
    .classsubject-type-btn.active {
        color: #fff;
        background: #07518b;
        border-color: #07518b;
    }

    #classSubjectTableBody td {
        vertical-align: middle;
    }

    .classsubject-subject-item {
        display: inline-block;
        padding: 6px 11px;
        margin: 3px;
        color: #07518b;
        background: #eaf3fb;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 500;
    }

    .classsubject-action-btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
    }

</style>
@endpush

@push('scripts')
<script src="{{ asset('js/api/class_subject_api.js') }}"></script>
<script src="{{ asset('js/cud/class_subject_cud.js') }}"></script>
@endpush
