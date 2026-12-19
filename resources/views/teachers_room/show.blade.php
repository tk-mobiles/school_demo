@extends('layouts.app')

@section('title', 'Teacher Details')

@section('content')

@php
    $parseDate = function ($value) {
        if (empty($value)) {
            return null;
        }
        return $value instanceof \Carbon\CarbonInterface
            ? $value
            : \Carbon\Carbon::parse($value);
    };

    $dobDate = $parseDate($teacher->dob ?? null);
    $workDate = $teacher->start_work_date ?? $teacher->joined_date ?? $teacher->hire_date ?? null;
    $parsedWorkDate = $parseDate($workDate);
    $createdAt = $parseDate($teacher->created_at ?? null);
    $updatedAt = $parseDate($teacher->updated_at ?? null);

    $serviceYears = $teacher->service_years
        ?? $teacher->years_of_service
        ?? ($parsedWorkDate ? $parsedWorkDate->diffInYears(now()) : null);

    $defaultPhoto = asset('images/teacher_default.png');
    $rawImage = $teacher->image ?? null;
    $cleanPath = $rawImage ? ltrim(preg_replace('#^(storage/|public/)#', '', $rawImage), '/') : null;
    $photoUrl = $cleanPath ? asset('storage/' . $cleanPath) : $defaultPhoto;
@endphp

<div class="container-fluid teacher-details-page py-3">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h2 class="page-title mb-0">
            <i class="bi bi-person-badge-fill me-2"></i>
            Teacher Details
        </h2>

        <div class="d-flex gap-2">

            <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-edit">
                <i class="bi bi-pencil-square me-1"></i>
                Edit
            </a>

            <a href="{{ route('teachers.index') }}" class="btn btn-back">
                <i class="bi bi-arrow-left me-1"></i>
                Back
            </a>

        </div>
    </div>


    {{-- TEACHER INFORMATION --}}
    <div class="card details-panel mb-3">

        <div class="panel-heading">
            <i class="bi bi-person-fill me-2"></i>
            Teacher Information
        </div>

        <div class="card-body">

            <div class="teacher-main-layout">

                {{-- TEACHER PHOTO --}}
                <div class="teacher-photo-card">

                    <div class="photo-heading">
                        <i class="bi bi-camera-fill me-2"></i>
                        Teacher Photo (4 × 6)
                    </div>

                    <div class="photo-card-body">

                        <div class="photo-preview-box">

                            <img id="teacherDetailPhoto"
                                 src="{{ $photoUrl }}"
                                 data-default="{{ $defaultPhoto }}"
                                 alt="Teacher Photo"
                                 onerror="this.onerror=null; if (this.src !== this.dataset.default) { this.src = this.dataset.default; } else { this.removeAttribute('src'); this.classList.add('d-none'); }">

                        </div>

                        <div class="teacher-photo-name">
                            {{ $teacher->name_kh ?: '-' }}
                        </div>

                        <div class="teacher-code">
                            {{ $teacher->teacher_code ?? $teacher->code ?? '-' }}
                        </div>

                    </div>
                </div>


                {{-- TEACHER DETAILS --}}
                <div class="teacher-fields">

                    <div class="row g-3">

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Teacher Code (លេខកូដគ្រូ)</label>
                            <div class="detail-value">
                                {{ $teacher->teacher_code ?? $teacher->code ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Khmer Name (ឈ្មោះខ្មែរ)</label>
                            <div class="detail-value">
                                {{ $teacher->name_kh ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Arabic Name (الاسم العربي)</label>
                            <div class="detail-value text-end" dir="rtl">
                                {{ $teacher->name_arab ?? $teacher->name_ar ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Date of Birth (ថ្ងៃខែឆ្នាំកំណើត)</label>
                            <div class="detail-value">
                                {{ $dobDate ? $dobDate->format('d-m-Y') : '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Place of Birth - Khmer (ទីកន្លែងកំណើត)</label>
                            <div class="detail-value">
                                {{ $teacher->pob_kh ?? $teacher->pob ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Place of Birth - Arabic (مكان الميلاد)</label>
                            <div class="detail-value text-end" dir="rtl">
                                {{ $teacher->pob_arab ?? $teacher->pob_ar ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Education Level (កម្រិតវប្បធម៌)</label>
                            <div class="detail-value">
                                {{ $teacher->education_level_kh ?? $teacher->education_level ?? $teacher->culture_level ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Start Work Date (កាលបរិច្ឆេទចូលបម្រើការងារ)</label>
                            <div class="detail-value">
                                {{ $parsedWorkDate ? $parsedWorkDate->format('d-m-Y') : '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Years in Education (ចំនួនឆ្នាំបម្រើការអប់រំ)</label>
                            <div class="detail-value">
                                {{ $serviceYears !== null ? $serviceYears : '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Position / Role (មុខនាទី)</label>
                            <div class="detail-value">
                                {{ $teacher->position_kh ?? $teacher->position ?? $teacher->role ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Phone (ទូរស័ព្ទ)</label>
                            <div class="detail-value">
                                {{ $teacher->phone ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <label class="detail-label">Status</label>
                            <div class="detail-value">
                                @if($teacher->status ?? true)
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

                        <div class="col-md-6">
                            <label class="detail-label">Address - Khmer (អាសយដ្ឋាន)</label>
                            <div class="detail-value detail-text">
                                {{ $teacher->address_kh ?? $teacher->address ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="detail-label">Address - Arabic (العنوان)</label>
                            <div class="detail-value detail-text text-end" dir="rtl">
                                {{ $teacher->address_arab ?? $teacher->address_ar ?: '-' }}
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>


    {{-- SYSTEM INFORMATION --}}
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
                        {{ $createdAt ? $createdAt->format('d-m-Y H:i') : '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="detail-label">Updated At</label>
                    <div class="detail-value">
                        {{ $updatedAt ? $updatedAt->format('d-m-Y H:i') : '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>


    {{-- BOTTOM BUTTONS --}}
    <div class="d-flex justify-content-end gap-2 mb-3">

        <a href="{{ route('teachers.index') }}" class="btn btn-back">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>

        <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-edit">
            <i class="bi bi-pencil-square me-1"></i>
            Edit Teacher
        </a>

    </div>

</div>

@endsection


{{-- STYLES --}}
@push('styles')

<style>
    /* PAGE */
    .teacher-details-page {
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

    /* TEACHER MAIN LAYOUT */
    .teacher-main-layout {
        display: grid;
        grid-template-columns: 270px minmax(0, 1fr);
        gap: 20px;
        align-items: start;
    }

    /* TEACHER PHOTO */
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
    }

    .teacher-code {
        color: #64748b;
        font-size: 13px;
    }

    /* DETAIL VALUES */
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

    /* TEACHER STATUS */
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


{{-- SCRIPTS --}}
@push('scripts')

<script>
    $(document).ready(function() {
        $('#teacherDetailPhoto').on('error', function() {
            const defaultImage = $(this).data('default');
            if ($(this).attr('src') !== defaultImage) {
                $(this).attr('src', defaultImage);
            } else {
                $(this).removeAttr('src').addClass('d-none');
            }
        });
    });
</script>

@endpush