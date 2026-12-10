@extends('layouts.app')

@section('title', 'ចាត់សិស្សចូលបន្ទប់')

@push('styles')
<style>
    .student-room-create {
        color: #344767;
    }

    .student-room-create .card {
        border: 0;
        border-radius: 13px;
        box-shadow: 0 2px 14px rgba(0, 0, 0, .055);
    }

    .student-room-create .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #495057;
        margin-bottom: 8px;
    }

    .student-room-create .form-control,
    .student-room-create .form-select {
        min-height: 43px;
        border-radius: 8px;
        font-size: 14px;
    }

    .student-room-create .student-list {
        max-height: 480px;
        overflow-y: auto;
    }

    .student-room-create .student-item {
        border-bottom: 1px solid #edf0f5;
        padding: 12px 15px;
    }

    .student-room-create .student-item:last-child {
        border-bottom: 0;
    }

    .student-room-create .student-item:hover {
        background: #f8faff;
    }

    .student-room-create .student-code {
        color: #4e73df;
        font-size: 13px;
        font-weight: 700;
    }

    .student-room-create .btn {
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
    }

</style>
@endpush

@section('content')

<div class="container-fluid py-4 student-room-create">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-people-fill text-primary me-2"></i>
                ចាត់សិស្សច្រើនចូលបន្ទប់
            </h3>

            <p class="text-muted mb-0">
                ជ្រើសថ្នាក់ បន្ទប់ និងសិស្សដែលត្រូវចាត់
            </p>
        </div>

        <a href="{{ route('studentroom.index', [
            'class_type' => $classTypeCode,
            'academic_year_id' => $selectedAcademicYearId
        ]) }}" class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            ត្រឡប់ក្រោយ

        </a>

    </div>


    <form id="studentRoomBulkForm">

        @csrf

        <input type="hidden" name="class_type" value="{{ $classTypeCode }}">

        {{-- FILTER CARD --}}
        <div class="card mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-funnel text-primary me-2"></i>
                    ព័ត៌មានថ្នាក់ និងបន្ទប់
                </h5>
            </div>

            <div class="card-body p-3 p-md-4">

                <div class="row g-3">

                    {{-- CLASS TYPE --}}
                    <div class="col-lg-3 col-md-6">

                        <label class="form-label">ប្រភេទថ្នាក់</label>

                        <select id="classTypeSelect" class="form-select" required>

                            @foreach($classTypes as $type)

                            <option value="{{ $type->code }}" {{ $classTypeCode == $type->code ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- YEAR --}}
                    <div class="col-lg-3 col-md-6">

                        <label class="form-label">ឆ្នាំសិក្សា</label>

                        <select name="academic_year_id" id="academicYearSelect" class="form-select" required>

                            <option value="">ជ្រើសឆ្នាំសិក្សា</option>

                            @foreach($academicYears as $year)

                            <option value="{{ $year->academic_year_id }}" {{ $selectedAcademicYearId == $year->academic_year_id ? 'selected' : '' }}>
                                {{ $year->year_name }}
                                @if($year->status == 1)
                                (ឆ្នាំសកម្ម)
                                @endif
                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- SCHOOL CLASS --}}
                    <div class="col-lg-3 col-md-6">

                        <label class="form-label">ថ្នាក់រៀន</label>

                        <select name="schoolclass_id" id="schoolClassSelect" class="form-select" required>

                            <option value="">ជ្រើសថ្នាក់រៀន</option>

                            @foreach($schoolClasses as $class)

                            <option value="{{ $class->schoolclass_id }}">
                                {{ $class->class_name }}
                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- ROOM --}}
                    <div class="col-lg-3 col-md-6">

                        <label class="form-label">បន្ទប់</label>

                        <select name="room_id" id="roomSelect" class="form-select" required disabled>

                            <option value="">ជ្រើសថ្នាក់រៀនជាមុន</option>

                        </select>

                    </div>

                </div>

            </div>

        </div>


        {{-- STUDENT LIST --}}
        <div class="card">

            <div class="card-header bg-white py-3">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <div>
                        <h5 class="fw-bold mb-1">
                            <i class="bi bi-person-check text-primary me-2"></i>
                            បញ្ជីសិស្ស
                        </h5>

                        <small class="text-muted">
                            សិស្សដែលបានចាត់ចូលថ្នាក់ និងឆ្នាំសិក្សាដែលបានជ្រើស
                        </small>
                    </div>

                    <span class="badge bg-primary fs-6">
                        បានជ្រើស <span id="selectedCount">0</span> នាក់
                    </span>

                </div>

            </div>


            <div class="card-body">

                <div class="row g-3 align-items-end mb-3">

                    <div class="col-md-6">

                        <label class="form-label">ស្វែងរកសិស្ស</label>

                        <input type="text" id="studentSearch" class="form-control" placeholder="លេខកូដ ឬឈ្មោះសិស្ស..." autocomplete="off">

                    </div>

                    <div class="col-md-6 d-flex gap-2">

                        <button type="button" class="btn btn-outline-primary" id="selectAllStudents">

                            <i class="bi bi-check-all me-1"></i>
                            ជ្រើសទាំងអស់

                        </button>

                        <button type="button" class="btn btn-outline-secondary" id="clearAllStudents">

                            <i class="bi bi-x-circle me-1"></i>
                            ដោះជម្រើសទាំងអស់

                        </button>

                    </div>

                </div>


                <div id="studentList" class="student-list border rounded">

                    <div class="text-center text-muted py-5">
                        <i class="bi bi-info-circle fs-3"></i>
                        <p class="mt-2 mb-0">
                            សូមជ្រើសឆ្នាំសិក្សា និងថ្នាក់រៀនជាមុន
                        </p>
                    </div>

                </div>

                <div id="studentListMessage" class="small text-muted mt-2"></div>

            </div>


            <div class="card-footer bg-white py-3">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('studentroom.index', [
                        'class_type' => $classTypeCode,
                        'academic_year_id' => $selectedAcademicYearId
                    ]) }}" class="btn btn-outline-secondary">

                        បោះបង់

                    </a>

                    <button type="submit" id="saveStudentRoomBtn" class="btn btn-primary">

                        <i class="bi bi-save me-1"></i>
                        រក្សាទុកការចាត់បន្ទប់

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

<script>
    window.STUDENT_ROOM_CONFIG = {
        mode: 'create'
        , indexUrl: @json(route('studentroom.index'))
        , classType: @json($classTypeCode)
        , academicYearId: @json($selectedAcademicYearId)
        , oldSchoolClassId: null
    };

    document.addEventListener('DOMContentLoaded', function() {
        StudentRoomCUD.initBulkForm();
    });

</script>

@endpush
