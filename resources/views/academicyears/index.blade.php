@extends('layouts.app')

@section('title', 'គ្រប់គ្រងឆ្នាំសិក្សា')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/academic_year/index.css') }}">
@endpush

@section('content')

<div class="container-fluid academic-year-page py-4">

    {{-- PAGE HEADER --}}
    <div class="academic-header">

        <div class="academic-header-info">
            <div class="academic-title-icon">
                <i class="bi bi-calendar3"></i>
            </div>

            <div>
                <h3 class="academic-title">
                    គ្រប់គ្រងឆ្នាំសិក្សា
                </h3>

                <p class="academic-subtitle">
                    គ្រប់គ្រង និងតាមដានព័ត៌មានឆ្នាំសិក្សារបស់សាលា
                </p>
            </div>
        </div>

        <button type="button" class="btn-add-academic" data-bs-toggle="modal" data-bs-target="#academicYearModal" onclick="resetAcademicYearForm()">
            <i class="bi bi-plus-lg"></i>
            <span>បន្ថែមឆ្នាំសិក្សា</span>
        </button>

    </div>


    {{-- TABLE CARD --}}
    <div class="academic-card">

        <div class="academic-card-header">

            <div class="academic-card-heading">

                <div class="academic-heading-icon">
                    <i class="bi bi-calendar-week"></i>
                </div>

                <div>
                    <h5>បញ្ជីឆ្នាំសិក្សា</h5>
                    <span>ព័ត៌មានឆ្នាំសិក្សាទាំងអស់ក្នុងប្រព័ន្ធ</span>
                </div>

            </div>

            {{-- SEARCH --}}
            <div class="academic-search">

                <i class="bi bi-search"></i>

                <input type="text" id="searchAcademicYear" placeholder="ស្វែងរកឆ្នាំសិក្សា..." autocomplete="off">

            </div>

        </div>


        {{-- TABLE --}}
        <div class="table-responsive academic-table-wrapper">

            <table class="table academic-table align-middle mb-0">

                <thead>
                    <tr>
                        <th class="text-center academic-col-number">
                            ល.រ
                        </th>

                        <th>ឆ្នាំសិក្សា</th>

                        <th>ថ្ងៃចាប់ផ្ដើម</th>

                        <th>ថ្ងៃបញ្ចប់</th>

                        <th class="text-center academic-col-actions">
                            សកម្មភាព
                        </th>
                    </tr>
                </thead>

                <tbody id="academicYearTable"></tbody>

            </table>

        </div>

    </div>

</div>


{{-- ACADEMIC YEAR MODAL --}}
<div class="modal fade academic-modal" id="academicYearModal" tabindex="-1" aria-labelledby="academicYearModalTitle" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            <form id="academicYearForm">

                @csrf

                {{-- MODAL HEADER --}}
                <div class="modal-header">

                    <div class="academic-modal-heading">

                        <div class="academic-modal-icon">
                            <i class="bi bi-calendar-plus"></i>
                        </div>

                        <div>
                            <h5 class="modal-title" id="academicYearModalTitle">
                                បន្ថែមឆ្នាំសិក្សា
                            </h5>

                            <p class="modal-subtitle mb-0">
                                បញ្ចូលព័ត៌មានឆ្នាំសិក្សារបស់សាលា
                            </p>
                        </div>

                    </div>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                </div>


                {{-- MODAL BODY --}}
                <div class="modal-body">

                    <input type="hidden" name="academic_year_id" id="academic_year_id">

                    {{-- YEAR NAME --}}
                    <div class="mb-4">

                        <label for="year_name" class="form-label">
                            ឆ្នាំសិក្សា
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="year_name" id="year_name" class="form-control academic-input" placeholder="ឧ. 2026-2027" maxlength="20" required>

                    </div>


                    {{-- START DATE / END DATE --}}
                    <div class="row">

                        <div class="col-md-6 mb-4">

                            <label for="start_date" class="form-label">
                                ថ្ងៃចាប់ផ្ដើម
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="start_date" id="start_date" class="form-control academic-input datetimepicker" placeholder="YYYY-MM-DD" autocomplete="off" required>

                        </div>

                        <div class="col-md-6 mb-4">

                            <label for="end_date" class="form-label">
                                ថ្ងៃបញ្ចប់
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="end_date" id="end_date" class="form-control academic-input datetimepicker" placeholder="YYYY-MM-DD" autocomplete="off" required>

                        </div>

                    </div>


                    {{-- VALIDATION ERRORS --}}
                    <div id="academicYearErrors" class="alert alert-danger d-none" role="alert"></div>

                </div>


                {{-- MODAL FOOTER --}}
                <div class="modal-footer">

                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i>
                        បោះបង់
                    </button>

                    <button type="submit" class="btn-modal-save" id="btnSaveAcademicYear">
                        <i class="bi bi-save"></i>
                        រក្សាទុក
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection


@push('scripts')
<script src="{{ asset('js/api/academic_year_api.js') }}"></script>
<script src="{{ asset('js/cud/academic_year_cud.js') }}"></script>
@endpush
