@extends('layouts.app')

@section('title', 'Subject Management')

@section('content')
<div class="container-fluid py-3">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">
            <i class="bi bi-book text-primary"></i>
            Subject Management
        </h3>

        <a href="{{ route('subjects.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Subject
        </a>
    </div>

    {{-- SEARCH AND FILTER --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <label for="subjectSearch" class="form-label">
                        Search Subject
                    </label>
                    <input type="text" id="subjectSearch" class="form-control" placeholder="Search subject name...">
                </div>

                <div class="col-md-3">
                    <label for="classTypeFilter" class="form-label">
                        Class Type
                    </label>
                    <select id="classTypeFilter" class="form-select">
                        <option value="">All Class Types</option>

                        @foreach($classTypes as $type)
                        <option value="{{ $type->class_type_id }}">
                            {{ $type->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="subjectStatusFilter" class="form-label">
                        Status
                    </label>
                    <select id="subjectStatusFilter" class="form-select">
                        <option value="">All Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" id="resetSubjectFilter" class="btn btn-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- SUBJECT TABLE --}}
    <div class="card shadow-sm">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-list-ul"></i>
                Subject List
            </h5>

            <span class="badge bg-primary" id="subjectTotal">
                0 Subjects
            </span>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th width="60" class="text-center">No.</th>
                            <th>Subject Name</th>
                            <th width="200">Class Type</th>
                            <th width="120" class="text-center">Status</th>
                            <th width="150" class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody id="subjectTableBody">
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <div class="spinner-border spinner-border-sm text-primary me-2"></div>
                                Loading subjects...
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('js/api/subject_api.js') }}"></script>
<script src="{{ asset('js/cud/subject_cud.js') }}"></script>
@endpush
