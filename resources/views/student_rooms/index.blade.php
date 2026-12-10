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

    .student-room-page .filter-card,
    .student-room-page .table-card {
        border: 0;
        border-radius: 13px;
        box-shadow: 0 2px 14px rgba(0, 0, 0, .055);
        overflow: hidden;
    }

    .student-room-page .btn {
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
    }

    .student-room-page .btn-primary {
        background: #4e73df;
        border-color: #4e73df;
    }

    .student-room-page .form-label {
        color: #495057;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .student-room-page .form-control,
    .student-room-page .form-select,
    .student-room-page .input-group-text {
        min-height: 43px;
        border-radius: 8px;
        font-size: 14px;
    }

    .student-room-page .input-group-text {
        background: #f8f9fc;
    }

    .student-room-page .class-type-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .student-room-page .class-type-buttons .btn {
        min-width: 110px;
        padding: 10px 18px;
    }

    .student-room-page .table {
        font-size: 14px;
        white-space: nowrap;
    }

    .student-room-page .table thead th {
        background: #f8f9fc;
        color: #495057;
        font-weight: 700;
        padding: 15px 13px;
    }

    .student-room-page .table tbody td {
        padding: 13px;
        vertical-align: middle;
    }

    .student-room-page .student-code {
        color: #4e73df;
        font-weight: 700;
    }

    .student-room-page .room-badge {
        background: #eef2ff;
        color: #4059a8;
        padding: 6px 11px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
    }

    .student-room-page .action-btn {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        padding: 0;
    }

    .student-room-page .total-badge {
        background: #eef2ff;
        color: #4059a8;
        padding: 9px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
    }

    @media (max-width: 768px) {
        .student-room-page .page-header {
            align-items: flex-start !important;
            flex-direction: column;
            gap: 15px;
        }

        .student-room-page .page-title {
            font-size: 20px;
        }
    }

</style>
@endpush

@section('content')

<div class="container-fluid py-4 student-room-page">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 page-header">

        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-door-open text-primary me-2"></i>
                គ្រប់គ្រងបន្ទប់សិស្ស
            </h3>

            <p class="page-subtitle mb-0">
                បញ្ជីសិស្សតាមបន្ទប់ ថ្នាក់រៀន និងឆ្នាំសិក្សា
            </p>
        </div>

        <a href="{{ route('studentroom.create', [
            'class_type' => $classTypeCode,
            'academic_year_id' => $selectedAcademicYearId
        ]) }}" class="btn btn-primary d-inline-flex align-items-center">

            <i class="bi bi-people-fill me-2"></i>
            ចាត់សិស្សច្រើនចូលបន្ទប់

        </a>

    </div>


    {{-- CLASS TYPE --}}
    <div class="class-type-buttons mb-4">

        @foreach($classTypes as $classType)

        <a href="{{ route('studentroom.index', array_merge(
                request()->except('page', 'class_type', 'schoolclass_id', 'room_id'),
                ['class_type' => $classType->code]
            )) }}" class="btn {{ $classTypeCode == $classType->code
                    ? 'btn-primary'
                    : 'btn-outline-primary' }}">

            <i class="bi bi-book me-1"></i>
            {{ $classType->name }}

        </a>

        @endforeach

    </div>


    {{-- FILTER --}}
    <div class="card filter-card mb-4">

        <div class="card-body p-3 p-md-4">

            <form action="{{ route('studentroom.index') }}" method="GET" id="studentRoomFilterForm">

                <input type="hidden" name="class_type" value="{{ $classTypeCode }}">

                <div class="row g-3">

                    {{-- SEARCH --}}
                    <div class="col-lg-3 col-md-6">

                        <label class="form-label">
                            <i class="bi bi-search text-primary me-1"></i>
                            ស្វែងរកសិស្ស
                        </label>

                        <input type="text" name="search" id="studentRoomSearch" class="form-control" placeholder="លេខកូដ ឬឈ្មោះសិស្ស..." value="{{ request('search') }}" autocomplete="off">

                    </div>


                    {{-- YEAR --}}
                    <div class="col-lg-3 col-md-6">

                        <label class="form-label">
                            <i class="bi bi-calendar3 text-primary me-1"></i>
                            ឆ្នាំសិក្សា
                        </label>

                        <select name="academic_year_id" id="studentRoomYear" class="form-select">

                            <option value="">ឆ្នាំសិក្សាទាំងអស់</option>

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

                        <label class="form-label">
                            <i class="bi bi-book text-primary me-1"></i>
                            ថ្នាក់រៀន
                        </label>

                        <select name="schoolclass_id" id="studentRoomSchoolClass" class="form-select">

                            <option value="">ថ្នាក់ទាំងអស់</option>

                            @foreach($schoolClasses as $class)
                            <option value="{{ $class->schoolclass_id }}" {{ request('schoolclass_id') == $class->schoolclass_id ? 'selected' : '' }}>
                                {{ $class->class_name }}
                            </option>
                            @endforeach

                        </select>

                    </div>


                    {{-- ROOM --}}
                    <div class="col-lg-3 col-md-6">

                        <label class="form-label">
                            <i class="bi bi-door-closed text-primary me-1"></i>
                            បន្ទប់
                        </label>

                        <select name="room_id" id="studentRoomRoom" class="form-select">

                            <option value="">បន្ទប់ទាំងអស់</option>

                            @foreach($rooms as $room)
                            <option value="{{ $room->room_id }}" {{ request('room_id') == $room->room_id ? 'selected' : '' }}>
                                {{ $room->room_name }}
                            </option>
                            @endforeach

                        </select>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- TABLE --}}
    <div class="card table-card">

        <div class="card-header bg-white py-3 px-3 px-md-4">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-list-ul text-primary me-2"></i>
                        បញ្ជីសិស្សតាមបន្ទប់
                    </h5>

                    <small class="text-muted">
                        ព័ត៌មានសិស្ស បន្ទប់ ថ្នាក់រៀន និងឆ្នាំសិក្សា
                    </small>
                </div>

                <span class="total-badge">
                    <i class="bi bi-people-fill me-1"></i>
                    សរុប {{ $studentRooms->total() }} នាក់
                </span>

            </div>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th class="text-center" width="65">ល.រ</th>
                            <th>លេខកូដសិស្ស</th>
                            <th>ឈ្មោះសិស្ស</th>
                            <th>ថ្នាក់រៀន</th>
                            <th>ប្រភេទថ្នាក់</th>
                            <th>កម្រិតថ្នាក់</th>
                            <th>បន្ទប់</th>
                            <th>ឆ្នាំសិក្សា</th>
                            <th class="text-center" width="110">សកម្មភាព</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($studentRooms as $index => $studentRoom)

                        @php
                        $student = $studentRoom->studentClass?->student;
                        $schoolClass = $studentRoom->studentClass?->schoolClass;
                        @endphp

                        <tr>

                            <td class="text-center text-muted">
                                {{ $studentRooms->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="student-code">
                                    {{ $student?->student_code ?? '-' }}
                                </span>
                            </td>

                            <td class="fw-semibold">
                                {{ $student?->name_kh ?? '-' }}
                            </td>

                            <td>
                                {{ $schoolClass?->class_name ?? '-' }}
                            </td>

                            <td>
                                {{ $schoolClass?->classType?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $schoolClass?->classLevel?->level_name_kh
                                        ?? $schoolClass?->classLevel?->level_name
                                        ?? '-' }}
                            </td>

                            <td>
                                <span class="room-badge">
                                    {{ $studentRoom->room?->room_name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $studentRoom->studentClass?->academicYear?->year_name ?? '-' }}
                            </td>

                            <td class="text-center">

                                <a href="{{ route('studentroom.edit', $studentRoom->student_room_id) }}" class="btn btn-sm btn-outline-primary action-btn" title="កែប្រែ">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <button type="button" class="btn btn-sm btn-outline-danger action-btn" onclick="removeStudentRoom({{ $studentRoom->student_room_id }})" title="លុប">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="9" class="text-center py-5">

                                <i class="bi bi-inbox text-muted" style="font-size:42px;"></i>

                                <p class="text-muted mt-2 mb-0">
                                    មិនមានទិន្នន័យទេ
                                </p>

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        @if($studentRooms->hasPages())

        <div class="card-footer bg-white py-3">

            <div class="d-flex justify-content-end">
                {{ $studentRooms->links() }}
            </div>

        </div>

        @endif

    </div>

</div>

@endsection


@push('scripts')

<script src="{{ asset('js/api/studentroom_api.js') }}"></script>
<script src="{{ asset('js/cud/studentroom_cud.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const form = document.getElementById('studentRoomFilterForm');
        const search = document.getElementById('studentRoomSearch');
        const year = document.getElementById('studentRoomYear');
        const schoolClass = document.getElementById('studentRoomSchoolClass');
        const room = document.getElementById('studentRoomRoom');

        if (!form) return;

        let timer;

        search ? .addEventListener('input', function() {
            clearTimeout(timer);

            timer = setTimeout(function() {
                form.submit();
            }, 500);
        });

        year ? .addEventListener('change', () => form.submit());
        schoolClass ? .addEventListener('change', () => form.submit());
        room ? .addEventListener('change', () => form.submit());

    });

</script>

@endpush
