@extends('layouts.app')

@section('title', 'Teacher List')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0" id="pageTitle" data-kh="បញ្ជីគ្រូ" data-ar="قائمة المعلمين">
            បញ្ជីគ្រូ
        </h3>

        <a href="{{ route('teachers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>
            <span id="addTeacherText" data-kh="បន្ថែមគ្រូ" data-ar="إضافة معلم">
                បន្ថែមគ្រូ
            </span>
        </a>
    </div>

    {{-- SEARCH AND FILTERS --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            {{-- LANGUAGE BUTTONS --}}
            <div class="d-flex justify-content-end gap-2 mb-3">

                <button type="button" id="btnKhmer" class="btn btn-primary">
                    <i class="bi bi-translate"></i> ភាសាខ្មែរ
                </button>

                <button type="button" id="btnArabic" class="btn btn-outline-primary">
                    <i class="bi bi-translate"></i> ភាសាអារ៉ាប់
                </button>

            </div>

            <div class="row g-3">

                {{-- SEARCH --}}
                <div class="col-md-4">

                    <label class="form-label" id="searchLabel" data-kh="ស្វែងរកគ្រូ" data-ar="بحث عن معلم">
                        ស្វែងរកគ្រូ
                    </label>

                    <input type="text" id="searchInput" class="form-control" data-kh-placeholder="ស្វែងរកតាមលេខកូដ ឬឈ្មោះ..." data-ar-placeholder="ابحث بالرمز أو الاسم..." placeholder="ស្វែងរកតាមលេខកូដ ឬឈ្មោះ..." autocomplete="off">

                </div>

            </div>

        </div>
    </div>

    {{-- TEACHER TABLE --}}
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle text-nowrap" id="teacherTable" style="width: max-content; min-width: 100%;">

                    <thead class="table-primary">
                        <tr>

                            <th data-kh="ល.រ" data-ar="الرقم">ល.រ</th>

                            <th data-kh="រូបភាព" data-ar="الصورة">រូបភាព</th>

                            <th data-kh="លេខកូដគ្រូ" data-ar="رمز المعلم">លេខកូដគ្រូ</th>

                            <th class="khmer-column" data-kh="ឈ្មោះខ្មែរ" data-ar="الاسم الخميري">
                                ឈ្មោះខ្មែរ
                            </th>

                            <th class="arabic-column d-none text-end" dir="rtl" data-kh="ឈ្មោះអារ៉ាប់" data-ar="الاسم العربي">
                                الاسم العربي
                            </th>

                            <th data-kh="ថ្ងៃខែឆ្នាំកំណើត" data-ar="تاريخ الميلاد">
                                ថ្ងៃខែឆ្នាំកំណើត
                            </th>

                            <th data-kh="ទីកន្លែងកំណើត" data-ar="مكان الميلاد">
                                ទីកន្លែងកំណើត
                            </th>

                            <th data-kh="កម្រិតវប្បធម៌" data-ar="المستوى الثقافي">
                                កម្រិតវប្បធម៌
                            </th>

                            <th data-kh="កាលបរិច្ឆេទចូលបម្រើការងារ" data-ar="تاريخ بدء العمل">
                                កាលបរិច្ឆេទចូលបម្រើការងារ
                            </th>

                            <th data-kh="ចំនួនឆ្នាំបម្រើការអប់រំ" data-ar="سنوات الخدمة التعليمية">
                                ចំនួនឆ្នាំបម្រើការអប់រំ
                            </th>

                            <th data-kh="មុខនាទី" data-ar="المنصب">
                                មុខនាទី
                            </th>

                            <th data-kh="ទូរស័ព្ទ" data-ar="رقم الهاتف">
                                ទូរស័ព្ទ
                            </th>

                            <th data-kh="សកម្មភាព" data-ar="الإجراءات">
                                សកម្មភាព
                            </th>

                        </tr>
                    </thead>

                    <tbody id="teacherTableBody">

                        @forelse($teachers as $teacher)

                        @php
                        $defaultPhoto = asset('images/teacher_default.png');

                        $rawImage = $teacher->image ?? null;

                        $cleanPath = $rawImage
                        ? ltrim(preg_replace('#^(storage/|public/)#', '', $rawImage), '/')
                        : null;

                        $photoUrl = $cleanPath
                        ? asset('storage/' . $cleanPath)
                        : $defaultPhoto;

                        $rowNumber = method_exists($teachers, 'firstItem')
                        ? ($teachers->firstItem() + $loop->index)
                        : $loop->iteration;

                        $workDate = $teacher->start_work_date
                        ?? $teacher->joined_date
                        ?? $teacher->hire_date
                        ?? null;

                        $parsedWorkDate = $workDate
                        ? \Carbon\Carbon::parse($workDate)
                        : null;

                        $serviceYears = $teacher->service_years
                        ?? $teacher->years_of_service
                        ?? ($parsedWorkDate
                        ? $parsedWorkDate->diffInYears(now())
                        : null);
                        @endphp

                        <tr class="teacher-row">

                            {{-- NO --}}
                            <td>{{ $rowNumber }}</td>

                            {{-- PHOTO --}}
                            <td class="text-center">
                                <div class="teacher-image-box">
                                    <img src="{{ $teacher->image
                                            ? asset('storage/' . $teacher->image)
                                            : asset('images/teacher_default.png') }}" alt="Teacher Photo" onerror="this.onerror=null; this.src='{{ asset('images/teacher_default.png') }}';">
                                </div>
                            </td>

                            {{-- TEACHER CODE --}}
                            <td>
                                {{ $teacher->teacher_code ?? $teacher->code ?? '-' }}
                            </td>

                            {{-- KHMER NAME --}}
                            <td class="khmer-column">
                                {{ $teacher->name_kh ?? '-' }}
                            </td>

                            {{-- ARABIC NAME --}}
                            <td class="arabic-column d-none text-end" dir="rtl" style="font-family: Arial, sans-serif;">
                                {{ $teacher->name_arab ?? $teacher->name_ar ?? '-' }}
                            </td>

                            {{-- DOB --}}
                            <td>
                                {{ $teacher->dob
                                    ? \Carbon\Carbon::parse($teacher->dob)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            {{-- POB --}}
                            <td class="record-text" data-kh="{{ $teacher->pob_kh ?? $teacher->pob ?? '-' }}" data-ar="{{ $teacher->pob_arab ?? $teacher->pob_ar ?? $teacher->pob_kh ?? '-' }}">
                                {{ $teacher->pob_kh ?? $teacher->pob ?? '-' }}
                            </td>

                            {{-- EDUCATION LEVEL --}}
                            <td class="record-text" data-kh="{{ $teacher->education_level_kh ?? $teacher->education_level ?? $teacher->culture_level ?? '-' }}" data-ar="{{ $teacher->education_level_ar ?? $teacher->education_level ?? '-' }}">
                                {{ $teacher->education_level_kh ?? $teacher->education_level ?? $teacher->culture_level ?? '-' }}
                            </td>

                            {{-- START WORK DATE --}}
                            <td>
                                {{ $parsedWorkDate
                                    ? $parsedWorkDate->format('d-m-Y')
                                    : '-' }}
                            </td>

                            {{-- SERVICE YEARS --}}
                            <td>
                                {{ $serviceYears !== null ? $serviceYears : '-' }}
                            </td>

                            {{-- POSITION --}}
                            <td class="record-text" data-kh="{{ $teacher->position_kh ?? $teacher->position ?? $teacher->role ?? '-' }}" data-ar="{{ $teacher->position_ar ?? $teacher->position ?? '-' }}">
                                {{ $teacher->position_kh ?? $teacher->position ?? $teacher->role ?? '-' }}
                            </td>

                            {{-- PHONE --}}
                            <td>
                                {{ $teacher->phone ?? '-' }}
                            </td>

                            {{-- ACTION --}}
                            <td>
                                <div class="d-flex gap-1">

                                    {{-- VIEW --}}
                                    <a href="{{ route('teachers.show', $teacher->id) }}" class="btn btn-info btn-sm" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- DELETE --}}
                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeTeacher({{ $teacher->id }}, @js($teacher->name_kh))" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </div>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="13" class="text-center text-muted py-3">
                                មិនមានទិន្នន័យគ្រូទេ។
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- NO SEARCH RESULT --}}
            <div id="noSearchResult" class="text-center text-muted py-3" style="display: none;">
                រកមិនឃើញទិន្នន័យគ្រូទេ។
            </div>

            {{-- PAGINATION --}}
            @if(method_exists($teachers, 'total'))

            <div id="teacherPagination" class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-3">

                <div class="text-muted" id="paginationText">
                    Showing {{ $teachers->firstItem() ?? 0 }}
                    to {{ $teachers->lastItem() ?? 0 }}
                    of {{ $teachers->total() }} teachers
                </div>

                <div>
                    {{ $teachers->links('pagination::bootstrap-5') }}
                </div>

            </div>

            @endif

        </div>
    </div>

</div>

@endsection


{{-- =====================
     STYLES
===================== --}}
@push('styles')

<style>
    /* TEACHER IMAGE */
    .teacher-image-box {
        width: 45px;
        height: 67.5px;
        overflow: hidden;
        margin: auto;
        border: 1px solid #dee2e6;
        border-radius: 4px;
    }

    .teacher-image-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

</style>

@endpush


{{-- =====================
     SCRIPTS
===================== --}}
@push('scripts')

<script src="{{ asset('js/api/teacher_api.js') }}"></script>
<script src="{{ asset('js/cud/teacher_cud.js') }}"></script>

<script>
    $(document).ready(function() {

        // =====================
        // LANGUAGE
        // =====================
        function applyLanguage(lang) {

            const isArabic = lang === 'ar';

            $('.khmer-column').toggleClass('d-none', isArabic);
            $('.arabic-column').toggleClass('d-none', !isArabic);

            const attr = isArabic ? 'data-ar' : 'data-kh';

            const placeholderAttr = isArabic ?
                'data-ar-placeholder' :
                'data-kh-placeholder';

            $('#pageTitle, #addTeacherText, #searchLabel, #teacherTable thead th, .record-text, .status-text')
                .each(function() {

                    const text = $(this).attr(attr);

                    if (text !== undefined) {
                        $(this).text(text);
                    }

                });

            const searchPlaceholder = $('#searchInput').attr(placeholderAttr);

            if (searchPlaceholder !== undefined) {
                $('#searchInput').attr('placeholder', searchPlaceholder);
            }

            $('#teacherTable').attr('dir', isArabic ? 'rtl' : 'ltr');

            $('#btnKhmer')
                .toggleClass('btn-primary', !isArabic)
                .toggleClass('btn-outline-primary', isArabic);

            $('#btnArabic')
                .toggleClass('btn-primary', isArabic)
                .toggleClass('btn-outline-primary', !isArabic);

        }

        $('#btnKhmer').on('click', function() {
            applyLanguage('kh');
        });

        $('#btnArabic').on('click', function() {
            applyLanguage('ar');
        });


        // =====================
        // SEARCH
        // =====================
        function filterTeachers() {

            const search = $('#searchInput').val().toLowerCase().trim();

            let visibleCount = 0;

            $('#teacherTableBody .teacher-row').each(function() {

                const row = $(this);

                const teacherCode = row.find('td').eq(2)
                    .text().toLowerCase().trim();

                const khmerName = row.find('.khmer-column')
                    .text().toLowerCase().trim();

                const arabicName = row.find('.arabic-column')
                    .text().toLowerCase().trim();

                const matchSearch =
                    search === '' ||
                    teacherCode.includes(search) ||
                    khmerName.includes(search) ||
                    arabicName.includes(search);

                row.toggle(matchSearch);

                if (matchSearch) {
                    visibleCount++;
                }

            });

            const hasFilter = search !== '';

            $('#teacherPagination').toggle(!hasFilter);

            $('#noSearchResult').toggle(
                hasFilter && visibleCount === 0
            );

        }

        $('#searchInput').on('input', filterTeachers);


        // DEFAULT LANGUAGE
        applyLanguage('kh');

    });

</script>

@endpush
