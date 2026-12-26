@extends('layouts.app')

@section('title', 'គ្រប់គ្រងកម្រិតថ្នាក់')

@section('content')

<div class="modal fade" id="studentStayModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="studentStayForm">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="studentStayModalTitle">
                        Add Student Stay
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="student_stay_id">

                    <div class="mb-3">
                        <label class="form-label">Student Stay Name</label>
                        <input type="text" name="name" id="student_stay_name" class="form-control" maxlength="100" required>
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
