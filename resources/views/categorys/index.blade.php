
@extends('layouts.app')

@section('title', 'Manage Categories')

@section('content')

<div class="container-fluid py-4">

    <!-- PAGE HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Manage Categories</h3>
        <p class="text-muted mb-0">
            Manage student types, student stays and academic years
        </p>
    </div>

    <!-- TABS -->
    <ul class="nav nav-tabs mb-4" role="tablist">

        <li class="nav-item">
            <button class="nav-link active"
                    data-bs-toggle="tab"
                    data-bs-target="#studentTypeTab"
                    type="button">
                <i class="bi bi-people"></i>
                Student Type
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#studentStayTab"
                    type="button">
                <i class="bi bi-house"></i>
                Student Stay
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#academicYearTab"
                    type="button">
                <i class="bi bi-calendar-event"></i>
                Academic Year
            </button>
        </li>

    </ul>

    <div class="tab-content">

        <!-- ========================= -->
        <!-- STUDENT TYPE -->
        <!-- ========================= -->
        <div class="tab-pane fade show active" id="studentTypeTab">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Student Type</h5>

                    <button class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#studentTypeModal"
                            onclick="resetStudentTypeForm()">
                        <i class="bi bi-plus-lg"></i> Add Student Type
                    </button>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <input type="text"
                               id="searchStudentType"
                               class="form-control"
                               placeholder="Search student type...">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="80">No</th>
                                    <th>Student Type</th>
                                    <th width="150">Action</th>
                                </tr>
                            </thead>

                            <tbody id="studentTypeTable">
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        Loading...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>


        <!-- ========================= -->
        <!-- STUDENT STAY -->
        <!-- ========================= -->
        <div class="tab-pane fade" id="studentStayTab">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Student Stay</h5>

                    <button class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#studentStayModal"
                            onclick="resetStudentStayForm()">
                        <i class="bi bi-plus-lg"></i> Add Student Stay
                    </button>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <input type="text"
                               id="searchStudentStay"
                               class="form-control"
                               placeholder="Search student stay...">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="80">No</th>
                                    <th>Student Stay</th>
                                    <th width="150">Action</th>
                                </tr>
                            </thead>

                            <tbody id="studentStayTable">
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        Loading...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>


        <!-- ========================= -->
        <!-- ACADEMIC YEAR -->
        <!-- ========================= -->
        <div class="tab-pane fade" id="academicYearTab">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Academic Year</h5>

                    <button class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#academicYearModal"
                            onclick="resetAcademicYearForm()">
                        <i class="bi bi-plus-lg"></i> Add Academic Year
                    </button>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <input type="text"
                               id="searchAcademicYear"
                               class="form-control"
                               placeholder="Search academic year...">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="70">No</th>
                                    <th>Academic Year</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Status</th>
                                    <th width="150">Action</th>
                                </tr>
                            </thead>

                            <tbody id="academicYearTable">
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Loading...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>


<!-- ========================= -->
<!-- STUDENT TYPE MODAL -->
<!-- ========================= -->
<div class="modal fade" id="studentTypeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="studentTypeForm">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="studentTypeModalTitle">
                        Add Student Type
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="student_type_id">

                    <div class="mb-3">
                        <label class="form-label">Student Type Name</label>
                        <input type="text"
                               name="name"
                               id="student_type_name"
                               class="form-control"
                               maxlength="100"
                               required>
                    </div>

                    <div id="studentTypeErrors"
                         class="alert alert-danger d-none"></div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn btn-primary"
                            id="btnSaveStudentType">
                        <i class="bi bi-save"></i> Save
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- ========================= -->
<!-- STUDENT STAY MODAL -->
<!-- ========================= -->
<div class="modal fade" id="studentStayModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="studentStayForm">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="studentStayModalTitle">
                        Add Student Stay
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="student_stay_id">

                    <div class="mb-3">
                        <label class="form-label">Student Stay Name</label>
                        <input type="text"
                               name="name"
                               id="student_stay_name"
                               class="form-control"
                               maxlength="100"
                               required>
                    </div>

                    <div id="studentStayErrors"
                         class="alert alert-danger d-none"></div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn btn-primary"
                            id="btnSaveStudentStay">
                        <i class="bi bi-save"></i> Save
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- ========================= -->
<!-- ACADEMIC YEAR MODAL -->
<!-- ========================= -->
<div class="modal fade" id="academicYearModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="academicYearForm">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="academicYearModalTitle">
                        Add Academic Year
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="academic_year_id">

                    <div class="mb-3">
                        <label class="form-label">Academic Year</label>
                        <input type="text"
                               name="year_name"
                               id="year_name"
                               class="form-control"
                               placeholder="Example: 2026-2027"
                               maxlength="20"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Start Date</label>
                        <input type="date"
                               name="start_date"
                               id="start_date"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">End Date</label>
                        <input type="date"
                               name="end_date"
                               id="end_date"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status"
                                id="academic_year_status"
                                class="form-select"
                                required>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <div id="academicYearErrors"
                         class="alert alert-danger d-none"></div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn btn-primary"
                            id="btnSaveAcademicYear">
                        <i class="bi bi-save"></i> Save
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection


@push('scripts')

    {{-- API --}}
    <script src="{{ asset('js/api/student_type_api.js') }}"></script>
    <script src="{{ asset('js/api/student_stay_api.js') }}"></script>
    <script src="{{ asset('js/api/academic_year_api.js') }}"></script>

    {{-- CUD --}}
    <script src="{{ asset('js/cud/student_type_cud.js') }}"></script>
    <script src="{{ asset('js/cud/student_stay_cud.js') }}"></script>
    <script src="{{ asset('js/cud/academic_year_cud.js') }}"></script>

@endpush
    