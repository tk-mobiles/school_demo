@extends('layouts.app')

@section('title', 'គ្រប់គ្រងឆ្នាំសិក្សា')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/academic_year/index.css') }}">
@endpush

@section('content')

<div class="container-fluid academic-year-page py-4">

    {{-- FLASH MESSAGE --}}
    <div id="academicYearFlash" data-success="{{ session('success') }}" data-error="{{ session('error') }}">
    </div>

    {{-- PAGE HEADER --}}
    <div class="academic-header">

        <div class="academic-header-info">

            <div class="academic-title-icon">
                <i class="bi bi-calendar3"></i>
            </div>

            <div>
                <h3 class="academic-title">
                    គ្រប់គ្រងឆ្នាំសិក្សា
                </h3>

                <p class="academic-subtitle">
                    គ្រប់គ្រង និងតាមដានព័ត៌មានឆ្នាំសិក្សារបស់សាលា
                </p>
            </div>

        </div>

        <a href="{{ route('academic-years.create') }}" class="btn-add-academic">
            <i class="bi bi-plus-lg"></i>
            <span>បន្ថែមឆ្នាំសិក្សា</span>
        </a>

    </div>

    {{-- TABLE CARD --}}
    <div class="academic-card">

        <div class="academic-card-header">

            <div class="academic-card-heading">

                <div class="academic-heading-icon">
                    <i class="bi bi-calendar-week"></i>
                </div>

                <div>
                    <h5>បញ្ជីឆ្នាំសិក្សា</h5>
                    <span>ព័ត៌មានឆ្នាំសិក្សាទាំងអស់ក្នុងប្រព័ន្ធ</span>
                </div>

            </div>

            {{-- SEARCH --}}
            <div class="academic-search">
                <i class="bi bi-search"></i>

                <input type="text" id="searchAcademicYear" placeholder="ស្វែងរកឆ្នាំសិក្សា..." autocomplete="off">
            </div>

        </div>

        {{-- TABLE --}}
        <div class="table-responsive academic-table-wrapper">

            <table class="table academic-table align-middle mb-0">

                <thead>
                    <tr>
                        <th class="text-center academic-col-number">
                            ល.រ
                        </th>

                        <th>ឆ្នាំសិក្សា</th>

                        <th>ថ្ងៃចាប់ផ្ដើម</th>

                        <th>ថ្ងៃបញ្ចប់</th>

                        <th class="text-center academic-col-actions">
                            សកម្មភាព
                        </th>
                    </tr>
                </thead>

                <tbody id="academicYearTable">

                    @forelse($academicYears as $index => $year)

                    <tr>

                        <td class="text-center">
                            {{ $index + 1 }}
                        </td>

                        <td>
                            <strong>{{ $year->year_name }}</strong>
                        </td>

                        <td>
                            {{ $year->start_date->format('Y-m-d') }}
                        </td>

                        <td>
                            {{ $year->end_date->format('Y-m-d') }}
                        </td>

                        <td class="text-center">

                            {{-- EDIT --}}
                            <a href="{{ route('academic-years.edit', $year->academic_year_id) }}" class="btn btn-warning" title="កែប្រែ">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            {{-- DELETE --}}
                            @if($year->student_classes_count > 0)

                            <span class="academic-delete-wrapper" title="មាន StudentClass ភ្ជាប់">
                                <button type="button" class="btn btn-danger academic-delete-disabled" disabled>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </span>

                            @else

                            <form action="{{ route('academic-years.destroy', $year->academic_year_id) }}" method="POST" class="d-inline academic-delete-form" data-turbo="false">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger academic-delete-active" title="លុបឆ្នាំសិក្សា">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center py-4">
                            មិនទាន់មានទិន្នន័យឆ្នាំសិក្សាទេ។
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/academic_year_api.js') }}"></script>
<script src="{{ asset('js/cud/academic_year_cud.js') }}"></script>
@endpush
