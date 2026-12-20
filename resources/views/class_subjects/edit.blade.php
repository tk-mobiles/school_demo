@extends('layouts.app')

@section('title', 'Edit Class Subjects')

@section('content')

@php
$classType = strtoupper(
$classType
?? request('class_type')
?? optional(optional($classSubject->subject)->classType)->code
?? 'KH'
);

$classType = in_array($classType, ['KH', 'AR']) ? $classType : 'KH';
@endphp

<div class="container-fluid py-4">

    <div class="mb-4">
        <h3 class="fw-bold mb-1" style="color:#07518b;">
            Edit Class Subjects
        </h3>
        <p class="text-muted mb-0">
            Update subjects assigned to this school class.
        </p>
    </div>

    <div id="classSubjectAlert" class="alert d-none" role="alert"></div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-pencil-square me-2"></i>
                Update Assignment
            </h5>
        </div>

        <div class="card-body">

            <form id="classSubjectEditForm" data-id="{{ $classSubject->class_subject_id }}">

                @csrf

                <input type="hidden" name="class_type" value="{{ $classType }}">

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Class Type
                        </label>

                        <input type="text" class="form-control" value="{{ $classType === 'KH' ? 'Khmer (KH)' : 'Arabic (AR)' }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            School Class
                        </label>

                        <input type="hidden" name="schoolclass_id" value="{{ $classSubject->schoolclass_id }}">

                        <input type="text" class="form-control" value="{{ $classSubject->schoolClass->class_name ?? '' }}" readonly>
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-book me-2"></i>
                        Subjects
                    </h5>

                    <button type="button" id="btnAddSubjectRow" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>
                        Add Subject
                    </button>

                </div>

                <div id="classSubjectRows">

                    @foreach ($classSubjects as $item)

                    <div class="row g-3 align-items-end subject-row mb-3">

                        <div class="col-md-8">

                            <label class="form-label fw-semibold">
                                Subject <span class="text-danger">*</span>
                            </label>

                            <select name="subject_ids[]" class="form-select subject-select" required>

                                <option value="">
                                    -- Select Subject --
                                </option>

                                @foreach ($subjects as $subject)

                                @if (strtoupper($subject->classType->code ?? '') === $classType)

                                <option value="{{ $subject->subject_id }}" {{ $item->subject_id == $subject->subject_id ? 'selected' : '' }}>
                                    {{ $subject->subject_name }}
                                </option>

                                @endif

                                @endforeach

                            </select>

                        </div>

                        <div class="col-md-3">

                            <label class="form-label fw-semibold">
                                Status
                            </label>

                            <select name="statuses[]" class="form-select">

                                <option value="1" {{ $item->status ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0" {{ !$item->status ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>

                        </div>

                        <div class="col-md-1">

                            <button type="button" class="btn btn-outline-danger btnRemoveSubjectRow w-100">
                                <i class="bi bi-trash"></i>
                            </button>

                        </div>

                    </div>

                    @endforeach

                </div>

                <div class="text-danger small mb-3" data-error="subject_ids"></div>

                <hr>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('class-subjects.index', ['class_type' => $classType]) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Back
                    </a>

                    <button type="submit" id="btnUpdateClassSubject" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Update
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection

@push('styles')
<style>
    .subject-row {
        padding: 15px;
        background: #f8fafc;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        transition: all .2s ease;
    }

    .subject-row:hover {
        border-color: #07518b;
    }

    .subject-row .form-label {
        color: #344054;
        font-weight: 600;
    }

    .subject-row .btnRemoveSubjectRow {
        height: 38px;
    }

    #classSubjectEditForm .form-control:read-only {
        background-color: #f8fafc;
    }

</style>
@endpush

@push('scripts')

<script src="{{ asset('js/api/class_subject_api.js') }}"></script>
<script src="{{ asset('js/cud/class_subject_cud.js') }}"></script>

<script>
    $(document).ready(function() {

        function updateRemoveButtons() {

            const totalRows = $("#classSubjectRows .subject-row").length;

            $("#classSubjectRows .btnRemoveSubjectRow")
                .prop("disabled", totalRows <= 1);
        }

        $("#btnAddSubjectRow").on("click", function() {

            const firstRow = $("#classSubjectRows .subject-row:first");

            if (!firstRow.length) {
                return;
            }

            const newRow = firstRow.clone();

            newRow.find("select").val("");

            newRow.find(".is-invalid").removeClass("is-invalid");

            newRow.find("[data-error]").text("");

            $("#classSubjectRows").append(newRow);

            updateRemoveButtons();
        });

        $(document).on("click", ".btnRemoveSubjectRow", function() {

            const totalRows = $("#classSubjectRows .subject-row").length;

            if (totalRows <= 1) {
                return;
            }

            $(this).closest(".subject-row").remove();

            updateRemoveButtons();
        });

        updateRemoveButtons();
    });

</script>

@endpush
