@extends('layouts.app')

@section('title', 'Student List')

@section('content')

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0" id="pageTitle">បញ្ជីសិស្ស</h3>

        <a href="{{ route('students.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>
            <span id="addStudentText">បន្ថែមសិស្ស</span>
        </a>
    </div>

    {{-- Search and Filters --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            {{-- Language Buttons --}}
            <div class="d-flex justify-content-end gap-2 mb-3">

                <button type="button" id="btnKhmer" class="btn btn-primary">
                    <i class="bi bi-translate"></i> ភាសាខ្មែរ
                </button>

                <button type="button" id="btnArabic" class="btn btn-outline-primary">
                    <i class="bi bi-translate"></i> ភាសាអារ៉ាប់
                </button>

            </div>

            <div class="row g-3">

                {{-- Search --}}
                <div class="col-md-4">
                    <label class="form-label" id="searchLabel">ស្វែងរកសិស្ស</label>

                    <input type="text" id="searchInput" class="form-control" placeholder="ស្វែងរកតាមលេខកូដ ឬឈ្មោះ..." autocomplete="off">
                </div>

                {{-- Student Type --}}
                <div class="col-md-4">
                    <label class="form-label" id="studentTypeLabel">ប្រភេទសិស្ស</label>

                    <select id="studentTypeFilter" class="form-select">
                        <option value="">ប្រភេទសិស្សទាំងអស់</option>

                        @foreach($students->getCollection()->pluck('studentType')->filter()->unique('student_type_id') as $type)
                        <option value="{{ $type->student_type_id }}">
                            {{ $type->name }}
                        </option>
                        @endforeach

                    </select>
                </div>

                {{-- Student Stay --}}
                <div class="col-md-4">
                    <label class="form-label" id="studentStayLabel">ការស្នាក់នៅ</label>

                    <select id="studentStayFilter" class="form-select">
                        <option value="">ការស្នាក់នៅទាំងអស់</option>

                        @foreach($students->getCollection()->pluck('studentStay')->filter()->unique('student_stay_id') as $stay)
                        <option value="{{ $stay->student_stay_id }}">
                            {{ $stay->name }}
                        </option>
                        @endforeach

                    </select>
                </div>

            </div>

        </div>
    </div>

    {{-- Student Table --}}
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle text-nowrap" id="studentTable" style="width: max-content; min-width: 100%;">

                    <thead class="table-primary">
                        <tr>

                            <th data-kh="ល.រ" data-ar="الرقم">ល.រ</th>

                            <th data-kh="រូបភាព" data-ar="الصورة">រូបភាព</th>

                            <th data-kh="លេខកូដសិស្ស" data-ar="رمز الطالب">
                                លេខកូដសិស្ស
                            </th>

                            {{-- Khmer Name --}}
                            <th class="khmer-column" data-kh="ឈ្មោះខ្មែរ" data-ar="الاسم الخميري">
                                ឈ្មោះខ្មែរ
                            </th>

                            {{-- Arabic Name --}}
                            <th class="arabic-column d-none text-end" dir="rtl" data-kh="ឈ្មោះអារ៉ាប់" data-ar="الاسم العربي">
                                الاسم العربي
                            </th>

                            <th data-kh="ថ្ងៃខែឆ្នាំកំណើត" data-ar="تاريخ الميلاد">
                                ថ្ងៃខែឆ្នាំកំណើត
                            </th>

                            <th data-kh="ទីកន្លែងកំណើត" data-ar="مكان الميلاد">
                                ទីកន្លែងកំណើត
                            </th>

                            <th data-kh="លេខទូរស័ព្ទ" data-ar="رقم الهاتف">
                                លេខទូរស័ព្ទ
                            </th>

                            <th data-kh="ប្រភេទសិស្ស" data-ar="نوع الطالب">
                                ប្រភេទសិស្ស
                            </th>

                            <th data-kh="ការស្នាក់នៅ" data-ar="الإقامة">
                                ការស្នាក់នៅ
                            </th>

                            {{-- Father Khmer --}}
                            <th class="father-kh-column" data-kh="ឈ្មោះឪពុក" data-ar="اسم الأب">
                                ឈ្មោះឪពុក
                            </th>

                            {{-- Father Arabic --}}
                            <th class="father-ar-column d-none text-end" dir="rtl" data-kh="ឈ្មោះឪពុក" data-ar="اسم الأب">
                                اسم الأب
                            </th>

                            {{-- Mother Khmer --}}
                            <th class="mother-kh-column" data-kh="ឈ្មោះម្ដាយ" data-ar="اسم الأم">
                                ឈ្មោះម្ដាយ
                            </th>

                            {{-- Mother Arabic --}}
                            <th class="mother-ar-column d-none text-end" dir="rtl" data-kh="ឈ្មោះម្ដាយ" data-ar="اسم الأم">
                                اسم الأم
                            </th>

                            <th data-kh="ថ្ងៃចុះឈ្មោះ" data-ar="تاريخ التسجيل">
                                ថ្ងៃចុះឈ្មោះ
                            </th>

                            <th data-kh="ស្ថានភាព" data-ar="الحالة">
                                ស្ថានភាព
                            </th>

                            <th data-kh="សកម្មភាព" data-ar="الإجراءات">
                                សកម្មភាព
                            </th>

                        </tr>
                    </thead>

                    <tbody id="studentTableBody">

                        @forelse($students as $student)

                        <tr class="student-row" data-student-type="{{ $student->student_type_id }}" data-student-stay="{{ $student->student_stay_id }}">

                            {{-- No --}}
                            <td>
                                {{ $students->firstItem() + $loop->index }}
                            </td>

                            {{-- Photo --}}
                            <td class="text-center">
                                <div class="student-image-box">
                                    <img src="{{ $student->image
                                            ? asset('storage/' . $student->image)
                                            : asset('images/student_default.png') }}" alt="Student Photo" onerror="this.onerror=null; this.src='{{ asset('images/student_default.png') }}';">
                                </div>
                                
                            </td>

                            {{-- Student Code --}}
                            <td>
                                {{ $student->student_code }}
                            </td>

                            {{-- Khmer Name --}}
                            <td class="khmer-column">
                                {{ $student->name_kh }}
                            </td>

                            {{-- Arabic Name --}}
                            <td class="arabic-column d-none text-end" dir="rtl" style="font-family: Arial, sans-serif;">
                                {{ $student->name_arab ?? '-' }}
                            </td>

                            {{-- DOB --}}
                            <td>
                                {{ $student->dob?->format('d-m-Y') ?? '-' }}
                            </td>

                            {{-- POB --}}
                            <td class="record-text" data-kh="{{ $student->pob_kh ?? '-' }}" data-ar="{{ $student->pob_arab ?? '-' }}">
                                {{ $student->pob_kh ?? '-' }}
                            </td>

                            {{-- Phone --}}
                            <td>
                                {{ $student->phone ?? '-' }}
                            </td>

                            {{-- Student Type --}}
                            <td class="record-text" data-kh="{{ $student->studentType->name ?? '-' }}" data-ar="{{ $student->studentType->name_ar ?? $student->studentType->name ?? '-' }}">
                                {{ $student->studentType->name ?? '-' }}
                            </td>

                            {{-- Student Stay --}}
                            <td class="record-text" data-kh="{{ $student->studentStay->name ?? '-' }}" data-ar="{{ $student->studentStay->name_ar ?? $student->studentStay->name ?? '-' }}">
                                {{ $student->studentStay->name ?? '-' }}
                            </td>

                            {{-- Father Khmer --}}
                            <td class="father-kh-column record-text" data-kh="{{ $student->father_name_kh ?? '-' }}" data-ar="{{ $student->father_name_arab ?? '-' }}">
                                {{ $student->father_name_kh ?? '-' }}
                            </td>

                            {{-- Father Arabic --}}
                            <td class="father-ar-column record-text d-none text-end" dir="rtl" data-kh="{{ $student->father_name_kh ?? '-' }}" data-ar="{{ $student->father_name_arab ?? '-' }}">
                                {{ $student->father_name_arab ?? '-' }}
                            </td>

                            {{-- Mother Khmer --}}
                            <td class="mother-kh-column record-text" data-kh="{{ $student->mother_name_kh ?? '-' }}" data-ar="{{ $student->mother_name_arab ?? '-' }}">
                                {{ $student->mother_name_kh ?? '-' }}
                            </td>

                            {{-- Mother Arabic --}}
                            <td class="mother-ar-column record-text d-none text-end" dir="rtl" data-kh="{{ $student->mother_name_kh ?? '-' }}" data-ar="{{ $student->mother_name_arab ?? '-' }}">
                                {{ $student->mother_name_arab ?? '-' }}
                            </td>

                            {{-- Enrollment Date --}}
                            <td>
                                {{ $student->enrollment_date?->format('d-m-Y') ?? '-' }}
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($student->status)
                                <span class="badge bg-success status-text" data-kh="សកម្ម" data-ar="نشط">
                                    សកម្ម
                                </span>
                                @else
                                <span class="badge bg-danger status-text" data-kh="អសកម្ម" data-ar="غير نشط">
                                    អសកម្ម
                                </span>
                                @endif
                            </td>

                            {{-- Action --}}
                            <td>
                                <div class="d-flex gap-1">

                                    <a href="{{ route('students.show', $student->id) }}" class="btn btn-info btn-sm" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeStudent({{ $student->id }}, @js($student->name_kh))" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </div>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="17" class="text-center text-muted py-3">
                                មិនមានទិន្នន័យសិស្សទេ។
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- No Search Result --}}
            <div id="noSearchResult" class="text-center text-muted py-3" style="display: none;">
                រកមិនឃើញទិន្នន័យសិស្សទេ។
            </div>

            {{-- Pagination --}}
            <div id="studentPagination" class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-3">

                <div class="text-muted" id="paginationText">
                    Showing {{ $students->firstItem() ?? 0 }}
                    to {{ $students->lastItem() ?? 0 }}
                    of {{ $students->total() }} students
                </div>

                <div>
                    {{ $students->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </div>
    </div>

</div>

@endsection

{{-- =========================
    IMAGE CSS
========================= --}}
@push('styles')
<style>
    .student-image-box {
        width: 45px;
        height: 67.5px;
        overflow: hidden;
        margin: auto;
        border: 1px solid #dee2e6;
        border-radius: 4px;
    }

    .student-image-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

</style>
@endpush

{{-- =========================
    JAVASCRIPT
========================= --}}
@push('scripts')

<script src="{{ asset('js/api/student_api.js') }}"></script>
<script src="{{ asset('js/cud/student_cud.js') }}"></script>

<script>
    $(document).ready(function() {

        // =========================
        // LANGUAGE: KHMER
        // =========================
        function showKhmer() {

            // Show Khmer columns
            $('.khmer-column').removeClass('d-none');
            $('.father-kh-column').removeClass('d-none');
            $('.mother-kh-column').removeClass('d-none');

            // Hide Arabic columns
            $('.arabic-column').addClass('d-none');
            $('.father-ar-column').addClass('d-none');
            $('.mother-ar-column').addClass('d-none');

            // Change column headers
            $('#studentTable thead th').each(function() {

                let text = $(this).attr('data-kh');

                if (text !== undefined) {
                    $(this).text(text);
                }

            });

            // Change record text
            $('.record-text, .status-text').each(function() {

                let text = $(this).attr('data-kh');

                if (text !== undefined) {
                    $(this).text(text);
                }

            });

            // Direction
            $('#studentTable').attr('dir', 'ltr');

            // Buttons
            $('#btnKhmer')
                .removeClass('btn-outline-primary')
                .addClass('btn-primary');

            $('#btnArabic')
                .removeClass('btn-primary')
                .addClass('btn-outline-primary');
        }


        // =========================
        // LANGUAGE: ARABIC
        // =========================
        function showArabic() {

            // Hide Khmer columns
            $('.khmer-column').addClass('d-none');
            $('.father-kh-column').addClass('d-none');
            $('.mother-kh-column').addClass('d-none');

            // Show Arabic columns
            $('.arabic-column').removeClass('d-none');
            $('.father-ar-column').removeClass('d-none');
            $('.mother-ar-column').removeClass('d-none');

            // Change column headers
            $('#studentTable thead th').each(function() {

                let text = $(this).attr('data-ar');

                if (text !== undefined) {
                    $(this).text(text);
                }

            });

            // Change record text
            $('.record-text, .status-text').each(function() {

                let text = $(this).attr('data-ar');

                if (text !== undefined) {
                    $(this).text(text);
                }

            });

            // Direction
            $('#studentTable').attr('dir', 'rtl');

            // Buttons
            $('#btnArabic')
                .removeClass('btn-outline-primary')
                .addClass('btn-primary');

            $('#btnKhmer')
                .removeClass('btn-primary')
                .addClass('btn-outline-primary');
        }


        // Language Buttons
        $('#btnKhmer').on('click', showKhmer);
        $('#btnArabic').on('click', showArabic);


        // =========================
        // SEARCH AND FILTER
        // =========================
        function filterStudents() {

            let search = $('#searchInput').val().toLowerCase().trim();

            let studentType = $('#studentTypeFilter').val();
            let studentStay = $('#studentStayFilter').val();

            let visibleCount = 0;

            $('#studentTableBody .student-row').each(function() {

                let row = $(this);

                let studentCode = row.find('td').eq(2)
                    .text().toLowerCase().trim();

                let khmerName = row.find('.khmer-column')
                    .text().toLowerCase().trim();

                let arabicName = row.find('.arabic-column')
                    .text().toLowerCase().trim();

                let rowType = String(row.data('student-type'));
                let rowStay = String(row.data('student-stay'));

                let matchSearch =
                    studentCode.includes(search) ||
                    khmerName.includes(search) ||
                    arabicName.includes(search);

                let matchType =
                    studentType === '' || rowType === studentType;

                let matchStay =
                    studentStay === '' || rowStay === studentStay;

                let show = matchSearch && matchType && matchStay;

                row.toggle(show);

                if (show) {
                    visibleCount++;
                }

            });

            let hasFilter =
                search !== '' ||
                studentType !== '' ||
                studentStay !== '';

            $('#studentPagination').toggle(!hasFilter);

            $('#noSearchResult').toggle(
                hasFilter && visibleCount === 0
            );
        }


        // Search and Filter Events
        $('#searchInput').on('input', filterStudents);
        $('#studentTypeFilter').on('change', filterStudents);
        $('#studentStayFilter').on('change', filterStudents);


        // Default Language: Khmer
        showKhmer();

    });

</script>

@endpush
