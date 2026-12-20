@extends('layouts.app')

@section('title', 'Edit Sub Subjects')

@section('content')

<style>
    .subsubject-page {
        padding: 20px;
    }

    .subsubject-title {
        font-size: 23px;
        font-weight: 700;
        color: #07518b;
    }

    .subsubject-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .05);
    }

    .subsubject-card .card-body {
        padding: 25px;
    }

    .subsubject-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .subsubject-form-control {
        border: 1px solid #ced4da;
        border-radius: 6px;
        padding: 10px 12px;
        font-size: 14px;
    }

    .subsubject-form-control:focus {
        border-color: #07518b;
        box-shadow: 0 0 0 3px rgba(7, 81, 139, .12);
    }

    .subsubject-row {
        background: #f8fafc;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px;
        padding: 18px;
        transition: .2s;
    }

    .subsubject-row:hover {
        border-color: #b6d4fe !important;
    }

    .btn-subsubject-primary {
        background: #07518b;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 9px 18px;
    }

    .btn-subsubject-primary:hover {
        background: #003b69;
        color: #fff;
    }

    .btn-subsubject-add {
        background: #198754;
        color: #fff;
        border: none;
        border-radius: 6px;
    }

    .btn-subsubject-add:hover {
        background: #146c43;
        color: #fff;
    }

    .btn-subsubject-remove {
        border-radius: 6px;
    }

    .subsubject-divider {
        border-color: #e2e8f0;
        margin: 25px 0;
    }

    @media (max-width: 768px) {
        .subsubject-page {
            padding: 10px;
        }

        .subsubject-card .card-body {
            padding: 15px;
        }

        .subsubject-title {
            font-size: 19px;
        }

        .subsubject-row {
            padding: 12px;
        }
    }

</style>

<div class="container-fluid subsubject-page">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <h4 class="subsubject-title mb-0">
            <i class="bi bi-pencil-square"></i>
            Edit Sub Subjects
        </h4>

        <a href="{{ route('sub-subjects.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>

    </div>

    <div class="card subsubject-card">
        <div class="card-body">

            <div id="subSubjectAlert" class="alert d-none"></div>

            {{-- IMPORTANT: data-id provides the real SubSubject ID --}}
            <form id="subSubjectEditForm" data-id="{{ $selected->sub_subject_id }}">

                @csrf

                {{-- SUBJECT --}}
                <div class="mb-4">

                    <label class="form-label subsubject-label">
                        Subject
                    </label>

                    <input type="text" class="form-control subsubject-form-control" value="{{ $selected->subject->subject_name }}" readonly>

                    <input type="hidden" name="subject_id" value="{{ $selected->subject_id }}">

                </div>

                {{-- SUB SUBJECT HEADER --}}
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                    <label class="subsubject-label mb-0">
                        <i class="bi bi-list-ul text-primary"></i>
                        Sub Subject List
                    </label>

                    <button type="button" id="btnAddSubSubjectRow" class="btn btn-subsubject-add btn-sm">

                        <i class="bi bi-plus-circle"></i>
                        Add Row

                    </button>

                </div>

                {{-- SUB SUBJECT ROWS --}}
                <div id="subSubjectRows">

                    @foreach($subSubjects as $subSubject)

                    <div class="sub-subject-row subsubject-row mb-3">

                        {{-- Existing Sub Subject ID --}}
                        <input type="hidden" name="sub_subject_ids[]" value="{{ $subSubject->sub_subject_id }}">

                        <div class="row align-items-end">

                            <div class="col-md-7 mb-2">

                                <label class="form-label subsubject-label">
                                    Sub Subject Name
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="sub_subject_names[]" class="form-control subsubject-form-control" value="{{ $subSubject->sub_subject_name }}" maxlength="150" required>

                            </div>

                            <div class="col-md-3 mb-2">

                                <label class="form-label subsubject-label">
                                    Status
                                </label>

                                <select name="statuses[]" class="form-select subsubject-form-control" required>

                                    <option value="1" {{ $subSubject->status ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0" {{ !$subSubject->status ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>

                            </div>

                            <div class="col-md-2 mb-2">

                                <button type="button" class="btn btn-danger btn-subsubject-remove btnRemoveSubSubject w-100">

                                    <i class="bi bi-trash"></i>
                                    Remove

                                </button>

                            </div>

                        </div>

                    </div>

                    @endforeach

                </div>

                <hr class="subsubject-divider">

                {{-- ACTIONS --}}
                <button type="submit" id="btnUpdateSubSubject" class="btn btn-subsubject-primary">

                    <i class="bi bi-save"></i>
                    Update All

                </button>

                <a href="{{ route('sub-subjects.index') }}" class="btn btn-light border">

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
