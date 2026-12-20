@extends('layouts.app')

@section('title', 'Assign Subjects')

@section('content')
@php
$classType = strtoupper($classType ?? request('class_type', 'KH'));
$classType = in_array($classType, ['KH', 'AR']) ? $classType : 'KH';
@endphp

<div class="container-fluid py-4">
    <div class="mb-4">
        <h3 class="fw-bold mb-1" style="color:#07518b;">Assign Subjects</h3>
        <p class="text-muted mb-0">Assign multiple subjects to a school class.</p>
    </div>

    <div id="classSubjectAlert" class="alert d-none" role="alert"></div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Create Class Subject</h5>
        </div>

        <div class="card-body">
            <form id="classSubjectCreateForm">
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
                        <label for="schoolclass_id" class="form-label fw-semibold">
                            School Class <span class="text-danger">*</span>
                        </label>

                        <select name="schoolclass_id" id="schoolclass_id" class="form-select" required>
                            <option value="">-- Select School Class --</option>

                            @foreach ($schoolClasses as $schoolClass)
                            <option value="{{ $schoolClass->schoolclass_id }}">
                                {{ $schoolClass->class_name }}
                            </option>
                            @endforeach
                        </select>

                        <div class="text-danger small" data-error="schoolclass_id"></div>
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Subjects</h5>

                    <button type="button" id="btnAddSubjectRow" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i> Add Subject
                    </button>
                </div>

                <div id="classSubjectRows">
                    <div class="row g-3 align-items-end subject-row mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">
                                Subject <span class="text-danger">*</span>
                            </label>

                            <select name="subject_ids[]" class="form-select subject-select" required>
                                <option value="">-- Select Subject --</option>

                                @foreach ($subjects as $subject)
                                @if (strtoupper($subject->classType->code ?? '') === $classType)
                                <option value="{{ $subject->subject_id }}">
                                    {{ $subject->subject_name }}
                                </option>
                                @endif
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="statuses[]" class="form-select">
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-1">
                            <button type="button" class="btn btn-outline-danger btnRemoveSubjectRow w-100" disabled>
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="text-danger small mb-3" data-error="subject_ids"></div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('class-subjects.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Back
                    </a>

                    <button type="submit" id="btnSaveClassSubject" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Save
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
        border: 1px solid #e5eaf0;
        border-radius: 8px;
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
            const newRow = firstRow.clone();

            newRow.find("select").val("");
            newRow.find(".is-invalid").removeClass("is-invalid");

            $("#classSubjectRows").append(newRow);
            updateRemoveButtons();
        });

        $(document).on("click", ".btnRemoveSubjectRow", function() {
            if ($("#classSubjectRows .subject-row").length > 1) {
                $(this).closest(".subject-row").remove();
            }

            updateRemoveButtons();
        });

        updateRemoveButtons();
    });

</script>
@endpush
