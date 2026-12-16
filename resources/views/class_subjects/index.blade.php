@extends('layouts.app')

@section('title', 'Class Subjects')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Class Subject Management</h4>

        <a href="{{ route('class-subjects.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Assign Subject
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div id="classSubjectAlert" class="alert d-none"></div>

            <div class="row g-2 mb-3">
                <div class="col-md-3">
                    <input type="text" id="classSubjectSearch" class="form-control" placeholder="Search...">
                </div>

                <div class="col-md-3">
                    <select id="schoolClassFilter" class="form-select">
                        <option value="">All Classes</option>
                        @foreach($schoolClasses as $class)
                        <option value="{{ $class->schoolclass_id }}">
                            {{ $class->class_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select id="classSubjectFilter" class="form-select">
                        <option value="">All Subjects</option>
                        @foreach($subjects as $subject)
                        <option value="{{ $subject->subject_id }}">
                            {{ $subject->subject_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select id="classSubjectStatusFilter" class="form-select">
                        <option value="">All Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="button" id="resetClassSubjectFilter" class="btn btn-secondary w-100">
                        Reset
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th>Class</th>
                            <th>Subject</th>
                            <th width="120">Status</th>
                            <th width="130">Action</th>
                        </tr>
                    </thead>
                    <tbody id="classSubjectTableBody">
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
<script src="{{ asset('js/api/class_subject_api.js') }}"></script>
<script src="{{ asset('js/cud/class_subject_cud.js') }}"></script>
@endpush
