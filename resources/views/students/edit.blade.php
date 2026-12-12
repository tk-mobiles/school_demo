@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<div class="container-fluid student-create-page py-3">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="page-title mb-0">
            <i class="bi bi-people-fill me-2"></i>
            Edit Student
        </h2>

        <a href="{{ route('students.index') }}" class="btn btn-back">
            <i class="bi bi-arrow-left me-2"></i>
            Back
        </a>
    </div>

    {{-- Errors --}}
    <div id="studentFormErrors" class="alert alert-danger d-none mb-3"></div>

    <form id="studentEditForm" enctype="multipart/form-data">

        @csrf

        <input type="hidden" id="student_id" value="{{ $student->id }}">

        {{-- ================================================= --}}
        {{-- STUDENT INFORMATION --}}
        {{-- ================================================= --}}

        <div class="card student-panel mb-3">

            <div class="panel-heading">
                <i class="bi bi-person-fill me-2"></i>
                Student Information
            </div>

            <div class="card-body">

                <div class="student-main-layout">

                    {{-- Student Photo --}}
                    <div class="student-photo-card">

                        <div class="photo-heading">
                            <i class="bi bi-camera-fill me-2"></i>
                            Student Photo (4 × 6)
                        </div>

                        <div class="photo-card-body">

                            <div class="photo-preview-box">
                                <img id="imagePreview" src="{{ $student->image? asset('storage/' . $student->image) : asset('images/student_default.png') }}" data-original="{{ $student->image? asset('storage/' . $student->image) : asset('images/student_default.png') }}" data-default="{{ asset('images/student_default.png') }}" alt="Student Photo">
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

                                <span id="selectedFileName" title="{{ $student->image ? basename($student->image) : 'No photo selected' }}">
                                    {{ $student->image ? basename($student->image) : 'No photo selected' }}
                                </span>

                            </div>

                            <div class="photo-note">
                                Leave empty to keep current photo.
                                <br>
                                JPG, JPEG, PNG. Max 2MB.
                            </div>

                        </div>
                    </div>

                    {{-- Student Fields --}}
                    <div class="student-fields">

                        <div class="row g-3">

                            {{-- Student Code --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Student Code
                                </label>

                                <input type="text" name="student_code" class="form-control" value="{{ $student->student_code }}" readonly>
                            </div>

                            {{-- Khmer Name --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Khmer Name <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="name_kh" class="form-control" value="{{ $student->name_kh }}" placeholder="Enter Khmer name" required>

                                <div class="invalid-feedback"></div>
                            </div>

                            {{-- Arabic Name --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Arabic Name
                                </label>

                                <input type="text" name="name_arab" class="form-control" value="{{ $student->name_arab }}" placeholder="Enter Arabic name" dir="rtl">

                                <div class="invalid-feedback"></div>
                            </div>

                            {{-- Date of Birth --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Date of Birth
                                </label>

                                <input type="date" name="dob" class="form-control" value="{{ $student->dob?->format('Y-m-d') }}">

                                <div class="invalid-feedback"></div>
                            </div>

                            {{-- Place of Birth Khmer --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Place of Birth (Khmer)
                                </label>

                                <input type="text" name="pob_kh" class="form-control" value="{{ $student->pob_kh }}" placeholder="ទីកន្លែងកំណើត">

                                <div class="invalid-feedback"></div>
                            </div>

                            {{-- Place of Birth Arabic --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Place of Birth (Arabic)
                                </label>

                                <input type="text" name="pob_arab" class="form-control" value="{{ $student->pob_arab }}" placeholder="مكان الميلاد" dir="rtl">

                                <div class="invalid-feedback"></div>
                            </div>

                            {{-- Phone --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Phone
                                </label>

                                <input type="text" name="phone" class="form-control" value="{{ $student->phone }}" placeholder="Phone number">

                                <div class="invalid-feedback"></div>
                            </div>

                            {{-- Student Type --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Student Type <span class="text-danger">*</span>
                                </label>

                                <select name="student_type_id" class="form-select" required>
                                    <option value="">Select Student Type</option>

                                    @foreach($studentTypes as $type)
                                    <option value="{{ $type->student_type_id }}" {{ $student->student_type_id == $type->student_type_id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                    @endforeach

                                </select>

                                <div class="invalid-feedback"></div>
                            </div>

                            {{-- Student Stay --}}
                            <div class="col-md-6 col-xl-4">
                                <label class="form-label">
                                    Student Stay <span class="text-danger">*</span>
                                </label>

                                <select name="student_stay_id" class="form-select" required>
                                    <option value="">Select Student Stay</option>

                                    @foreach($studentStays as $stay)
                                    <option value="{{ $stay->student_stay_id }}" {{ $student->student_stay_id == $stay->student_stay_id ? 'selected' : '' }}>
                                        {{ $stay->name }}
                                    </option>
                                    @endforeach

                                </select>

                                <div class="invalid-feedback"></div>
                            </div>

                            {{-- Address Khmer --}}
                            <div class="col-md-6 col-xl-6">
                                <label class="form-label">
                                    Address (Khmer)
                                </label>

                                <textarea name="address_kh" class="form-control address-input" rows="2" placeholder="អាសយដ្ឋាន">{{ $student->address_kh }}</textarea>

                                <div class="invalid-feedback"></div>
                            </div>

                            {{-- Address Arabic --}}
                            <div class="col-md-6 col-xl-6">
                                <label class="form-label">
                                    Address (Arabic)
                                </label>

                                <textarea name="address_arab" class="form-control address-input" rows="2" placeholder="العنوان" dir="rtl">{{ $student->address_arab }}</textarea>

                                <div class="invalid-feedback"></div>
                            </div>

                            {{-- Registration Date --}}
                            <div class="col-md-6 col-xl-6">
                                <label class="form-label">
                                    Registration Date
                                </label>

                                <input type="date" name="enrollment_date" class="form-control" value="{{ $student->enrollment_date?->format('Y-m-d') }}" readonly>
                            </div>

                            {{-- Status --}}
                            <div class="col-md-6 col-xl-6">
                                <label class="form-label">
                                    Status <span class="text-danger">*</span>
                                </label>

                                <select name="status" class="form-select" required>
                                    <option value="1" {{ $student->status ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0" {{ !$student->status ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>

                                <div class="invalid-feedback"></div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ================================================= --}}
        {{-- PARENT INFORMATION --}}
        {{-- ================================================= --}}

        <div class="card student-panel mb-3">

            <div class="panel-heading">
                <i class="bi bi-people-fill me-2"></i>
                Parent Information
            </div>

            <div class="card-body">

                <div class="row g-3">

                    {{-- Father Khmer --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Father Name (Khmer)
                        </label>

                        <input type="text" name="father_name_kh" class="form-control" value="{{ $student->father_name_kh }}" placeholder="ឈ្មោះឪពុក">

                        <div class="invalid-feedback"></div>
                    </div>

                    {{-- Father Arabic --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Father Name (Arabic)
                        </label>

                        <input type="text" name="father_name_arab" class="form-control" value="{{ $student->father_name_arab }}" placeholder="اسم الأب" dir="rtl">

                        <div class="invalid-feedback"></div>
                    </div>

                    {{-- Mother Khmer --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Mother Name (Khmer)
                        </label>

                        <input type="text" name="mother_name_kh" class="form-control" value="{{ $student->mother_name_kh }}" placeholder="ឈ្មោះម្ដាយ">

                        <div class="invalid-feedback"></div>
                    </div>

                    {{-- Mother Arabic --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Mother Name (Arabic)
                        </label>

                        <input type="text" name="mother_name_arab" class="form-control" value="{{ $student->mother_name_arab }}" placeholder="اسم الأم" dir="rtl">

                        <div class="invalid-feedback"></div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ================================================= --}}
        {{-- FORM BUTTONS --}}
        {{-- ================================================= --}}

        <div class="form-actions">

            <a href="{{ route('students.index') }}" class="btn btn-cancel">
                <i class="bi bi-slash-circle me-1"></i>
                Cancel
            </a>

            <button type="submit" id="btnUpdate" class="btn btn-save">
                <i class="bi bi-floppy-fill me-1"></i>
                Update Student
            </button>

        </div>

    </form>
</div>

@endsection


{{-- ================================================= --}}
{{-- STYLES --}}
{{-- ================================================= --}}

@push('styles')

<style>
    /* Page Background */
    .student-create-page {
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
    .student-panel {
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

    .student-panel .card-body {
        padding: 18px 20px;
    }

    /* Student Main Layout */
    .student-main-layout {
        display: grid;
        grid-template-columns: 270px minmax(0, 1fr);
        gap: 20px;
        align-items: stretch;
    }

    /* Photo Card */
    .student-photo-card {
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

    /* Selected File */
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
    #studentEditForm .form-label {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #111d3a;
        margin-bottom: 5px;
    }

    /* Inputs */
    #studentEditForm .form-control,
    #studentEditForm .form-select {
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

    #studentEditForm .form-control:focus,
    #studentEditForm .form-select:focus {
        border-color: #4389e8;
        box-shadow: 0 0 0 3px rgba(37, 112, 220, .12);
    }

    #studentEditForm input[readonly] {
        background: #eef1f6;
        color: #475569;
    }

    #studentEditForm textarea.form-control {
        min-height: 72px;
        resize: vertical;
    }

    .student-fields {
        min-width: 0;
    }

    /* Validation */
    #studentEditForm .is-invalid {
        border-color: #dc3545;
    }

    #studentEditForm .invalid-feedback {
        font-size: 12px;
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
        .student-main-layout {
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

        .photo-buttons {
            flex-direction: row;
        }

        .photo-buttons .btn {
            width: auto;
        }

        .student-panel .card-body {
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

<script src="{{ asset('js/api/student_api.js') }}"></script>
<script src="{{ asset('js/cud/student_cud.js') }}"></script>

<script>
    $(document).ready(function() {

        // =========================
        // IMAGE CONFIGURATION
        // =========================
        const originalImage = $('#imagePreview').attr('data-original');
        const defaultImage = $('#imagePreview').attr('data-default');

        const maxFileSize = 2 * 1024 * 1024;

        const allowedTypes = [
            'image/jpeg'
            , 'image/png'
        ];


        // =========================
        // RESET IMAGE
        // =========================
        function resetImage() {

            // Clear selected file
            $('#image').val('');

            // Restore default image
            $('#imagePreview').attr('src', defaultImage);

            // Reset file name
            $('#selectedFileName')
                .text('No photo selected')
                .attr('title', 'No photo selected');

            // Clear image errors
            $('#studentFormErrors')
                .addClass('d-none')
                .empty();
        }


        // =========================
        // RESTORE ORIGINAL IMAGE
        // =========================
        function restoreOriginalImage() {

            $('#image').val('');

            $('#imagePreview').attr('src', originalImage);

            let originalName = originalImage.split('/').pop();

            if (originalImage === defaultImage) {
                originalName = 'No photo selected';
            }

            $('#selectedFileName')
                .text(originalName)
                .attr('title', originalName);

            $('#studentFormErrors')
                .addClass('d-none')
                .empty();
        }


        // =========================
        // IMAGE PREVIEW
        // =========================
        $('#image').on('change', function() {

            const file = this.files[0];

            if (!file) {
                return;
            }

            // Validate image type
            if ($.inArray(file.type, allowedTypes) === -1) {

                $('#studentFormErrors')
                    .removeClass('d-none')
                    .text('Invalid image format. Please select JPG, JPEG or PNG.');

                $('#image').val('');

                return;
            }

            // Validate image size
            if (file.size > maxFileSize) {

                $('#studentFormErrors')
                    .removeClass('d-none')
                    .text('Image size must not exceed 2MB.');

                $('#image').val('');

                return;
            }

            // Clear previous errors
            $('#studentFormErrors')
                .addClass('d-none')
                .empty();

            // Display file name and size
            const sizeKB = (file.size / 1024).toFixed(0);

            $('#selectedFileName')
                .text(file.name + ' (' + sizeKB + ' KB)')
                .attr('title', file.name);

            // Preview selected image
            const reader = new FileReader();

            $(reader).on('load', function(event) {

                $('#imagePreview').attr('src', event.target.result);

            });

            reader.readAsDataURL(file);
        });


        // =========================
        // REMOVE IMAGE
        // =========================
        $('#btnResetImage').on('click', function() {

            resetImage();

        });


        // =========================
        // IMAGE LOAD ERROR
        // =========================
        $('#imagePreview').on('error', function() {

            $(this).attr('src', defaultImage);

        });


        // =========================
        // CLEAR FIELD VALIDATION
        // =========================
        $('#studentEditForm').on('input change', 'input, select, textarea', function() {

            $(this).removeClass('is-invalid');

            $(this).siblings('.invalid-feedback').text('');

        });


        // =========================
        // FORM SUBMIT IMAGE VALIDATION
        // =========================
        $('#studentEditForm').on('submit', function(event) {

            const fileInput = $('#image')[0];

            if (fileInput.files.length > 0) {

                const file = fileInput.files[0];

                if ($.inArray(file.type, allowedTypes) === -1) {

                    event.preventDefault();

                    $('#studentFormErrors')
                        .removeClass('d-none')
                        .text('Please select a JPG, JPEG or PNG image.');

                    return false;
                }

                if (file.size > maxFileSize) {

                    event.preventDefault();

                    $('#studentFormErrors')
                        .removeClass('d-none')
                        .text('Image size must not exceed 2MB.');

                    return false;
                }
            }

        });

    });

</script>

@endpush
