@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<div class="container-fluid student-details-page py-3">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h2 class="page-title mb-0">
            <i class="bi bi-people-fill me-2"></i>
            Student Details
        </h2>

        <div class="d-flex gap-2">

            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-edit">
                <i class="bi bi-pencil-square me-1"></i>
                Edit
            </a>

            <a href="{{ route('students.index') }}" class="btn btn-back">
                <i class="bi bi-arrow-left me-1"></i>
                Back
            </a>

        </div>
    </div>


    {{-- ================================================= --}}
    {{-- STUDENT INFORMATION --}}
    {{-- ================================================= --}}

    <div class="card details-panel mb-3">

        <div class="panel-heading">
            <i class="bi bi-person-fill me-2"></i>
            Student Information
        </div>

        <div class="card-body">

            <div class="student-main-layout">

                {{-- STUDENT PHOTO --}}
                <div class="student-photo-card">

                    <div class="photo-heading">
                        <i class="bi bi-camera-fill me-2"></i>
                        Student Photo (4 × 6)
                    </div>

                    <div class="photo-card-body">

                        <div class="photo-preview-box">

                            <img src="{{ $student->image
                                ? asset('storage/' . $student->image)
                                : asset('images/student_default.png') }}" alt="Student Photo" onerror="this.onerror=null; this.src='{{ asset('images/student_default.png') }}';">

                        </div>

                        <div class="student-photo-name">
                            {{ $student->name_kh }}
                        </div>

                        <div class="student-code">
                            {{ $student->student_code }}
                        </div>

                    </div>
                </div>


                {{-- STUDENT DETAILS --}}
                <div class="student-fields">

                    <div class="row g-3">

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Student Code</label>
                            <div class="detail-value">
                                {{ $student->student_code }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Khmer Name</label>
                            <div class="detail-value">
                                {{ $student->name_kh ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Arabic Name</label>
                            <div class="detail-value text-end" dir="rtl">
                                {{ $student->name_arab ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Date of Birth</label>
                            <div class="detail-value">
                                {{ $student->dob?->format('d-m-Y') ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Place of Birth (Khmer)</label>
                            <div class="detail-value">
                                {{ $student->pob_kh ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Place of Birth (Arabic)</label>
                            <div class="detail-value text-end" dir="rtl">
                                {{ $student->pob_arab ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Phone</label>
                            <div class="detail-value">
                                {{ $student->phone ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Student Type</label>
                            <div class="detail-value">
                                {{ $student->studentType->name ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Student Stay</label>
                            <div class="detail-value">
                                {{ $student->studentStay->name ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="detail-label">Address (Khmer)</label>
                            <div class="detail-value detail-text">
                                {{ $student->address_kh ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="detail-label">Address (Arabic)</label>
                            <div class="detail-value detail-text text-end" dir="rtl">
                                {{ $student->address_arab ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-6">
                            <label class="detail-label">Registration Date</label>
                            <div class="detail-value">
                                {{ $student->enrollment_date?->format('d-m-Y') ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-6">
                            <label class="detail-label">Status</label>
                            <div class="detail-value">

                                @if($student->status)

                                <span class="status-badge active">
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    Active
                                </span>

                                @else

                                <span class="status-badge inactive">
                                    <i class="bi bi-x-circle-fill me-1"></i>
                                    Inactive
                                </span>

                                @endif

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>


    {{-- ================================================= --}}
    {{-- CLASSROOM INFORMATION --}}
    {{-- ================================================= --}}

    @php

    $khmerClass = $studentClasses->first(function ($item) {
    return strtoupper($item->schoolClass->classType->code ?? '') === 'KH';
    });

    $arabicClass = $studentClasses->first(function ($item) {
    return strtoupper($item->schoolClass->classType->code ?? '') === 'AR';
    });

    @endphp


    <div class="card details-panel mb-3">

        <div class="panel-heading">
            <i class="bi bi-building me-2"></i>
            Classroom Information
        </div>

        <div class="card-body">

            {{-- ACADEMIC YEAR SELECTOR --}}
            <form method="GET" action="{{ route('students.show', $student->id) }}" class="academic-year-form mb-4">

                <div class="row align-items-end g-3">

                    <div class="col-md-5 col-lg-4">

                        <label for="academic_year_id" class="detail-label">
                            <i class="bi bi-calendar-event me-1"></i>
                            Academic Year
                        </label>

                        <select name="academic_year_id" id="academic_year_id" class="form-select" onchange="this.form.submit()">

                            @forelse($academicYears as $year)

                            <option value="{{ $year->academic_year_id }}" {{ (string) $selectedAcademicYearId === (string) $year->academic_year_id ? 'selected' : '' }}>

                                {{ $year->year_name }}

                            </option>

                            @empty

                            <option value="">
                                No Academic Year Available
                            </option>

                            @endforelse

                        </select>

                    </div>

                </div>

            </form>


            {{-- CLASSROOM CARDS --}}
            <div class="row g-3">

                {{-- KHMER CLASS CARD --}}
                <div class="col-md-6">

                    <div class="class-info-card khmer-card">

                        <div class="class-card-content">

                            {{-- LOGO + TITLE IN ONE ROW --}}
                            <div class="class-card-header">

                                <div class="class-card-icon">
                                    <i class="bi bi-mortarboard-fill"></i>
                                </div>

                                <div class="class-card-type">
                                    KHMER CLASS
                                </div>

                            </div>


                            @if($khmerClass)

                            <div class="class-card-name">
                                {{ $khmerClass->schoolClass->class_name ?? '-' }}
                            </div>

                            <div class="class-card-level">
                                <i class="bi bi-layers-fill me-1"></i>

                                {{ $khmerClass->schoolClass->classLevel->level_name_kh
                                        ?? $khmerClass->schoolClass->classLevel->level_name
                                        ?? '-' }}
                            </div>

                            <span class="class-status assigned">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Assigned
                            </span>

                            @else

                            <div class="class-card-name not-assigned">
                                Not Assigned
                            </div>

                            <div class="class-card-level">
                                No Khmer class assigned for this academic year.
                            </div>

                            <span class="class-status not-assigned-status">
                                <i class="bi bi-exclamation-circle-fill me-1"></i>
                                Not Assigned
                            </span>

                            @endif

                        </div>

                        <div class="class-card-decoration">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>

                    </div>

                </div>


                {{-- ARABIC CLASS CARD --}}
                <div class="col-md-6">

                    <div class="class-info-card arabic-card">

                        <div class="class-card-content">

                            {{-- LOGO + TITLE IN ONE ROW --}}
                            <div class="class-card-header">

                                <div class="class-card-icon">
                                    <i class="bi bi-book-half"></i>
                                </div>

                                <div class="class-card-type">
                                    ARABIC CLASS
                                </div>

                            </div>


                            @if($arabicClass)

                            <div class="class-card-name">
                                {{ $arabicClass->schoolClass->class_name ?? '-' }}
                            </div>

                            <div class="class-card-level">
                                <i class="bi bi-layers-fill me-1"></i>

                                {{ $arabicClass->schoolClass->classLevel->level_name_kh
                                        ?? $arabicClass->schoolClass->classLevel->level_name
                                        ?? '-' }}
                            </div>

                            <span class="class-status assigned">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Assigned
                            </span>

                            @else

                            <div class="class-card-name not-assigned">
                                Not Assigned
                            </div>

                            <div class="class-card-level">
                                No Arabic class assigned for this academic year.
                            </div>

                            <span class="class-status not-assigned-status">
                                <i class="bi bi-exclamation-circle-fill me-1"></i>
                                Not Assigned
                            </span>

                            @endif

                        </div>

                        <div class="class-card-decoration">
                            <i class="bi bi-book-half"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>


    {{-- ================================================= --}}
    {{-- PARENT INFORMATION --}}
    {{-- ================================================= --}}

    <div class="card details-panel mb-3">

        <div class="panel-heading">
            <i class="bi bi-people-fill me-2"></i>
            Parent Information
        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="detail-label">Father Name (Khmer)</label>
                    <div class="detail-value">
                        {{ $student->father_name_kh ?: '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="detail-label">Father Name (Arabic)</label>
                    <div class="detail-value text-end" dir="rtl">
                        {{ $student->father_name_arab ?: '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="detail-label">Mother Name (Khmer)</label>
                    <div class="detail-value">
                        {{ $student->mother_name_kh ?: '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="detail-label">Mother Name (Arabic)</label>
                    <div class="detail-value text-end" dir="rtl">
                        {{ $student->mother_name_arab ?: '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>


    {{-- ================================================= --}}
    {{-- SYSTEM INFORMATION --}}
    {{-- ================================================= --}}

    <div class="card details-panel mb-3">

        <div class="panel-heading">
            <i class="bi bi-clock-history me-2"></i>
            System Information
        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="detail-label">Created At</label>
                    <div class="detail-value">
                        {{ $student->created_at?->format('d-m-Y H:i') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="detail-label">Updated At</label>
                    <div class="detail-value">
                        {{ $student->updated_at?->format('d-m-Y H:i') ?? '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>


    {{-- BOTTOM BUTTONS --}}
    <div class="d-flex justify-content-end gap-2 mb-3">

        <a href="{{ route('students.index') }}" class="btn btn-back">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>

        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-edit">
            <i class="bi bi-pencil-square me-1"></i>
            Edit Student
        </a>

    </div>

</div>

@endsection


{{-- ================================================= --}}
{{-- STYLES --}}
{{-- ================================================= --}}

@push('styles')

<style>
    /* PAGE */
    .student-details-page {
        background: #f1f5fc;
        min-height: 100%;
        border-radius: 8px;
    }

    .page-title {
        font-size: 28px;
        font-weight: 800;
        color: #101d3b;
    }

    .page-title i {
        color: #2464c5;
    }


    /* BUTTONS */
    .btn-back,
    .btn-edit {
        border: none;
        border-radius: 8px;
        padding: 10px 16px;
        font-weight: 600;
    }

    .btn-back {
        background: #6c7a90;
        color: #fff;
    }

    .btn-back:hover {
        background: #536176;
        color: #fff;
    }

    .btn-edit {
        background: #f2a900;
        color: #fff;
    }

    .btn-edit:hover {
        background: #d99100;
        color: #fff;
    }


    /* PANELS */
    .details-panel {
        border: 1px solid #dce5f3;
        border-radius: 11px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(30, 64, 120, .08);
        background: #fff;
    }

    .panel-heading {
        display: flex;
        align-items: center;
        background: linear-gradient(100deg, #2362bd, #1c59b3);
        color: #fff;
        font-size: 18px;
        font-weight: 700;
        padding: 11px 18px;
    }

    .panel-heading i {
        font-size: 20px;
    }

    .details-panel .card-body {
        padding: 18px 20px;
    }


    /* STUDENT MAIN LAYOUT */
    .student-main-layout {
        display: grid;
        grid-template-columns: 270px minmax(0, 1fr);
        gap: 20px;
        align-items: start;
    }


    /* STUDENT PHOTO */
    .student-photo-card {
        border: 1px solid #dce5f3;
        border-radius: 9px;
        overflow: hidden;
        background: #fff;
    }

    .photo-heading {
        background: #dceeff;
        color: #102044;
        font-size: 15px;
        font-weight: 700;
        padding: 9px 12px;
    }

    .photo-card-body {
        padding: 10px;
        text-align: center;
    }

    .photo-preview-box {
        width: 192px;
        height: 256px;
        margin: 0 auto 10px;
        border-radius: 7px;
        overflow: hidden;
        background: #f3f6fa;
    }

    .photo-preview-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .student-photo-name {
        color: #101d3b;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .student-code {
        color: #64748b;
        font-size: 13px;
    }


    /* DETAIL VALUES */
    .student-fields {
        min-width: 0;
    }

    .detail-label {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #111d3a;
        margin-bottom: 5px;
    }

    .detail-value {
        min-height: 41px;
        display: flex;
        align-items: center;
        padding: 8px 11px;
        border: 1px solid #d6e0ee;
        border-radius: 8px;
        background: #f8fafc;
        color: #334155;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .detail-value.text-end {
        justify-content: flex-start;
    }

    .detail-text {
        min-height: 65px;
        align-items: flex-start;
        white-space: pre-line;
    }


    /* ACADEMIC YEAR */
    #academic_year_id {
        min-height: 41px;
        border: 1px solid #d6e0ee;
        border-radius: 8px;
        background-color: #f8fafc;
        color: #334155;
        font-size: 14px;
    }

    #academic_year_id:focus {
        border-color: #2464c5;
        box-shadow: 0 0 0 3px rgba(36, 100, 197, .12);
    }


    /* CLASSROOM CARDS */
    .class-info-card {
        position: relative;
        min-height: 220px;
        padding: 22px;
        border-radius: 12px;
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .class-info-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 18px rgba(30, 64, 120, .12);
    }


    /* KHMER CARD */
    .khmer-card {
        background: linear-gradient(135deg, #eaf2ff, #dbeafe);
        border: 1px solid #bfdbfe;
        color: #1e40af;
    }

    .khmer-card .class-card-icon,
    .khmer-card .class-card-type {
        color: #1d4ed8;
    }

    .khmer-card .class-card-name {
        color: #172554;
    }

    .khmer-card .class-card-level {
        color: #1e40af;
    }


    /* ARABIC CARD */
    .arabic-card {
        background: linear-gradient(135deg, #f3e8ff, #e9d5ff);
        border: 1px solid #d8b4fe;
        color: #6b21a8;
    }

    .arabic-card .class-card-icon,
    .arabic-card .class-card-type {
        color: #7e22ce;
    }

    .arabic-card .class-card-name {
        color: #3b0764;
    }

    .arabic-card .class-card-level {
        color: #6b21a8;
    }


    /* LOGO + TITLE IN ONE ROW */
    .class-card-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
        position: relative;
        z-index: 2;
    }

    .class-card-icon {
        font-size: 30px;
        line-height: 1;
        margin: 0;
        flex-shrink: 0;
    }

    .class-card-type {
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 1px;
        margin: 0;
    }


    /* CARD CONTENT */
    .class-card-content {
        position: relative;
        z-index: 2;
    }

    .class-card-name {
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 7px;
        overflow-wrap: anywhere;
    }

    .class-card-name.not-assigned {
        font-size: 20px;
    }

    .class-card-level {
        font-size: 14px;
        margin-bottom: 14px;
    }


    /* CLASS STATUS */
    .class-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .class-status.assigned {
        background: #dcfce7;
        color: #15803d;
    }

    .class-status.not-assigned-status {
        background: #fff7ed;
        color: #c2410c;
    }


    /* CARD DECORATION */
    .class-card-decoration {
        position: absolute;
        right: -12px;
        bottom: -30px;
        font-size: 125px;
        opacity: .08;
        pointer-events: none;
    }


    /* STUDENT STATUS */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-badge.active {
        color: #16803d;
        background: #dcfce7;
    }

    .status-badge.inactive {
        color: #dc2626;
        background: #fee2e2;
    }


    /* RESPONSIVE */
    @media (max-width: 991.98px) {

        .student-main-layout {
            grid-template-columns: 220px minmax(0, 1fr);
            gap: 15px;
        }

        .photo-preview-box {
            width: 170px;
            height: 230px;
        }

    }

    @media (max-width: 767.98px) {

        .page-title {
            font-size: 21px;
        }

        .student-main-layout {
            grid-template-columns: 1fr;
        }

        .student-photo-card {
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
        }

        .photo-preview-box {
            width: 160px;
            height: 215px;
        }

        .details-panel .card-body {
            padding: 12px;
        }

        .class-info-card {
            min-height: 195px;
            padding: 18px;
        }

    }

</style>

@endpush
