@extends('layouts.app')

@section('title', 'Student Stays')

@section('content')

<div class="container-fluid py-4">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Student Stays</h3>
            <p class="text-muted mb-0">Manage student stays</p>
        </div>

        <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#studentStayModal"
                onclick="resetStudentStayForm()">
            <i class="bi bi-plus-lg"></i> Add Student Stay
        </button>
    </div>

    <!-- TABLE CARD -->
    <div class="card shadow-sm border-0">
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
                            <th width="160">Action</th>
                        </tr>
                    </thead>

                    <tbody id="studentStayTable">
                        @forelse ($studentStays ?? [] as $index => $stay)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $stay->name }}</td>
                                <td>
                                    <button type="button"
                                            class="btn btn-sm btn-warning"
                                            onclick="editStudentStay({{ $stay->student_stay_id }})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button type="button"
                                            class="btn btn-sm btn-danger"
                                            onclick="removeStudentStay({{ $stay->student_stay_id }}, @json($stay->name))">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="3" class="text-center text-muted">
                                    Loading...
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<!-- STUDENT STAY MODAL -->
<div class="modal fade" id="studentStayModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="studentStayForm">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="studentStayModalTitle">
                        Add Student Stay
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="student_stay_id" name="student_stay_id">

                    <div class="mb-3">
                        <label for="student_stay_name" class="form-label">Student Stay Name</label>
                        <input type="text"
                               name="name"
                               id="student_stay_name"
                               class="form-control"
                               maxlength="100"
                               required>
                    </div>

                    <div id="studentStayErrors" class="alert alert-danger d-none"></div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary" id="btnSaveStudentStay">
                        <i class="bi bi-save"></i> Save
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/api/student_stay_api.js') }}"></script>
    <script src="{{ asset('js/cud/student_stay_cud.js') }}"></script>
@endpush
