@extends('layouts.app')

@section('title', 'គ្រប់គ្រងបន្ទប់សិស្ស')

@push('styles')
<style>
    .student-room-page {
        color: #344767;
    }

    .student-room-page .page-title {
        font-size: 23px;
        font-weight: 700;
    }

    .student-room-page .page-subtitle {
        font-size: 14px;
        color: #8392ab;
    }

    .student-room-page .card {
        border: 1px solid #e3e8ef;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .student-room-page .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #344767;
    }

    .student-room-page .form-control,
    .student-room-page .form-select {
        min-height: 40px;
        font-size: 14px;
        border-color: #d2d6da;
    }

    .student-room-page .form-control:focus,
    .student-room-page .form-select:focus {
        border-color: #5e72e4;
        box-shadow: 0 0 0 2px rgba(94, 114, 228, 0.12);
    }

    .student-room-page .student-room-class-type {
        min-width: 100px;
        font-size: 14px;
        font-weight: 600;
    }

    .student-room-page .table {
        margin-bottom: 0;
        vertical-align: middle;
    }

    .student-room-page .table th {
        padding: 13px 12px;
        background: #f6f9fc;
        color: #344767;
        font-size: 14px;
        font-weight: 700;
        white-space: nowrap;
        border: 1px solid #dee2e6;
    }

    .student-room-page .table td {
        padding: 12px;
        font-size: 14px;
        border: 1px solid #dee2e6;
    }

    .student-room-page .table tbody tr:hover {
        background: #f8f9fe;
    }

    .student-room-page .btn-sm {
        font-size: 13px;
    }

    .student-room-page .empty-state {
        padding: 35px 15px;
        color: #8392ab;
        font-size: 14px;
        text-align: center;
    }

    .student-room-page .pagination {
        margin-bottom: 0;
    }

    .student-room-page .pagination .page-link {
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .student-room-page .page-title {
            font-size: 20px;
        }

        .student-room-page .filter-actions {
            width: 100%;
        }

        .student-room-page .filter-actions .form-control,
        .student-room-page .filter-actions .form-select {
            width: 100%;
        }
    }

</style>
@endpush

@section('content')

<div class="container-fluid py-4 student-room-page" id="studentRoomPage" data-class-type="{{ $classTypeCode }}" data-default-year="{{ $selectedAcademicYearId }}" data-default-class="{{ $selectedSchoolClassId }}" data-default-room="{{ $selectedRoomId }}">

    {{-- PAGE HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="page-title mb-1">
                គ្រប់គ្រងបន្ទប់សិស្ស
            </h4>

            <p class="page-subtitle mb-0">
                គ្រប់គ្រងការចាត់បន្ទប់សម្រាប់សិស្សតាមឆ្នាំសិក្សា និងថ្នាក់រៀន
            </p>
        </div>

        <a href="{{ route('studentroom.create', [
            'class_type' => $classTypeCode,
            'academic_year_id' => $selectedAcademicYearId,
            'schoolclass_id' => $selectedSchoolClassId
        ]) }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            បញ្ចូលសិស្សក្នុងបន្ទប់
        </a>
    </div>

    {{-- CLASS TYPE BUTTONS --}}
    <div class="d-flex flex-wrap gap-2 mb-3">

        @foreach($classTypes as $classType)
        <button type="button" class="btn student-room-class-type {{ $classTypeCode === $classType->code ? 'btn-primary' : 'btn-outline-primary' }}" data-class-type="{{ $classType->code }}">

            <i class="bi bi-book me-1"></i>

            {{ $classType->code === 'KH' ? 'ខ្មែរ' : ($classType->code === 'AR' ? 'អារ៉ាប់' : $classType->name) }}
        </button>
        @endforeach

    </div>

    {{-- FILTER CARD --}}
    <div class="card mb-4">
        <div class="card-body">
            <form id="studentRoomFilterForm">

                <input type="hidden" id="studentRoomClassType" value="{{ $classTypeCode }}">

                <div class="row g-3 align-items-end">

                    {{-- SEARCH --}}
                    <div class="col-lg-3 col-md-6">
                        <label for="studentRoomSearch" class="form-label">
                            ស្វែងរក
                        </label>

                        <input type="text" class="form-control" id="studentRoomSearch" placeholder="លេខកូដ ឬឈ្មោះសិស្ស">
                    </div>

                    {{-- ACADEMIC YEAR --}}
                    <div class="col-lg-3 col-md-6">
                        <label for="studentRoomYear" class="form-label">
                            ឆ្នាំសិក្សា
                        </label>

                        <select class="form-select" id="studentRoomYear">
                            <option value=""></option>

                            @foreach($academicYears as $year)
                            <option value="{{ $year->academic_year_id }}" {{ (string) $selectedAcademicYearId === (string) $year->academic_year_id ? 'selected' : '' }}>
                                {{ $year->year_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- SCHOOL CLASS --}}
                    <div class="col-lg-3 col-md-6">
                        <label for="studentRoomSchoolClass" class="form-label">
                            ថ្នាក់រៀន
                        </label>

                        <select class="form-select" id="studentRoomSchoolClass">
                            <option value=""></option>

                            @foreach($schoolClasses as $schoolClass)
                            <option value="{{ $schoolClass->schoolclass_id }}" {{ (string) $selectedSchoolClassId === (string) $schoolClass->schoolclass_id ? 'selected' : '' }}>

                                {{ $schoolClass->classLevel->level_name_kh ?? $schoolClass->classLevel->level_name ?? '' }}
                                {{ $schoolClass->class_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- ROOM --}}
                    <div class="col-lg-3 col-md-6">
                        <label for="studentRoomRoom" class="form-label">
                            បន្ទប់
                        </label>

                        <select class="form-select" id="studentRoomRoom">
                            <option value=""></option>

                            @foreach($rooms as $room)
                            <option value="{{ $room->room_id }}" {{ (string) $selectedRoomId === (string) $room->room_id ? 'selected' : '' }}>
                                {{ $room->room_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- STUDENT TABLE --}}
    <div class="card">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold" style="font-size: 16px;">
                <i class="bi bi-people me-2 text-primary"></i>
                បញ្ជីសិស្សក្នុងបន្ទប់
            </h5>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 70px;">
                            ល.រ
                        </th>

                        <th style="width: 180px;">
                            លេខកូដសិស្ស
                        </th>

                        <th>
                            ឈ្មោះសិស្ស
                        </th>

                        <th class="text-center" style="width: 150px;">
                            សកម្មភាព
                        </th>
                    </tr>
                </thead>

                <tbody id="studentRoomTableBody">

                    @forelse($studentRooms as $index => $studentRoom)
                    <tr>
                        <td class="text-center">
                            {{ $studentRooms->firstItem() + $index }}
                        </td>

                        <td>
                            {{ $studentRoom->studentClass->student->student_code ?? '' }}
                        </td>

                        <td>
                            {{ $studentRoom->studentClass->student->name_kh ?? '' }}
                        </td>

                        <td class="text-center">
                            <a href="{{ route('studentroom.edit', $studentRoom->student_room_id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-square"></i>
                                កែប្រែ
                            </a>

                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete-student-room" data-id="{{ $studentRoom->student_room_id }}">
                                <i class="bi bi-trash"></i>
                                លុប
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="empty-state">
                            មិនមានទិន្នន័យសិស្សទេ
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- AJAX PAGINATION --}}
        <div class="card-footer bg-white py-3" id="studentRoomPagination">
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/studentroom_api.js') }}"></script>
<script src="{{ asset('js/cud/studentroom_cud.js') }}"></script>
<script src="{{ asset('js/LoadDataRecord/studentroom_index.js') }}"></script>
@endpush
