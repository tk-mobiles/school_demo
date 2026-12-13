@extends('layouts.app')

@section('title', 'Student Type')

@section('content')

<div class="container-fluid py-4"
     id="studentTypePage"
     data-list-url="{{ route('student-types.api.index') }}"
     data-store-url="{{ route('student-types.store') }}"
     data-base-url="{{ url('/student-types') }}">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Student Type</h3>
            <p class="text-muted mb-0">Manage student types</p>
        </div>

        <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#studentTypeModal"
                onclick="resetStudentTypeForm()">
            <i class="bi bi-plus-lg"></i> Add Student Type
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="mb-3">
                <input type="text"
                       id="searchStudentType"
                       class="form-control"
                       placeholder="Search student type..."
                       autocomplete="off">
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

<div class="modal fade" id="studentTypeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="studentTypeForm">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="studentTypeModalTitle">
                        Add Student Type
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="student_type_id" name="id">

                    <div class="mb-3">
                        <label for="student_type_name" class="form-label">Student Type Name</label>
                        <input type="text"
                               name="name"
                               id="student_type_name"
                               class="form-control"
                               maxlength="100"
                               required>
                    </div>

                    <div id="studentTypeErrors" class="alert alert-danger d-none"></div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary" id="btnSaveStudentType">
                        <i class="bi bi-save"></i> Save
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/api/student_type_api.js') }}"></script>
    <script src="{{ asset('js/cud/student_type_cud.js') }}"></script>
@endpush