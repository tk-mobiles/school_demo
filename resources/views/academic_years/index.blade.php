@extends('layouts.app')

@section('title', 'Academic Years')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Academic Years</h4>
            <small class="text-muted">Manage academic years</small>
        </div>
        <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#academicYearModal"
                onclick="resetAcademicYearForm()">
            <i class="bi bi-plus-lg"></i> Add Academic Year
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="text"
                           id="searchAcademicYear"
                           class="form-control"
                           placeholder="Search academic years...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">No</th>
                            <th>Academic Year</th>
                            <th style="width: 130px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="academicYearTable">
                        @forelse ($academicYears ?? [] as $index => $academicYear)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $academicYear->name }}</td>
                                <td>
                                    <button type="button"
                                            class="btn btn-sm btn-warning btn-edit-academic-year"
                                            data-id="{{ $academicYear->academic_year_id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button type="button"
                                            class="btn btn-sm btn-danger btn-delete-academic-year"
                                            data-id="{{ $academicYear->academic_year_id }}"
                                            data-name="{{ $academicYear->name }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="3" class="text-center text-muted">
                                    No academic years found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="academicYearModal" tabindex="-1" aria-labelledby="academicYearModalTitle" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="academicYearForm">
                @csrf
                <input type="hidden" id="academic_year_id" name="academic_year_id">

                <div class="modal-header">
                    <h5 class="modal-title" id="academicYearModalTitle">Add Academic Year</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div id="academicYearErrors" class="alert alert-danger d-none" role="alert"></div>

                    <div class="mb-3">
                        <label for="academic_year_name" class="form-label">Academic Year Name</label>
                        <input type="text"
                               id="academic_year_name"
                               name="name"
                               class="form-control"
                               placeholder="e.g. 2026-2027"
                               maxlength="100"
                               required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" id="btnSaveAcademicYear" class="btn btn-primary">
                        <i class="bi bi-save"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.ACADEMIC_YEAR_INDEX_URL = @json(route('academic-years.index'));
</script>
<script src="{{ asset('js/academic-year-api.js') }}"></script>
<script src="{{ asset('js/academic-year.js') }}"></script>
@endpush
