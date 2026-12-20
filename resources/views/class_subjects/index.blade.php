@extends('layouts.app')

@section('title', 'Class Subjects')

@section('content')

<style>
    .classsubject-page {
        padding: 20px;
    }

    .classsubject-title {
        font-size: 23px;
        font-weight: 700;
        color: #07518b;
    }

    .classsubject-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .05);
    }

    .classsubject-card .card-body {
        padding: 25px;
    }

    .classsubject-form-control {
        border: 1px solid #ced4da;
        border-radius: 6px;
        padding: 9px 12px;
        font-size: 14px;
    }

    .classsubject-form-control:focus {
        border-color: #07518b;
        box-shadow: 0 0 0 3px rgba(7, 81, 139, .12);
    }

    .classsubject-table {
        margin-bottom: 0;
        font-size: 14px;
        border-color: #222;
    }

    .classsubject-table thead th {
        background: #fff;
        color: #222;
        font-weight: 600;
        padding: 10px;
        border: 1px solid #222;
        white-space: nowrap;
    }

    .classsubject-table tbody td {
        padding: 8px 10px;
        vertical-align: middle;
        color: #334155;
        border: 1px solid #222;
    }

    .classsubject-table tbody tr:hover {
        background: #f8fafc;
    }

    .classsubject-class {
        font-weight: 600;
        color: #07518b;
        white-space: nowrap;
    }

    .classsubject-names {
        line-height: 1.8;
        color: #334155;
    }

    .classsubject-add-btn {
        background: #07518b;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 9px 16px;
    }

    .classsubject-add-btn:hover {
        background: #003b69;
        color: #fff;
    }

    .classsubject-action-btn {
        border-radius: 5px;
    }

    .classsubject-filter-label {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }

    @media (max-width: 768px) {
        .classsubject-page {
            padding: 10px;
        }

        .classsubject-card .card-body {
            padding: 15px;
        }

        .classsubject-title {
            font-size: 19px;
        }
    }

</style>

<div class="container-fluid classsubject-page">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <h4 class="classsubject-title mb-0">
            <i class="bi bi-journal-bookmark-fill"></i>
            Class Subject Management
        </h4>

        <a href="{{ route('class-subjects.create') }}" class="btn classsubject-add-btn">

            <i class="bi bi-plus-circle"></i>
            Assign Subject

        </a>

    </div>

    {{-- MAIN CARD --}}
    <div class="card classsubject-card">
        <div class="card-body">

            <div id="classSubjectAlert" class="alert d-none"></div>

            {{-- FILTERS --}}
            <div class="row g-3 mb-4">

                <div class="col-md-4">

                    <label class="classsubject-filter-label">
                        Search
                    </label>

                    <input type="text" id="classSubjectSearch" class="form-control classsubject-form-control" placeholder="Search class or subject...">

                </div>

                <div class="col-md-4">

                    <label class="classsubject-filter-label">
                        Class
                    </label>

                    <select id="schoolClassFilter" class="form-select classsubject-form-control">

                        <option value="">All Classes</option>

                        @foreach($schoolClasses as $class)

                        <option value="{{ $class->schoolclass_id }}">
                            {{ $class->class_name }}
                        </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-2">

                    <label class="classsubject-filter-label">
                        Status
                    </label>

                    <select id="classSubjectStatusFilter" class="form-select classsubject-form-control">

                        <option value="">All Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>

                    </select>

                </div>

                <div class="col-md-2">

                    <label class="classsubject-filter-label">
                        Action
                    </label>

                    <button type="button" id="resetClassSubjectFilter" class="btn btn-secondary w-100">

                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset

                    </button>

                </div>

            </div>

            {{-- TABLE --}}
            <div class="table-responsive">

                <table class="table table-bordered align-middle classsubject-table">

                    <thead>
                        <tr>
                            <th width="180">No</th>
                            <th width="180">Class</th>
                            <th>Subject</th>
                            <th width="100" class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody id="classSubjectTableBody">

                        <tr>
                            <td colspan="3" class="text-center py-4">

                                <div class="spinner-border spinner-border-sm text-primary"></div>
                                Loading...

                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection
<link rel="stylesheet" href="{{ asset('css/class_subject/index.css') }}">
@push('scripts')
<script src="{{ asset('js/api/class_subject_api.js') }}"></script>
<script src="{{ asset('js/cud/class_subject_cud.js') }}"></script>
@endpush
