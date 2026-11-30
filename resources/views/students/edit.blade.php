
@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">
            <i class="bi bi-pencil-square"></i> Edit Student
        </h3>

        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div id="studentFormErrors" class="alert alert-danger d-none"></div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form id="studentEditForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <input type="hidden" id="student_id" value="{{ $student->id }}">

                <h5 class="mb-3 text-primary">
                    <i class="bi bi-person-fill"></i> Student Information
                </h5>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Student Code</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $student->student_code }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Student Name (Khmer)</label>
                        <input type="text"
                               name="name_kh"
                               class="form-control"
                               value="{{ $student->name_kh }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Student Name (Arabic)</label>
                        <input type="text"
                               name="name_arab"
                               class="form-control"
                               value="{{ $student->name_arab }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Date of Birth</label>
                        <input type="date"
                               name="dob"
                               class="form-control"
                               value="{{ $student->dob }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Place of Birth</label>
                        <input type="text"
                               name="pob"
                               class="form-control"
                               value="{{ $student->pob }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="{{ $student->phone }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Student Type</label>
                        <select name="student_type_id" class="form-select" required>
                            <option value="">Select Student Type</option>
                            @foreach($studentTypes as $type)
                                <option value="{{ $type->student_type_id }}"
                                    {{ $student->student_type_id == $type->student_type_id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Student Stay</label>
                        <select name="student_stay_id" class="form-select" required>
                            <option value="">Select Student Stay</option>
                            @foreach($studentStays as $stay)
                                <option value="{{ $stay->student_stay_id }}"
                                    {{ $student->student_stay_id == $stay->student_stay_id ? 'selected' : '' }}>
                                    {{ $stay->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Father Name</label>
                        <input type="text"
                               name="father_name"
                               class="form-control"
                               value="{{ $student->father_name }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Mother Name</label>
                        <input type="text"
                               name="mother_name"
                               class="form-control"
                               value="{{ $student->mother_name }}">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Address</label>
                        <textarea name="address"
                                  class="form-control"
                                  rows="3">{{ $student->address }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Student Image</label>
                        <input type="file"
                               name="image"
                               class="form-control"
                               accept="image/*">

                        @if($student->image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $student->image) }}"
                                     width="100"
                                     class="rounded border"
                                     alt="Student Image">
                            </div>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ $student->status == 1 ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ $student->status == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('students.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" id="btnUpdate" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Student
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
