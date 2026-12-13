@extends('layouts.app')

@section('title', 'Add Teacher')

@section('content')

<div class="container-fluid teacher-create-page py-3">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="page-title mb-0">
            <i class="bi bi-person-plus-fill me-2"></i>
            Add New Teacher
        </h2>

        <a href="{{ route('teachers.index') }}" class="btn btn-back">
            <i class="bi bi-arrow-left me-2"></i>
            Back
        </a>
    </div>

    {{-- Errors --}}
    <div id="teacherFormErrors" class="alert alert-danger d-none mb-3"></div>

    <form id="teacherCreateForm" action="{{ route('teachers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- ================================================= --}}
        {{-- TEACHER INFORMATION --}}
        {{-- ================================================= --}}

        <div class="card teacher-panel mb-3">

            <div class="panel-heading">
                <i class="bi bi-person-fill me-2"></i>
                Teacher Information
            </div>

            <div class="card-body">

                <div class="teacher-main-layout">

                    {{-- Teacher Photo --}}
                    <div class="teacher-photo-card">

                        <div class="photo-heading">
                            <i class="bi bi-camera-fill me-2"></i>
                            Teacher Photo (4 × 6)
                        </div>

                        <div class="photo-card-body">

                            <div class="photo-preview-box">
                                <img id="imagePreview"
                                     src="{{ asset('images/teacher_default.png') }}"
                                     data-original="{{ asset('images/teacher_default.png') }}"
                                     data-default="{{ asset('images/teacher_default.png') }}"
                                     alt="Teacher Photo">
                            </div>

                            {{-- Hidden File Input --}}
                            <input type="file" name="image" id="image" class="d-none" accept="image/jpeg,image/png,image/jpg">

                            {{-- Upload Buttons --}}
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

                            {{-- Selected File --}}
                            <div class="selected-file">

                                <i class="bi bi-check-circle-fill text-success"></i>

                                <span id="selectedFileName" title="No file selected">
                                    No file selected
                                </span>

                            </div>

                            <div class="photo-note">
                                JPG, JPEG, PNG. Max 10MB.
                            </div>

                        </div>
                    </div>

                    {{-- Teacher Details --}}
                    <div class="teacher-fields">

                        <div class="row g-3">

                            {{-- Teacher Code (លេខកូដគ្រូ) --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Teacher Code (លេខកូដគ្រូ)
                                </label>

                                <input type="text" name="teacher_code" class="form-control" value="{{ $teacherCode ?? '' }}" readonly>
                            </div>

                            {{-- Khmer Name (ឈ្មោះខ្មែរ) --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Khmer Name (ឈ្មោះខ្មែរ) <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="name_kh" class="form-control" placeholder="បញ្ចូលឈ្មោះជាភាសាខ្មែរ" required>
                            </div>

                            {{-- Arabic Name (ឈ្មោះអារ៉ាប់) --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Arabic Name (الاسم العربي)
                                </label>

                                <input type="text" name="name_arab" class="form-control" placeholder="أدخل الاسم بالعربية" dir="rtl">
                            </div>

                            {{-- Date of Birth (ថ្ងៃខែឆ្នាំកំណើត) --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Date of Birth (ថ្ងៃខែឆ្នាំកំណើត)
                                </label>

                                <input type="text" name="dob" id="dob" class="form-control" placeholder="Select Date of Birth" autocomplete="off">
                            </div>

                            {{-- Place of Birth Khmer (ទីកន្លែងកំណើត) --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Place of Birth - Khmer (ទីកន្លែងកំណើត)
                                </label>

                                <input type="text" name="pob_kh" class="form-control" placeholder="ទីកន្លែងកំណើត">
                            </div>

                            {{-- Place of Birth Arabic --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Place of Birth - Arabic (مكان الميلاد)
                                </label>

                                <input type="text" name="pob_arab" class="form-control" placeholder="مكان الميلاد" dir="rtl">
                            </div>

                            {{-- Education Level (កម្រិតវប្បធម៌) --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Education Level (កម្រិតវប្បធម៌) <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="education_level" class="form-control" placeholder="ឧ. បរិញ្ញាបត្រ, ទី១២..." required>
                            </div>

                            {{-- Start Work Date (កាលបរិច្ឆេទចូលបម្រើការងារ) --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Start Work Date (កាលបរិច្ឆេទចូលបម្រើការងារ) <span class="text-danger">*</span>
                                </label>

                                <input type="date" name="start_work_date" id="startWorkDate" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>

                            {{-- Years of Service in Education (ចំនួនឆ្នាំបម្រើការអប់រំ) --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Years of Service in Education (ចំនួនឆ្នាំបម្រើការអប់រំ)
                                </label>

                                <input type="number" name="service_years" id="serviceYears" class="form-control" min="0" max="60" step="1" placeholder="0">
                            </div>

                            {{-- Position / Role (មុខនាទី) --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Position / Role (មុខនាទី) <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="position" class="form-control" placeholder="ឧ. គ្រូបង្រៀន, នាយករង..." required>
                            </div>

                            {{-- Phone (ទូរស័ព្ទ) --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Phone (ទូរស័ព្ទ)
                                </label>

                                <input type="text" name="phone" class="form-control" placeholder="លេខទូរស័ព្ទ">
                            </div>

                            {{-- Address Khmer --}}
                            <div class="col-md-6 col-xl-6">
                                <label class="form-label">
                                    Address - Khmer (អាសយដ្ឋាន)
                                </label>

                                <textarea name="address_kh" class="form-control address-input" rows="2" placeholder="អាសយដ្ឋានបច្ចុប្បន្ន"></textarea>
                            </div>

                            {{-- Address Arabic --}}
                            <div class="col-md-6 col-xl-6">
                                <label class="form-label">
                                    Address - Arabic (العنوان)
                                </label>

                                <textarea name="address_arab" class="form-control address-input" rows="2" placeholder="العنوان الحالي" dir="rtl"></textarea>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ================================================= --}}
        {{-- FORM BUTTONS --}}
        {{-- ================================================= --}}

        <div class="form-actions">

            <a href="{{ route('teachers.index') }}" class="btn btn-cancel">
                <i class="bi bi-slash-circle me-1"></i>
                Cancel
            </a>

            <button type="submit" id="btnSave" class="btn btn-save">
                <i class="bi bi-floppy-fill me-1"></i>
                Save Teacher
            </button>

        </div>

    </form>
</div>

@endsection


{{-- ================================================= --}}
{{-- STYLES --}}
{{-- ================================================= --}}

@push('styles')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="{{ asset('css/dob.css') }}">

<style>
    /* Page Background */
    .teacher-create-page {
        background: #f1f5fc;
        min-height: 100%;
        border-radius: 8px;
    }

    /* Page Header */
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

    /* Main Panels */
    .teacher-panel {
        border: 1px solid #dce5f3;
        border-radius: 11px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(30, 64, 120, .08);
        background: #fff;
    }

    /* Blue Panel Header */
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

    /* Teacher Main Layout */
    .teacher-main-layout {
        display: grid;
        grid-template-columns: 270px minmax(0, 1fr);
        gap: 20px;
        align-items: stretch;
    }

    /* Photo Card */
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

    /* Photo Preview */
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

    /* Upload Buttons */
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

    /* Selected File Name */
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

    /* Form Labels */
    #teacherCreateForm .form-label {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #111d3a;
        margin-bottom: 5px;
    }

    /* Inputs */
    #teacherCreateForm .form-control,
    #teacherCreateForm .form-select {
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

    #teacherCreateForm .form-control:focus,
    #teacherCreateForm .form-select:focus {
        border-color: #4389e8;
        box-shadow: 0 0 0 3px rgba(37, 112, 220, .12);
    }

    #teacherCreateForm input[readonly] {
        background: #eef1f6;
        color: #475569;
    }

    #teacherCreateForm textarea.form-control {
        min-height: 72px;
        resize: vertical;
    }

    /* Teacher Fields */
    .teacher-fields {
        min-width: 0;
    }

    /* Form Actions */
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

    /* Tablet */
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

    /* Mobile */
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


{{-- ================================================= --}}
{{-- SCRIPTS - JQUERY ONLY --}}
{{-- ================================================= --}}

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="{{ asset('js/form/dob.js') }}"></script>
<script src="{{ asset('js/api/teacher_api.js') }}"></script>
<script src="{{ asset('js/cud/teacher_cud.js') }}"></script>

<script>
    $(document).ready(function() {

        // =========================
        // IMAGE CONFIGURATION
        // =========================
        const defaultImage = $('#imagePreview').attr('data-original');
        const maxFileSize = 10 * 1024 * 1024;
        const allowedTypes = ['image/jpeg', 'image/png'];

        function resetImage() {
            $('#image').val('');
            $('#imagePreview').attr('src', defaultImage);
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
                resetImage();
                return;
            }

            if ($.inArray(file.type, allowedTypes) === -1) {
                $('#teacherFormErrors')
                    .removeClass('d-none')
                    .html('<strong>Invalid image format.</strong> Please select JPG, JPEG or PNG.');
                resetImage();
                return;
            }

            if (file.size > maxFileSize) {
                $('#teacherFormErrors')
                    .removeClass('d-none')
                    .html('<strong>Image is too large.</strong> Maximum image size is 10MB.');
                resetImage();
                return;
            }

            $('#teacherFormErrors')
                .addClass('d-none')
                .empty();

            const sizeKB = (file.size / 1024).toFixed(0);
            $('#selectedFileName')
                .text(file.name + ' (' + sizeKB + ' KB)')
                .attr('title', file.name);

            const reader = new FileReader();
            $(reader).on('load', function(event) {
                $('#imagePreview').attr('src', event.target.result);
            });
            reader.readAsDataURL(file);
        });

        $('#btnResetImage').on('click', function() {
            resetImage();
        });

        $('#imagePreview').on('error', function() {
            $(this).attr('src', defaultImage);
        });

        // =========================
        // AUTO-CALCULATE SERVICE YEARS
        // =========================
        $('#startWorkDate').on('change', function() {
            const val = $(this).val();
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
        }).trigger('change');

        // =========================
        // FORM SUBMIT VALIDATION
        // =========================
        $('#teacherCreateForm').on('submit', function(event) {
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