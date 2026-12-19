@extends('layouts.app')

@section('title', 'កែប្រែបន្ទប់សិស្ស')

@push('styles')
<style>
    .student-room-edit {
        color: #344767;
    }

    .student-room-edit .card {
        border: 0;
        border-radius: 13px;
        box-shadow: 0 2px 14px rgba(0, 0, 0, .055);
    }

    .student-room-edit .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #495057;
        margin-bottom: 8px;
    }

    .student-room-edit .form-control,
    .student-room-edit .form-select {
        min-height: 43px;
        border-radius: 8px;
        font-size: 14px;
    }

    .student-room-edit .info-value {
        font-weight: 600;
        color: #344767;
    }

    .student-room-edit .info-label {
        color: #8392ab;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .student-room-edit .btn {
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
    }

</style>
@endpush

@section('content')

<div class="container-fluid py-4 student-room-edit">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-pencil-square text-primary me-2"></i>
                កែប្រែបន្ទប់សិស្ស
            </h3>

            <p class="text-muted mb-0">
                កែប្រែបន្ទប់សម្រាប់សិស្សដែលបានចាត់រួច
            </p>
        </div>

        <a href="{{ route('studentroom.index', [
            'class_type' => $classTypeCode,
            'academic_year_id' => $studentRoom->studentClass->academic_year_id
        ]) }}" class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            ត្រឡប់ក្រោយ

        </a>

    </div>


    <form id="studentRoomEditForm">

        @csrf

        <input type="hidden" name="student_room_id" value="{{ $studentRoom->student_room_id }}">

        {{-- STUDENT INFORMATION --}}
        <div class="card mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-person-vcard text-primary me-2"></i>
                    ព័ត៌មានសិស្ស
                </h5>
            </div>

            <div class="card-body p-3 p-md-4">

                <div class="row g-4">

                    <div class="col-md-3">
                        <div class="info-label">លេខកូដសិស្ស</div>
                        <div class="info-value">
                            {{ $studentRoom->studentClass->student->student_code ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="info-label">ឈ្មោះសិស្ស</div>
                        <div class="info-value">
                            {{ $studentRoom->studentClass->student->name_kh ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="info-label">ប្រភេទថ្នាក់</div>
                        <div class="info-value">
                            {{ $studentRoom->studentClass->schoolClass->classType->name ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="info-label">ថ្នាក់រៀន</div>
                        <div class="info-value">
                            {{ $studentRoom->studentClass->schoolClass->class_name ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="info-label">ឆ្នាំសិក្សា</div>
                        <div class="info-value">
                            {{ $studentRoom->studentClass->academicYear->year_name ?? '-' }}
                        </div>
                    </div>

                </div>

            </div>

        </div>


        {{-- ROOM --}}
        <div class="card">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-door-open text-primary me-2"></i>
                    ព័ត៌មានបន្ទប់
                </h5>
            </div>

            <div class="card-body p-3 p-md-4">

                <div class="row">

                    <div class="col-lg-6">

                        <label class="form-label">
                            ជ្រើសបន្ទប់
                        </label>

                        <select name="room_id" id="editRoomSelect" class="form-select" required>

                            <option value="">ជ្រើសបន្ទប់</option>

                            @foreach($rooms as $room)

                            <option value="{{ $room->room_id }}" {{ $studentRoom->room_id == $room->room_id ? 'selected' : '' }}>
                                {{ $room->room_name }}
                            </option>

                            @endforeach

                        </select>

                    </div>

                </div>

            </div>

            <div class="card-footer bg-white py-3">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('studentroom.index', [
                        'class_type' => $classTypeCode,
                        'academic_year_id' => $studentRoom->studentClass->academic_year_id
                    ]) }}" class="btn btn-outline-secondary">

                        បោះបង់

                    </a>

                    <button type="submit" class="btn btn-primary" id="updateStudentRoomBtn">

                        <i class="bi bi-save me-1"></i>
                        រក្សាទុកការកែប្រែ

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection


@push('scripts')

<script src="{{ asset('js/api/studentroom_api.js') }}"></script>
<script src="{{ asset('js/cud/studentroom_cud.js') }}"></script>

{{-- <script>
    window.STUDENT_ROOM_CONFIG = {
        mode: 'edit'
        , studentRoomId: @json($studentRoom - > student_room_id)
        , indexUrl: @json(route('studentroom.index'))
        , classType: @json($classTypeCode)
        , academicYearId: @json($studentRoom - > studentClass - > academic_year_id)
    };

    document.addEventListener('DOMContentLoaded', function() {
        StudentRoomCUD.initEditForm();
    });

</script> --}}

@endpush
