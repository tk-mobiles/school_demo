@extends('layouts.app')

@section('title', 'គ្រប់គ្រងការចាត់ថ្នាក់សិស្ស')

@push('styles')
<style>
    .student-class-page {
        font-family: inherit;
        color: #344767;
    }

    /* PAGE HEADER */
    .student-class-page .page-title {
        font-size: 23px;
        font-weight: 700;
        color: #344767;
    }

    .student-class-page .page-subtitle {
        font-size: 14px;
        color: #8392ab;
    }

    /* CARDS */
    .student-class-page .filter-card,
    .student-class-page .table-card {
        border: 0;
        border-radius: 13px;
        box-shadow: 0 2px 14px rgba(0, 0, 0, .055);
        overflow: hidden;
    }

    .student-class-page .card-header {
        border-bottom: 1px solid #edf0f5;
    }

    /* BUTTONS */
    .student-class-page .btn {
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        transition: all .2s ease;
    }

    .student-class-page .btn-primary {
        background: #4e73df;
        border-color: #4e73df;
    }

    .student-class-page .btn-primary:hover {
        background: #3759c7;
        border-color: #3759c7;
        transform: translateY(-1px);
    }

    .student-class-page .header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .student-class-page .header-actions .btn {
        min-height: 42px;
        padding: 10px 16px;
        white-space: nowrap;
    }

    /* CLASS TYPE */
    .student-class-page .class-type-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .student-class-page .class-type-buttons .btn {
        min-width: 110px;
        padding: 10px 18px;
    }

    .student-class-page .class-type-buttons .btn-outline-primary {
        color: #4e73df;
        border-color: #d5ddf5;
        background: #fff;
    }

    .student-class-page .class-type-buttons .btn-outline-primary:hover {
        background: #eef2ff;
        border-color: #4e73df;
    }

    /* FORM */
    .student-class-page .form-label {
        color: #495057;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .student-class-page .form-control,
    .student-class-page .form-select,
    .student-class-page .input-group-text {
        min-height: 43px;
        border-radius: 8px;
        font-size: 14px;
    }

    .student-class-page .input-group-text {
        background: #f8f9fc;
        border-color: #dce1e8;
    }

    .student-class-page .form-control:focus,
    .student-class-page .form-select:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 .15rem rgba(78, 115, 223, .12);
    }

    /* TABLE */
    .student-class-page .table {
        font-size: 14px;
        white-space: nowrap;
    }

    .student-class-page .table thead th {
        background: #f8f9fc;
        color: #495057;
        font-weight: 700;
        padding: 15px 13px;
        border-bottom: 1px solid #e9ecef;
    }

    .student-class-page .table tbody td {
        padding: 13px;
        border-color: #f0f1f3;
        vertical-align: middle;
    }

    .student-class-page .table tbody tr {
        transition: background .15s ease;
    }

    .student-class-page .table tbody tr:hover {
        background: #f8faff;
    }

    .student-class-page .student-code {
        color: #4e73df;
        font-weight: 700;
    }

    .student-class-page .class-type-badge {
        display: inline-block;
        background: #eef2ff;
        color: #4059a8;
        font-weight: 600;
        padding: 6px 11px;
        border-radius: 6px;
        font-size: 12px;
    }

    .student-class-page .total-badge {
        background: #eef2ff;
        color: #4059a8;
        font-size: 13px;
        font-weight: 700;
        padding: 9px 14px;
        border-radius: 20px;
    }

    /* ACTIONS */
    .student-class-page .action-btn {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        padding: 0;
    }

    .student-class-page .action-btn:hover {
        transform: translateY(-1px);
    }

    /* PAGINATION */
    .student-class-page .pagination {
        margin-bottom: 0;
    }

    .student-class-page .page-link {
        border-radius: 6px;
        margin: 0 2px;
        font-size: 13px;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .student-class-page {
            padding-top: 18px !important;
        }

        .student-class-page .page-header {
            align-items: flex-start !important;
            flex-direction: column;
            gap: 16px;
        }

        .student-class-page .header-actions {
            width: 100%;
        }

        .student-class-page .header-actions .btn {
            flex: 1;
            justify-content: center;
            font-size: 13px;
            padding: 9px 10px;
        }

        .student-class-page .page-title {
            font-size: 20px;
        }

        .student-class-page .class-type-buttons .btn {
            flex: 1;
        }

        .student-class-page .table-card .card-header {
            align-items: flex-start !important;
            gap: 10px;
        }
    }

    @media (max-width: 420px) {
        .student-class-page .header-actions {
            flex-direction: column;
        }

        .student-class-page .header-actions .btn {
            width: 100%;
        }
    }

</style>
@endpush


@section('content')

<div class="container-fluid py-4 student-class-page">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 page-header">

        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-person-lines-fill text-primary me-2"></i>
                គ្រប់គ្រងការចាត់ថ្នាក់សិស្ស
            </h3>

            <p class="page-subtitle mb-0">
                បញ្ជីសិស្សតាមថ្នាក់ និងឆ្នាំសិក្សា
            </p>
        </div>

        {{-- HEADER ACTIONS --}}
        <div class="header-actions">

            <a href="{{ route('studentclass.create', [
                'class_type' => $classTypeCode,
                'academic_year_id' => $selectedAcademicYearId
            ]) }}" class="btn btn-primary d-inline-flex align-items-center">

                <i class="bi bi-plus-circle me-2"></i>
                ចាត់សិស្សម្ដងមួយចូលថ្នាក់

            </a>

            <a href="{{ route('studentclass.bulkCreate', [
                'class_type' => $classTypeCode,
                'academic_year_id' => $selectedAcademicYearId
            ]) }}" class="btn btn-primary d-inline-flex align-items-center">

                <i class="bi bi-people-fill me-2"></i>
                ចាត់សិស្សច្រើនចូលថ្នាក់

            </a>

        </div>

    </div>


    {{-- CLASS TYPE BUTTONS --}}
    <div class="class-type-buttons mb-4">

        @foreach($classTypes as $classType)

        <a href="{{ route('studentclass.index', array_merge(
                request()->except('page', 'class_type', 'schoolclass_id'),
                ['class_type' => $classType->code]
            )) }}" class="btn {{ $classTypeCode == $classType->code
                    ? 'btn-primary'
                    : 'btn-outline-primary' }}">

            <i class="bi bi-book me-1"></i>
            {{ $classType->name }}

        </a>

        @endforeach

    </div>


    {{-- FILTER CARD --}}
    <div class="card filter-card mb-4">

        <div class="card-body p-3 p-md-4">

            <form action="{{ route('studentclass.index') }}" method="GET" id="studentClassFilterForm">

                <input type="hidden" name="class_type" value="{{ $classTypeCode }}">

                <div class="row g-3">

                    {{-- SEARCH --}}
                    <div class="col-lg-4 col-md-6">

                        <label class="form-label">
                            <i class="bi bi-search me-1 text-primary"></i>
                            ស្វែងរកសិស្ស
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-person text-muted"></i>
                            </span>

                            <input type="text" name="search" id="studentClassSearch" class="form-control" placeholder="លេខកូដ ឬឈ្មោះសិស្ស..." value="{{ request('search') }}" autocomplete="off">

                        </div>

                    </div>


                    {{-- ACADEMIC YEAR --}}
                    <div class="col-lg-4 col-md-6">

                        <label class="form-label">
                            <i class="bi bi-calendar3 me-1 text-primary"></i>
                            ឆ្នាំសិក្សា
                        </label>

                        <select name="academic_year_id" id="academicYearFilter" class="form-select">

                            <option value="">
                                ឆ្នាំសិក្សាទាំងអស់
                            </option>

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
                    <div class="col-lg-4 col-md-6">

                        <label class="form-label">
                            <i class="bi bi-door-open me-1 text-primary"></i>
                            ថ្នាក់រៀន
                        </label>

                        <select name="schoolclass_id" id="schoolClassFilter" class="form-select">

                            <option value="">
                                ថ្នាក់ទាំងអស់
                            </option>

                            @foreach($schoolClasses as $class)

                            <option value="{{ $class->schoolclass_id }}" {{ request('schoolclass_id') == $class->schoolclass_id ? 'selected' : '' }}>
                                {{ $class->class_name }}
                            </option>

                            @endforeach

                        </select>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- STUDENT CLASS TABLE --}}
    <div class="card table-card">

        {{-- TABLE HEADER --}}
        <div class="card-header bg-white py-3 px-3 px-md-4">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-list-ul text-primary me-2"></i>
                        បញ្ជីការចាត់ថ្នាក់សិស្ស
                    </h5>

                    <small class="text-muted">
                        ព័ត៌មានសិស្ស ថ្នាក់រៀន និងឆ្នាំសិក្សា
                    </small>
                </div>

                <span class="total-badge">
                    <i class="bi bi-people-fill me-1"></i>
                    សរុប {{ $studentClasses->total() }} នាក់
                </span>

            </div>

        </div>


        {{-- TABLE BODY --}}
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
                            <th>ឆ្នាំសិក្សា</th>
                            <th class="text-center" width="120">សកម្មភាព</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($studentClasses as $index => $studentClass)

                        <tr>

                            {{-- NUMBER --}}
                            <td class="text-center text-muted">
                                {{ $studentClasses->firstItem() + $index }}
                            </td>

                            {{-- STUDENT CODE --}}
                            <td>
                                <span class="student-code">
                                    {{ optional($studentClass->student)->student_code ?? '-' }}
                                </span>
                            </td>

                            {{-- STUDENT NAME --}}
                            <td class="fw-semibold">
                                {{ optional($studentClass->student)->name_kh ?? '-' }}
                            </td>

                            {{-- CLASS NAME --}}
                            <td>
                                {{ optional($studentClass->schoolClass)->class_name ?? '-' }}
                            </td>

                            {{-- CLASS TYPE --}}
                            <td>
                                <span class="class-type-badge">
                                    {{ optional(optional($studentClass->schoolClass)->classType)->name ?? '-' }}
                                </span>
                            </td>

                            {{-- CLASS LEVEL --}}
                            <td>
                                {{ optional(optional($studentClass->schoolClass)->classLevel)->level_name_kh
                                        ?? optional(optional($studentClass->schoolClass)->classLevel)->level_name
                                        ?? '-' }}
                            </td>

                            {{-- ACADEMIC YEAR --}}
                            <td>
                                {{ optional($studentClass->academicYear)->year_name ?? '-' }}
                            </td>

                            {{-- ACTIONS --}}
                            <td class="text-center">

                                {{-- EDIT --}}
                                <a href="{{ route('studentclass.edit', [
                                        'id' => $studentClass->student_class_id,
                                        'class_type' => optional(
                                            optional($studentClass->schoolClass)->classType
                                        )->code
                                    ]) }}" class="btn btn-sm btn-outline-primary action-btn" title="កែប្រែ">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                {{-- DELETE --}}
                                <button type="button" class="btn btn-sm btn-outline-danger action-btn" onclick="removeStudentClass({{ $studentClass->student_class_id }})" title="លុប">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">

                                <i class="bi bi-inbox text-muted" style="font-size: 42px;"></i>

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


        {{-- PAGINATION --}}
        @if($studentClasses->hasPages())

        <div class="card-footer bg-white py-3">

            <div class="d-flex justify-content-end">
                {{ $studentClasses->links() }}
            </div>

        </div>

        @endif

    </div>

</div>

@endsection


{{-- JAVASCRIPT --}}
@push('scripts')

<script src="{{ asset('js/api/studentclass_api.js') }}"></script>
<script src="{{ asset('js/cud/studentclass_cud.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const form = document.getElementById('studentClassFilterForm');
        const searchInput = document.getElementById('studentClassSearch');
        const academicYear = document.getElementById('academicYearFilter');
        const schoolClass = document.getElementById('schoolClassFilter');

        if (!form) {
            return;
        }

        let searchTimer = null;

        // AUTO SEARCH
        if (searchInput) {

            searchInput.addEventListener('input', function() {

                clearTimeout(searchTimer);

                searchTimer = setTimeout(function() {
                    form.submit();
                }, 500);

            });

        }

        // AUTO FILTER: ACADEMIC YEAR
        if (academicYear) {

            academicYear.addEventListener('change', function() {
                form.submit();
            });

        }

        // AUTO FILTER: SCHOOL CLASS
        if (schoolClass) {

            schoolClass.addEventListener('change', function() {
                form.submit();
            });

        }

    });

</script>

@endpush
