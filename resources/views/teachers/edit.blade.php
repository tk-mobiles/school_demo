@extends('layouts.app')

@section('title', 'Edit Teacher')

@section('content')

@php
    $existingPhoto = !empty($teacher->image)
        ? asset('storage/' . $teacher->image)
        : asset('images/teacher_default.png');
    $defaultPhoto = asset('images/teacher_default.png');
    $hasCustomPhoto = !empty($teacher->image);
@endphp

<div class="container-fluid teacher-edit-page py-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="page-title mb-0">
            <i class="bi bi-pencil-square me-2"></i>
            Edit Teacher
        </h2>

        <a href="{{ route('teachers.index') }}" class="btn btn-back">
            <i class="bi bi-arrow-left me-2"></i>
            Back
        </a>
    </div>

    @if ($errors->any())
        <div id="teacherFormErrors" class="alert alert-danger mb-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @else
        <div id="teacherFormErrors" class="alert alert-danger d-none mb-3"></div>
    @endif

    <form id="teacherEditForm"
          action="{{ route('teachers.update', $teacher->id) }}"
          method="POST"
          enctype="multipart/form-data"
          data-teacher-id="{{ $teacher->id }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="remove_image" id="removeImageFlag" value="0">

        <div class="card teacher-panel mb-3">

            <div class="panel-heading">
                <i class="bi bi-person-fill me-2"></i>
                Teacher Information
            </div>

            <div class="card-body">

                <div class="teacher-main-layout">

                    <div class="teacher-photo-card">

                        <div class="photo-heading">
                            <i class="bi bi-camera-fill me-2"></i>
                            Teacher Photo (4 × 6)
                        </div>

                        <div class="photo-card-body">

                            <div class="photo-preview-box">
                                <img id="imagePreview"
                                     src="{{ $existingPhoto }}"
                                     data-original="{{ $existingPhoto }}"
                                     data-default="{{ $defaultPhoto }}"
                                     data-has-custom="{{ $hasCustomPhoto ? '1' : '0' }}"
                                     alt="Teacher Photo">
                            </div>

                            <input type="file" name="image" id="image" class="d-none" accept="image/jpeg,image/png,image/jpg">

                            <div class="photo-buttons">

                                <label for="image" class="btn btn-upload">
                                    <i class="bi bi-cloud-arrow-up-fill me-1"></i>
                                    Upload Photo
                                </label>

                                <button type="button" id="btnResetImage" class="btn btn-remove">
                                    <i class="bi bi-trash-fill me-1"></i>
                                    Remove
                                </button>

                            </div>

                            <div class="selected-file">

                                <i class="bi bi-check-circle-fill text-success"></i>

                                <span id="selectedFileName"
                                      title="{{ $hasCustomPhoto ? basename($teacher->image) : 'No file selected' }}">
                                    {{ $hasCustomPhoto ? basename($teacher->image) : 'No file selected' }}
                                </span>

                            </div>

                            <div class="photo-note">
                                JPG, JPEG, PNG. Max 10MB.
                            </div>

                        </div>
                    </div>

                    <div class="teacher-fields">

                        <div class="row g-3">

                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Teacher Code (លេខកូដគ្រូ)
                                </label>

                                <input type="text"
                                       name="teacher_code"
                                       class="form-control"
                                       value="{{ old('teacher_code', $teacher->teacher_code ?? '') }}"
                                       readonly>
                            </div>

                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Khmer Name (ឈ្មោះខ្មែរ) <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="name_kh"
                                       class="form-control"
                                       value="{{ old('name_kh', $teacher->name_kh ?? '') }}"
                                       placeholder="បញ្ចូលឈ្មោះជាភាសាខ្មែរ"
                                       required>
                            </div>

                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Arabic Name (الاسم العربي)
                                </label>

                                <input type="text"
                                       name="name_arab"
                                       class="form-control"
                                       value="{{ old('name_arab', $teacher->name_arab ?? '') }}"
                                       placeholder="أدخل الاسم بالعربية"
                                       dir="rtl">
                            </div>

                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Date of Birth (ថ្ងៃខែឆ្នាំកំណើត)
                                </label>

                                <input type="text"
                                       name="dob"
                                       id="dob"
                                       class="form-control"
                                       value="{{ old('dob', $teacher->dob ?? '') }}"
                                       placeholder="Select Date of Birth"
                                       autocomplete="off">
                            </div>

                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Place of Birth - Khmer (ទីកន្លែងកំណើត)
                                </label>

                                <input type="text"
                                       name="pob_kh"
                                       class="form-control"
                                       value="{{ old('pob_kh', $teacher->pob_kh ?? '') }}"
                                       placeholder="ទីកន្លែងកំណើត">
                            </div>

                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Place of Birth - Arabic (مكان الميلاد)
                                </label>

                                <input type="text"
                                       name="pob_arab"
                                       class="form-control"
                                       value="{{ old('pob_arab', $teacher->pob_arab ?? '') }}"
                                       placeholder="مكان الميلاد"
                                       dir="rtl">
                            </div>

                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Education Level (កម្រិតវប្បធម៌) <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="education_level"
                                       class="form-control"
                                       value="{{ old('education_level', $teacher->education_level ?? '') }}"
                                       placeholder="ឧ. បរិញ្ញាបត្រ, ទី១២..."
                                       required>
                            </div>

                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Start Work Date (កាលបរិច្ឆេទចូលបម្រើការងារ) <span class="text-danger">*</span>
                                </label>

                                <input type="date"
                                       name="start_work_date"
                                       id="startWorkDate"
                                       class="form-control"
                                       value="{{ old('start_work_date', $teacher->start_work_date ?? date('Y-m-d')) }}"
                                       required>
                            </div>

                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Years of Service in Education (ចំនួនឆ្នាំបម្រើការអប់រំ)
                                </label>

                                <input type="number"
                                       name="service_years"
                                       id="serviceYears"
                                       class="form-control"
                                       min="0"
                                       max="60"
                                       step="1"
                                       value="{{ old('service_years', $teacher->service_years ?? 0) }}"
                                       placeholder="0">
                            </div>

                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Position / Role (មុខនាទី) <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="position"
                                       class="form-control"
                                       value="{{ old('position', $teacher->position ?? '') }}"
                                       placeholder="ឧ. គ្រូបង្រៀន, នាយករង..."
                                       required>
                            </div>

                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Phone (ទូរស័ព្ទ)
                                </label>

                                <input type="text"
                                       name="phone"
                                       class="form-control"
                                       value="{{ old('phone', $teacher->phone ?? '') }}"
                                       placeholder="លេខទូរស័ព្ទ">
                            </div>

                            <div class="col-md-6 col-xl-6">
                                <label class="form-label">
                                    Address - Khmer (អាសយដ្ឋាន)
                                </label>

                                <textarea name="address_kh"
                                          class="form-control address-input"
                                          rows="2"
                                          placeholder="អាសយដ្ឋានបច្ចុប្បន្ន">{{ old('address_kh', $teacher->address_kh ?? '') }}</textarea>
                            </div>

                            <div class="col-md-6 col-xl-6">
                                <label class="form-label">
                                    Address - Arabic (العنوان)
                                </label>

                                <textarea name="address_arab"
                                          class="form-control address-input"
                                          rows="2"
                                          placeholder="العنوان الحالي"
                                          dir="rtl">{{ old('address_arab', $teacher->address_arab ?? '') }}</textarea>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="form-actions">

            <a href="{{ route('teachers.index') }}" class="btn btn-cancel">
                <i class="bi bi-slash-circle me-1"></i>
                Cancel
            </a>

            <button type="submit" id="btnSave" class="btn btn-save">
                <i class="bi bi-floppy-fill me-1"></i>
                Update Teacher
            </button>

        </div>

    </form>
</div>

@endsection

@push('styles')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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

    .btn-back {
        background: #6c7a90;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 10px 17px;
        font-weight: 600;
    }

    .btn-back:hover {
        background: #536176;
        color: #fff;
    }

    .teacher-panel {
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

    .teacher-panel .card-body {
        padding: 18px 20px;
    }

    .teacher-main-layout {
        display: grid;
        grid-template-columns: 270px minmax(0, 1fr);
        gap: 20px;
        align-items: stretch;
    }

    .teacher-photo-card {
        border: 1px solid #dce5f3;
        border-radius: 9px;
        overflow: hidden;
        background: #fff;
        align-self: start;
    }

    .photo-heading {
        background: #dceeff;
        color: #102044;
        font-size: 15px;
        font-weight: 700;
        padding: 9px 12px;
    }

    .photo-card-body {
        padding: 7px 9px 10px;
        text-align: center;
    }

    .photo-preview-box {
        width: 192px;
        height: 256px;
        margin: 0 auto 8px;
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

    .photo-buttons {
        display: flex;
        justify-content: center;
        gap: 6px;
        width: 100%;
    }

    .photo-buttons .btn {
        flex: 1;
        padding: 9px 5px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        border-radius: 7px;
    }

    .btn-upload {
        background: #1477ef;
        color: #fff;
        border: 1px solid #1477ef;
    }

    .btn-upload:hover {
        background: #075fce;
        color: #fff;
    }

    .btn-remove {
        background: #e83c4b;
        color: #fff;
        border: 1px solid #e83c4b;
    }

    .btn-remove:hover {
        background: #c92335;
        color: #fff;
    }

    .selected-file {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-top: 10px;
        padding: 7px 3px;
        border-bottom: 1px solid #edf0f5;
        font-size: 12px;
        color: #15213d;
        min-width: 0;
    }

    .selected-file i {
        flex-shrink: 0;
        font-size: 15px;
    }

    .selected-file span {
        max-width: 180px;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .photo-note {
        color: #64748b;
        font-size: 11px;
        padding-top: 8px;
    }

    #teacherEditForm .form-label {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #111d3a;
        margin-bottom: 5px;
    }

    #teacherEditForm .form-control,
    #teacherEditForm .form-select {
        width: 100%;
        min-height: 41px;
        border: 1px solid #cbd7e8;
        border-radius: 8px;
        padding: 8px 11px;
        font-size: 14px;
        color: #14213e;
        background-color: #fff;
        box-shadow: 0 1px 2px rgba(0, 0, 0, .02);
    }

    #teacherEditForm .form-control:focus,
    #teacherEditForm .form-select:focus {
        border-color: #4389e8;
        box-shadow: 0 0 0 3px rgba(37, 112, 220, .12);
    }

    #teacherEditForm input[readonly] {
        background: #eef1f6;
        color: #475569;
    }

    #teacherEditForm textarea.form-control {
        min-height: 72px;
        resize: vertical;
    }

    .teacher-fields {
        min-width: 0;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 8px 0 12px;
    }

    .form-actions .btn {
        min-width: 145px;
        padding: 11px 17px;
        border-radius: 9px;
        font-weight: 700;
    }

    .btn-cancel {
        color: #34425d;
        background: #fff;
        border: 1px solid #cbd7e8;
    }

    .btn-cancel:hover {
        background: #edf2fa;
        color: #17213a;
    }

    .btn-save {
        color: #fff;
        background: #1477ef;
        border: 1px solid #1477ef;
    }

    .btn-save:hover {
        color: #fff;
        background: #075fce;
    }

    .btn-save:disabled {
        opacity: .7;
        cursor: not-allowed;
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

        .photo-buttons {
            flex-direction: column;
        }

        .photo-buttons .btn {
            width: 100%;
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

        .photo-buttons {
            flex-direction: row;
        }

        .photo-buttons .btn {
            width: auto;
        }

        .teacher-panel .card-body {
            padding: 12px;
        }

        .form-actions .btn {
            min-width: 110px;
        }
    }
</style>

@endpush

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="{{ asset('js/form/dob.js') }}"></script>
<script src="{{ asset('js/api/teacher_api.js') }}"></script>
<script src="{{ asset('js/cud/teacher_cud.js') }}"></script>

<script>
    $(document).ready(function() {

        const $preview = $('#imagePreview');
        const originalImage = $preview.attr('data-original');
        const defaultImage = $preview.attr('data-default');
        const maxFileSize = 10 * 1024 * 1024;
        const allowedTypes = ['image/jpeg', 'image/png'];

        function clearNewSelectionOnly() {
            $('#image').val('');
            $preview.attr('src', originalImage);
        }

        function resetToDefaultImage() {
            $('#image').val('');
            $preview.attr('src', defaultImage);
            $('#removeImageFlag').val('1');
            $('#selectedFileName')
                .text('No file selected')
                .attr('title', 'No file selected');
            $('#teacherFormErrors')
                .addClass('d-none')
                .empty();
        }

        $('#image').on('change', function() {
            const file = this.files[0];

            if (!file) {
                return;
            }

            if ($.inArray(file.type, allowedTypes) === -1) {
                $('#teacherFormErrors')
                    .removeClass('d-none')
                    .html('<strong>Invalid image format.</strong> Please select JPG, JPEG or PNG.');
                $('#image').val('');
                return;
            }

            if (file.size > maxFileSize) {
                $('#teacherFormErrors')
                    .removeClass('d-none')
                    .html('<strong>Image is too large.</strong> Maximum image size is 10MB.');
                $('#image').val('');
                return;
            }

            $('#removeImageFlag').val('0');
            $('#teacherFormErrors')
                .addClass('d-none')
                .empty();

            const sizeKB = (file.size / 1024).toFixed(0);
            $('#selectedFileName')
                .text(file.name + ' (' + sizeKB + ' KB)')
                .attr('title', file.name);

            const reader = new FileReader();
            $(reader).on('load', function(event) {
                $preview.attr('src', event.target.result);
            });
            reader.readAsDataURL(file);
        });

        $('#btnResetImage').on('click', function() {
            resetToDefaultImage();
        });

        $preview.on('error', function() {
            $(this).attr('src', defaultImage);
        });

        function calculateServiceYears() {
            const val = $('#startWorkDate').val();
            if (!val) return;

            const start = new Date(val + 'T00:00:00');
            if (isNaN(start.getTime())) return;

            const now = new Date();
            let years = now.getFullYear() - start.getFullYear();
            const monthDiff = now.getMonth() - start.getMonth();
            if (monthDiff < 0 || (monthDiff === 0 && now.getDate() < start.getDate())) {
                years--;
            }

            $('#serviceYears').val(Math.max(0, years));
        }

        $('#startWorkDate').on('change', calculateServiceYears);

        $('#teacherEditForm').on('submit', function(event) {
            const fileInput = $('#image')[0];

            if (fileInput.files.length > 0) {
                const file = fileInput.files[0];

                if ($.inArray(file.type, allowedTypes) === -1) {
                    event.preventDefault();
                    $('#teacherFormErrors')
                        .removeClass('d-none')
                        .html('Please select a JPG, JPEG or PNG image.');
                    return false;
                }

                if (file.size > maxFileSize) {
                    event.preventDefault();
                    $('#teacherFormErrors')
                        .removeClass('d-none')
                        .html('Image size must not exceed 10MB.');
                    return false;
                }
            }
        });

    });
</script>

@endpush