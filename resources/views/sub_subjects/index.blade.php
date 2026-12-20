@extends('layouts.app')

@section('title', 'Sub Subject Management')

@section('content')

<style>
    /* PAGE */
    .subsubject-page {
        padding: 20px;
    }

    .subsubject-title {
        font-size: 23px;
        font-weight: 700;
        color: #17365d;
    }

    .subsubject-title i {
        color: #0d6efd;
        margin-right: 8px;
    }

    /* CARD */
    .subsubject-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
    }

    /* SEARCH */
    .subsubject-search {
        max-width: 380px;
        border-radius: 7px;
        padding: 10px 14px;
        border: 1px solid #ced4da;
    }

    .subsubject-search:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12);
    }

    /* TABLE */
    .subsubject-table {
        margin-bottom: 0;
    }

    .subsubject-table thead th {
        background: #07518b;
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        padding: 14px;
        text-align: center;
        vertical-align: middle;
        border-color: #07518b;
    }

    .subsubject-table tbody td {
        padding: 14px;
        font-size: 14px;
        color: #334155;
        vertical-align: middle;
    }

    .subsubject-table tbody tr {
        transition: background-color 0.2s ease;
    }

    .subsubject-table tbody tr:hover {
        background: #f0f7ff;
    }

    .subject-name {
        font-weight: 700;
        color: #07518b !important;
        background: #f8fafc;
    }

    /* SUB SUBJECT BADGES */
    .subsubject-badge {
        display: inline-block;
        background: #e8f2ff;
        color: #07518b;
        border: 1px solid #c9dfff;
        padding: 6px 11px;
        margin: 3px;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 500;
    }

    /* EDIT BUTTON */
    .btn-edit-subject {
        background: #ffc107;
        color: #212529;
        border: none;
        border-radius: 5px;
        padding: 6px 13px;
    }

    .btn-edit-subject:hover {
        background: #e0a800;
        color: #212529;
    }

    /* ADD BUTTON */
    .btn-add-subject {
        background: #07518b;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 9px 16px;
        font-weight: 600;
    }

    .btn-add-subject:hover {
        background: #003b69;
        color: #ffffff;
    }

    /* EMPTY */
    .subsubject-empty {
        padding: 35px !important;
        text-align: center;
        color: #94a3b8 !important;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .subsubject-page {
            padding: 10px;
        }

        .subsubject-title {
            font-size: 18px;
        }

        .subsubject-search {
            max-width: 100%;
        }

        .subsubject-table tbody td {
            min-width: 120px;
        }
    }

</style>

<div class="container-fluid subsubject-page">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <h4 class="subsubject-title mb-0">
            <i class="bi bi-book"></i>
            Sub Subject Management
        </h4>

        <a href="{{ route('sub-subjects.create') }}" class="btn btn-add-subject">

            <i class="bi bi-plus-circle me-1"></i>
            Add Sub Subject
        </a>

    </div>

    {{-- SEARCH --}}
    <div class="mb-3">

        <input type="text" id="subSubjectSearch" class="form-control subsubject-search" placeholder="Search Subject or Sub Subject...">

    </div>

    {{-- TABLE CARD --}}
    <div class="subsubject-card">

        <div class="table-responsive">

            <table class="table table-bordered subsubject-table" id="subSubjectTable">

                <thead>
                    <tr>
                        <th style="width: 25%;">
                            Subject
                        </th>

                        <th>
                            Sub Subjects
                        </th>

                        <th style="width: 110px;">
                            Action
                        </th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($subjects as $subject)

                    @if($subject->subSubjects->isNotEmpty())

                    <tr class="subject-row">

                        {{-- SUBJECT NAME --}}
                        <td class="subject-name">
                            {{ $subject->subject_name }}
                        </td>

                        {{-- SUB SUBJECTS --}}
                        <td>
                            @foreach($subject->subSubjects as $subSubject)

                            <span class="subsubject-badge">
                                {{ $subSubject->sub_subject_name }}
                            </span>

                            @endforeach
                        </td>

                        {{-- ACTION --}}
                        <td class="text-center">

                            <a href="{{ route('sub-subjects.edit', [
                                 'id' => $subject->subSubjects->first()->sub_subject_id
                                     ]) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                        </td>

                    </tr>

                    @endif

                    @empty

                    <tr>
                        <td colspan="3" class="subsubject-empty">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            No Sub Subjects available.
                        </td>
                    </tr>

                    @endforelse

                    {{-- NO RESULT --}}
                    @if($subjects->filter(fn($subject) => $subject->subSubjects->isNotEmpty())->isEmpty())
                    <tr>
                        <td colspan="3" class="subsubject-empty">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            No Sub Subjects found.
                        </td>
                    </tr>
                    @endif

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {

        // SEARCH SUBJECT AND SUB SUBJECT
        $('#subSubjectSearch').on('keyup', function() {

            let keyword = $(this).val().toLowerCase();

            $('#subSubjectTable tbody tr.subject-row').each(function() {

                let rowText = $(this).text().toLowerCase();

                $(this).toggle(rowText.includes(keyword));

            });

        });

    });

</script>
@endpush
