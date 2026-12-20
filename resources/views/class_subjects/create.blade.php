@extends('layouts.app')

@section('title', 'Assign Subjects to Class')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Assign Subjects to Class</h4>

        <a href="{{ route('class-subjects.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div id="classSubjectAlert" class="alert d-none"></div>

            <form id="classSubjectCreateForm">
                @csrf

                {{-- SCHOOL CLASS --}}
                <div class="mb-4">
                    <label class="form-label">
                        School Class <span class="text-danger">*</span>
                    </label>

                    <select name="schoolclass_id" class="form-select" required>
                        <option value="">Select Class</option>

                        @foreach($schoolClasses as $class)
                        <option value="{{ $class->schoolclass_id }}">
                            {{ $class->class_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- SUBJECT LIST --}}
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label mb-0">
                        Subjects <span class="text-danger">*</span>
                    </label>

                    <button type="button" id="btnAddClassSubject" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle"></i> Add Subject
                    </button>
                </div>

                <div id="classSubjectRows">

                    <div class="row g-2 align-items-end class-subject-row mb-3">

                        <div class="col-md-7">
                            <label class="form-label">Subject</label>

                            <select name="subject_ids[]" class="form-select" required>
                                <option value="">Select Subject</option>

                                @foreach($subjects as $subject)
                                <option value="{{ $subject->subject_id }}">
                                    {{ $subject->subject_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Status</label>

                            <select name="statuses[]" class="form-select" required>
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger w-100 btnRemoveClassSubject" disabled>
                                <i class="bi bi-trash"></i> Remove
                            </button>
                        </div>

                    </div>

                </div>

                {{-- BUTTONS --}}
                <div class="mt-4">
                    <button type="submit" id="btnSaveClassSubject" class="btn btn-primary">
                        <i class="bi bi-save"></i> Save
                    </button>

                    <a href="{{ route('class-subjects.index') }}" class="btn btn-light">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
<link rel="stylesheet" href="{{ asset('css/class_subject/create.css') }}">
@push('scripts')
<script src="{{ asset('js/api/class_subject_api.js') }}"></script>
<script src="{{ asset('js/cud/class_subject_cud.js') }}"></script>

<script>
    $(document).ready(function() {

        // Add Subject Row
        $("#btnAddClassSubject").on("click", function() {

            let row = `
            <div class="row g-2 align-items-end class-subject-row mb-3">

                <div class="col-md-7">
                    <label class="form-label">Subject</label>

                    <select name="subject_ids[]" class="form-select" required>
                        <option value="">Select Subject</option>

                        @foreach($subjects as $subject)
                            <option value="{{ $subject->subject_id }}">
                                {{ $subject->subject_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Status</label>

                    <select name="statuses[]" class="form-select" required>
                        <option value="1" selected>Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="button"
                            class="btn btn-danger w-100 btnRemoveClassSubject">
                        <i class="bi bi-trash"></i> Remove
                    </button>
                </div>

            </div>
        `;

            $("#classSubjectRows").append(row);
            updateRemoveButtons();
        });

        // Remove Subject Row
        $(document).on("click", ".btnRemoveClassSubject", function() {
            $(this).closest(".class-subject-row").remove();
            updateRemoveButtons();
        });

        function updateRemoveButtons() {
            let totalRows = $(".class-subject-row").length;

            $(".btnRemoveClassSubject").prop("disabled", totalRows <= 1);
        }

    });

</script>
@endpush
