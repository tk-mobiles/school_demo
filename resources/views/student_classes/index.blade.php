@extends('layouts.app')

@section('title', 'គ្រប់គ្រងការចាត់ថ្នាក់សិស្ស')

@push('styles')
<style>
    .student-class-page {
        font-family: inherit;
    }

    .student-class-page .page-title {
        font-weight: 700;
        color: #344767;
    }

    .student-class-page .page-subtitle {
        font-size: 14px;
    }

    .student-class-page .filter-card,
    .student-class-page .table-card {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
    }

    .student-class-page .form-control,
    .student-class-page .form-select {
        min-height: 42px;
        border-radius: 8px;
        font-size: 14px;
    }

    .student-class-page .form-control:focus,
    .student-class-page .form-select:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 .15rem rgba(78, 115, 223, .12);
    }

    .student-class-page .table {
        font-size: 14px;
        white-space: nowrap;
    }

    .student-class-page .table thead th {
        background: #f8f9fc;
        color: #495057;
        font-weight: 700;
        padding: 15px 12px;
        border-bottom: 1px solid #e9ecef;
    }

    .student-class-page .table tbody td {
        padding: 13px 12px;
        border-color: #f0f1f3;
    }

    .student-class-page .table tbody tr:hover {
        background: #f8faff;
    }

    .student-class-page .student-code {
        color: #4e73df;
        font-weight: 700;
    }

    .student-class-page .class-type-badge {
        background: #eef2ff;
        color: #4059a8;
        font-weight: 600;
        padding: 6px 10px;
        border-radius: 6px;
    }

    .student-class-page .action-btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
    }

    .student-class-page .card-header {
        border-bottom: 1px solid #f0f1f3;
        border-radius: 12px 12px 0 0;
    }

    .student-class-page .pagination {
        margin-bottom: 0;
    }

    @media (max-width: 768px) {
        .student-class-page .page-header {
            align-items: flex-start !important;
            gap: 15px;
            flex-direction: column;
        }

        .student-class-page .add-button {
            width: 100%;
        }
    }

</style>
@endpush


@section('content')

<div class="container-fluid py-4 student-class-page">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 page-header">

        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-person-lines-fill text-primary me-2"></i>
                គ្រប់គ្រងការចាត់ថ្នាក់សិស្ស
            </h3>

            <p class="text-muted page-subtitle mb-0">
                បញ្ជីសិស្សតាមថ្នាក់ និងឆ្នាំសិក្សា
            </p>
        </div>

        <a href="{{ route('studentclass.create') }}" class="btn btn-primary add-button px-3 py-2">

            <i class="bi bi-plus-circle me-1"></i>
            ចាត់សិស្សចូលថ្នាក់

        </a>

    </div>


    {{-- CLASS TYPE BUTTONS --}}
    <div class="mb-4 d-flex flex-wrap gap-2">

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


    {{-- FILTER --}}
    <div class="card filter-card mb-4">

        <div class="card-body p-3 p-md-4">

            <form action="{{ route('studentclass.index') }}" method="GET">

                <input type="hidden" name="class_type" value="{{ $classTypeCode }}">

                <div class="row g-3">

                    {{-- SEARCH --}}
                    <div class="col-lg-4 col-md-6">

                        <label class="form-label fw-semibold">
                            ស្វែងរកសិស្ស
                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-light">
                                <i class="bi bi-search text-muted"></i>
                            </span>

                            <input type="text" name="search" class="form-control" placeholder="លេខកូដ ឬឈ្មោះសិស្ស..." value="{{ request('search') }}">

                        </div>

                    </div>


                    {{-- ACADEMIC YEAR --}}
                    <div class="col-lg-3 col-md-6">

                        <label class="form-label fw-semibold">
                            ឆ្នាំសិក្សា
                        </label>

                        <select name="academic_year_id" class="form-select">

                            <option value="">
                                ឆ្នាំសិក្សាទាំងអស់
                            </option>

                            @foreach($academicYears as $year)

                            <option value="{{ $year->academic_year_id }}" {{ request('academic_year_id') == $year->academic_year_id ? 'selected' : '' }}>

                                {{ $year->year_name }}

                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- SCHOOL CLASS --}}
                    <div class="col-lg-3 col-md-6">

                        <label class="form-label fw-semibold">
                            ថ្នាក់រៀន
                        </label>

                        <select name="schoolclass_id" class="form-select">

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


                    {{-- SEARCH BUTTON --}}
                    <div class="col-lg-2 col-md-6 d-flex align-items-end gap-2">

                        <button type="submit" class="btn btn-primary flex-fill">

                            <i class="bi bi-search me-1"></i>
                            ស្វែងរក

                        </button>

                        <a href="{{ route('studentclass.index', [
                            'class_type' => $classTypeCode
                        ]) }}" class="btn btn-outline-secondary" title="សម្អាត">

                            <i class="bi bi-arrow-counterclockwise"></i>

                        </a>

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
                        បញ្ជីការចាត់ថ្នាក់សិស្ស
                    </h5>

                    <small class="text-muted">
                        ព័ត៌មានសិស្ស ថ្នាក់រៀន និងឆ្នាំសិក្សា
                    </small>
                </div>

                <span class="badge bg-primary rounded-pill px-3 py-2">
                    សរុប {{ $studentClasses->total() }} នាក់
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


@push('scripts')

<script src="{{ asset('js/api/studentclass_api.js') }}"></script>

<script src="{{ asset('js/cud/studentclass_cud.js') }}"></script>

@endpush
