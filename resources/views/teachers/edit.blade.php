@extends('layouts.app')

@section('title', 'Edit Teacher')

@section('content')

@php
$defaultTeacherImage = asset('images/teacher_default.png');

$rawImage = $teacher->image ?? null;

$cleanPath = $rawImage
? ltrim(preg_replace('#^(storage/|public/)#', '', $rawImage), '/')
: null;

$teacherImage = $cleanPath
? asset('storage/' . $cleanPath)
: $defaultTeacherImage;

$teacherId = $teacher->teacher_id ?? $teacher->id;
@endphp

<div class="container-fluid teacher-edit-page py-3">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="page-title mb-0">
            <i class="bi bi-person-fill-gear me-2"></i>
            Edit Teacher
        </h2>

        <a href="{{ route('teachers.index') }}" class="btn btn-back">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>Please check the following errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- TEACHER FORM --}}
    <div class="card details-panel mb-3">

        <div class="panel-heading">
            <i class="bi bi-person-fill me-2"></i>
            Teacher Information
        </div>

        <div class="card-body">

            <form id="teacherEditForm" data-id="{{ $teacherId }}" action="{{ route('teachers.update', $teacherId) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <input type="hidden" name="remove_image" id="removeImage" value="0">

                <div class="teacher-main-layout">

                    {{-- TEACHER PHOTO --}}
                    <div class="teacher-photo-card">

                        <div class="photo-heading">
                            <i class="bi bi-camera-fill me-2"></i>
                            Teacher Photo (4 × 6)
                        </div>

                        <div class="photo-card-body">

                            <div class="photo-preview-box">
                                <img id="imagePreview" src="{{ $teacherImage }}" data-original="{{ $teacherImage }}" data-default="{{ $defaultTeacherImage }}" alt="Teacher Photo" onerror="this.onerror=null; this.src=this.dataset.default;">
                            </div>

                            <div class="teacher-photo-name" id="teacherPhotoName">
                                {{ old('name_kh', $teacher->name_kh ?? '-') }}
                            </div>

                            <div class="teacher-code">
                                {{ $teacher->teacher_code ?? $teacher->code ?? '-' }}
                            </div>

                            <div class="mt-3">

                                <label for="image" class="btn btn-upload w-100">
                                    <i class="bi bi-upload me-1"></i>
                                    Change Photo
                                </label>

                                <input type="file" name="image" id="image" class="d-none" accept=".jpg,.jpeg,.png,image/jpeg,image/png">

                                <button type="button" id="btnResetImage" class="btn btn-reset-image w-100 mt-2">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                                    Reset Photo
                                </button>

                                <div id="selectedFileName" class="selected-file-name mt-2">
                                    No file selected
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- TEACHER DETAILS --}}
                    <div class="teacher-fields">

                        <div class="row g-3">

                            {{-- TEACHER CODE --}}
                            <div class="col-md-6 col-xl-4">
                                <label for="teacherCode" class="detail-label">
                                    Teacher Code (លេខកូដគ្រូ)
                                </label>

                                <input type="text" name="teacher_code" id="teacherCode" class="form-control" value="{{ old('teacher_code', $teacher->teacher_code ?? $teacher->code ?? '') }}" readonly>
                            </div>

                            {{-- KHMER NAME --}}
                            <div class="col-md-6 col-xl-4">
                                <label for="nameKh" class="detail-label">
                                    Khmer Name (ឈ្មោះខ្មែរ)
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="name_kh" id="nameKh" class="form-control" value="{{ old('name_kh', $teacher->name_kh ?? '') }}" required>
                            </div>

                            {{-- ARABIC NAME --}}
                            <div class="col-md-6 col-xl-4">
                                <label for="nameArab" class="detail-label">
                                    Arabic Name (الاسم العربي)
                                </label>

                                <input type="text" name="name_arab" id="nameArab" class="form-control text-end" dir="rtl" value="{{ old('name_arab', $teacher->name_arab ?? '') }}">
                            </div>

                            {{-- DOB --}}
                            <div class="col-md-6 col-xl-4">
                                <label for="dob" class="detail-label">
                                    Date of Birth (ថ្ងៃខែឆ្នាំកំណើត)
                                </label>

                                <input type="text" name="dob" id="dob" class="form-control" value="{{ old('dob', $teacher->dob ? \Carbon\Carbon::parse($teacher->dob)->format('Y-m-d') : '') }}" placeholder="YYYY-MM-DD">
                            </div>

                            {{-- PLACE OF BIRTH KHMER --}}
                            <div class="col-md-6 col-xl-4">
                                <label for="pobKh" class="detail-label">
                                    Place of Birth - Khmer (ទីកន្លែងកំណើត)
                                </label>

                                <input type="text" name="pob_kh" id="pobKh" class="form-control" value="{{ old('pob_kh', $teacher->pob_kh ?? '') }}">
                            </div>

                            {{-- PLACE OF BIRTH ARABIC --}}
                            <div class="col-md-6 col-xl-4">
                                <label for="pobArab" class="detail-label">
                                    Place of Birth - Arabic (مكان الميلاد)
                                </label>

                                <input type="text" name="pob_arab" id="pobArab" class="form-control text-end" dir="rtl" value="{{ old('pob_arab', $teacher->pob_arab ?? '') }}">
                            </div>

                            {{-- EDUCATION LEVEL --}}
                            <div class="col-md-6 col-xl-4">
                                <label for="educationLevel" class="detail-label">
                                    Education Level (កម្រិតវប្បធម៌)
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="education_level" id="educationLevel" class="form-control" value="{{ old('education_level', $teacher->education_level ?? '') }}" required>
                            </div>

                            {{-- START WORK DATE --}}
                            <div class="col-md-6 col-xl-4">
                                <label for="startWorkDate" class="detail-label">
                                    Start Work Date (កាលបរិច្ឆេទចូលបម្រើការងារ)
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="date" name="start_work_date" id="startWorkDate" class="form-control" value="{{ old('start_work_date', $teacher->start_work_date ? \Carbon\Carbon::parse($teacher->start_work_date)->format('Y-m-d') : '') }}" required>
                            </div>

                            {{-- SERVICE YEARS --}}
                            <div class="col-md-6 col-xl-4">
                                <label for="serviceYears" class="detail-label">
                                    Years in Education (ចំនួនឆ្នាំបម្រើការអប់រំ)
                                </label>

                                <input type="number" name="service_years" id="serviceYears" class="form-control" value="{{ old('service_years', $teacher->service_years ?? 0) }}" min="0" readonly>
                            </div>

                            {{-- POSITION --}}
                            <div class="col-md-6 col-xl-4">
                                <label for="position" class="detail-label">
                                    Position / Role (មុខនាទី)
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="position" id="position" class="form-control" value="{{ old('position', $teacher->position ?? '') }}" required>
                            </div>

                            {{-- PHONE --}}
                            <div class="col-md-6 col-xl-4">
                                <label for="phone" class="detail-label">
                                    Phone (ទូរស័ព្ទ)
                                </label>

                                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $teacher->phone ?? '') }}">
                            </div>

                            {{-- STATUS --}}
                            <div class="col-md-6 col-xl-4">
                                <label for="status" class="detail-label">
                                    Status
                                </label>

                                <select name="status" id="status" class="form-select">

                                    <option value="1" {{ old('status', $teacher->status ?? 1) == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0" {{ old('status', $teacher->status ?? 1) == 0 ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>
                            </div>

                            {{-- ADDRESS KHMER --}}
                            <div class="col-md-6">
                                <label for="addressKh" class="detail-label">
                                    Address - Khmer (អាសយដ្ឋាន)
                                </label>

                                <textarea name="address_kh" id="addressKh" class="form-control" rows="3">{{ old('address_kh', $teacher->address_kh ?? '') }}</textarea>
                            </div>

                            {{-- ADDRESS ARABIC --}}
                            <div class="col-md-6">
                                <label for="addressArab" class="detail-label">
                                    Address - Arabic (العنوان)
                                </label>

                                <textarea name="address_arab" id="addressArab" class="form-control text-end" dir="rtl" rows="3">{{ old('address_arab', $teacher->address_arab ?? '') }}</textarea>
                            </div>

                        </div>
                    </div>

                </div>

                {{-- BOTTOM BUTTONS --}}
                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ route('teachers.index') }}" class="btn btn-back">
                        <i class="bi bi-x-circle me-1"></i>
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-save">
                        <i class="bi bi-check-circle me-1"></i>
                        Update Teacher
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection


{{-- =====================
     STYLES
===================== --}}
@push('styles')

<link rel="stylesheet" href="{{ asset('css/dob.css') }}">

<style>
    .teacher-edit-page {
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

    .teacher-main-layout {
        display: grid;
        grid-template-columns: 270px minmax(0, 1fr);
        gap: 20px;
        align-items: start;
    }

    .teacher-photo-card {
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

    .teacher-photo-name {
        color: #101d3b;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 3px;
        overflow-wrap: anywhere;
    }

    .teacher-code {
        color: #64748b;
        font-size: 13px;
    }

    .teacher-fields {
        min-width: 0;
    }

    .detail-label {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #111d3a;
        margin-bottom: 5px;
    }

    .teacher-edit-page .form-control,
    .teacher-edit-page .form-select {
        min-height: 41px;
        padding: 8px 11px;
        border: 1px solid #d6e0ee;
        border-radius: 8px;
        background-color: #f8fafc;
        color: #334155;
        font-size: 14px;
    }

    .teacher-edit-page textarea.form-control {
        min-height: 90px;
    }

    .teacher-edit-page .form-control:focus,
    .teacher-edit-page .form-select:focus {
        border-color: #6b9ce5;
        box-shadow: 0 0 0 .2rem rgba(36, 100, 197, .12);
        background: #fff;
    }

    .btn-back,
    .btn-save,
    .btn-upload,
    .btn-reset-image {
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

    .btn-save,
    .btn-upload {
        background: #2362bd;
        color: #fff;
    }

    .btn-save:hover,
    .btn-upload:hover {
        background: #1c59b3;
        color: #fff;
    }

    .btn-reset-image {
        background: #e8edf5;
        color: #475569;
    }

    .btn-reset-image:hover {
        background: #d9e2ef;
        color: #334155;
    }

    .selected-file-name {
        color: #64748b;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    @media (max-width: 991.98px) {

        .teacher-main-layout {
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

        .teacher-main-layout {
            grid-template-columns: 1fr;
        }

        .teacher-photo-card {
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

    }

</style>

@endpush


{{-- =====================
     SCRIPTS
===================== --}}
@push('scripts')

<script src="{{ asset('js/cud/teacher_cud.js') }}"></script>

<script>
    $(document).ready(function() {

        // =====================
        // TEACHER NAME PREVIEW
        // =====================
        $('#nameKh').on('input', function() {
            let name = $(this).val().trim();

            $('#teacherPhotoName').text(name || '-');
        });

        // =====================
        // INITIALIZE FORM
        // =====================
        if (typeof initializeTeacherForm === 'function') {
            initializeTeacherForm();
        }

    });

</script>

@endpush
