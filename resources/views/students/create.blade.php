
@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Add New Student</h3>
            <p class="text-muted mb-0">Register a new student</p>
        </div>

        <a href="{{ route('students.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <!-- ERROR MESSAGE -->
    <div id="studentFormErrors"
         class="alert alert-danger d-none"></div>

    <!-- STUDENT FORM -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form id="studentCreateForm"
                  enctype="multipart/form-data">

                @csrf

                <!-- =========================
                     STUDENT INFORMATION
                ========================== -->
                <h5 class="mb-3 text-primary">
                    <i class="bi bi-person-fill"></i>
                    Student Information
                </h5>

                <div class="row g-3 text-start">

                    <div class="col-md-6">
                        <label class="form-label">Student Code</label>
                        <input type="text"
                               id="student_code"
                               name="student_code"
                               class="form-control"
                               value="{{ $studentCode }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Khmer Name</label>
                        <input type="text"
                               id="name_kh"
                               name="name_kh"
                               class="form-control"
                               placeholder="Enter Khmer name"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Arabic Name</label>
                        <input type="text"
                               id="name_arab"
                               name="name_arab"
                               class="form-control"
                               placeholder="Enter Arabic name">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Date of Birth</label>
                        <input type="date"
                               id="dob"
                               name="dob"
                               class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Place of Birth</label>
                        <input type="text"
                               id="pob"
                               name="pob"
                               class="form-control"
                               placeholder="Enter place of birth">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text"
                               id="phone"
                               name="phone"
                               class="form-control"
                               placeholder="Enter phone">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Student Type</label>
                        <select id="student_type_id"
                                name="student_type_id"
                                class="form-select"
                                required>
                            <option value="">Select Student Type</option>

                            @foreach($studentTypes as $type)
                                <option value="{{ $type->student_type_id }}">
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Student Stay</label>
                        <select id="student_stay_id"
                                name="student_stay_id"
                                class="form-select"
                                required>
                            <option value="">Select Student Stay</option>

                            @foreach($studentStays as $stay)
                                <option value="{{ $stay->student_stay_id }}">
                                    {{ $stay->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Father Name</label>
                        <input type="text"
                               id="father_name"
                               name="father_name"
                               class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Mother Name</label>
                        <input type="text"
                               id="mother_name"
                               name="mother_name"
                               class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <textarea id="address"
                                  name="address"
                                  class="form-control"
                                  rows="2"
                                  placeholder="Enter address"></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Student Image</label>
                        <input type="file"
                               id="image"
                               name="image"
                               class="form-control"
                               accept="image/png,image/jpeg">
                    </div>

                </div>

                <hr class="my-4">

                <!-- =========================
                     ENROLLMENT INFORMATION
                ========================== -->
                <h5 class="mb-3 text-primary">
                    <i class="bi bi-journal-check"></i>
                    Enrollment Information
                </h5>

                <div class="row g-3 text-start">

                    <div class="col-md-6">
                        <label class="form-label">Academic Year</label>
                        <select id="academic_year_id"
                                name="academic_year_id"
                                class="form-select"
                                required>
                            <option value="">Select Academic Year</option>

                            @foreach($academicYears as $year)
                                <option value="{{ $year->academic_year_id }}">
                                    {{ $year->year_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Enrollment Date</label>
                        <input type="date"
                               id="enrollment_date"
                               name="enrollment_date"
                               class="form-control"
                               value="{{ date('Y-m-d') }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Enrollment Status</label>
                        <select id="enrollment_status"
                                name="enrollment_status"
                                class="form-select"
                                required>
                            <option value="Pending">Pending</option>
                            <option value="Active">Active</option>
                        </select>
                    </div>

                </div>

                <hr class="my-4">

                <!-- BUTTONS -->
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('students.index') }}"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit"
                            id="btnSave"
                            class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        Save Student
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/student_api.js') }}"></script>
<script src="{{ asset('js/cud/student_cud.js') }}"></script>
@endpush
