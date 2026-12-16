@extends('layouts.app')

@section('title', 'Sub Subjects')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Sub Subject Management</h4>

        <a href="{{ route('sub-subjects.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Sub Subject
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="alert d-none" id="subSubjectAlert"></div>

            <div class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" id="subSubjectSearch"
                        class="form-control"
                        placeholder="Search sub subject...">
                </div>

                <div class="col-md-3">
                    <select id="subjectFilter" class="form-select">
                        <option value="">All Subjects</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->subject_id }}">
                                {{ $subject->subject_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <select id="subSubjectStatusFilter" class="form-select">
                        <option value="">All Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="button" id="resetSubSubjectFilter"
                        class="btn btn-secondary w-100">
                        Reset
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th>Subject</th>
                            <th>Sub Subject</th>
                            <th width="120">Status</th>
                            <th width="130">Action</th>
                        </tr>
                    </thead>
                    <tbody id="subSubjectTableBody">
                        <tr>
                            <td colspan="5" class="text-center">Loading...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/api/sub_subject_api.js') }}"></script>
<script src="{{ asset('js/cud/sub_subject_cud.js') }}"></script>
@endpush