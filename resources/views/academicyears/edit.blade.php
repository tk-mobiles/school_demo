@extends('layouts.app')

@section('title', 'កែប្រែឆ្នាំសិក្សា')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/academic_year/edit.css') }}">
@endpush

@section('content')

<div class="container-fluid academic-year-page academic-year-edit-page py-4">

    {{-- PAGE HEADER --}}
    <div class="academic-header mb-4">

        <div class="academic-header-info">
            <div class="academic-title-icon">
                <i class="bi bi-calendar-check"></i>
            </div>

            <div>
                <h4 class="academic-title mb-1">កែប្រែឆ្នាំសិក្សា</h4>
                <p class="academic-subtitle mb-0">
                    កែប្រែព័ត៌មានឆ្នាំសិក្សាដែលមានស្រាប់
                </p>
            </div>
        </div>

        <a href="{{ route('academic-years.index') }}" class="btn btn-secondary" data-turbo="false">
            <i class="bi bi-arrow-left"></i>
            ត្រឡប់ក្រោយ
        </a>

    </div>

    {{-- EDIT FORM --}}
    <div class="academic-card">

        <div class="academic-card-header">
            <h5 class="mb-0">
                <i class="bi bi-pencil-square me-2"></i>
                ព័ត៌មានឆ្នាំសិក្សា
            </h5>
        </div>

        <div class="academic-card-body p-4">

            <form action="{{ route('academic-years.update', $academicYear->academic_year_id) }}" method="POST" data-turbo="false">

                @csrf
                @method('PUT')

                {{-- YEAR NAME --}}
                <div class="mb-3">
                    <label for="year_name" class="form-label">
                        ឆ្នាំសិក្សា <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="year_name" id="year_name" class="form-control @error('year_name') is-invalid @enderror" value="{{ old('year_name', $academicYear->year_name) }}" maxlength="20" required>

                    @error('year_name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                {{-- START DATE --}}
                <div class="mb-3">
                    <label for="start_date" class="form-label">
                        ថ្ងៃចាប់ផ្តើម <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="start_date" id="start_date" class="form-control datetimepicker @error('start_date') is-invalid @enderror" value="{{ old('start_date', $academicYear->start_date->format('Y-m-d')) }}" placeholder="ជ្រើសរើសថ្ងៃចាប់ផ្តើម" autocomplete="off" required>

                    @error('start_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                {{-- END DATE --}}
                <div class="mb-4">
                    <label for="end_date" class="form-label">
                        ថ្ងៃបញ្ចប់ <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="end_date" id="end_date" class="form-control datetimepicker @error('end_date') is-invalid @enderror" value="{{ old('end_date', $academicYear->end_date->format('Y-m-d')) }}" placeholder="ជ្រើសរើសថ្ងៃបញ្ចប់" autocomplete="off" required>

                    @error('end_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                {{-- BUTTONS --}}
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('academic-years.index') }}" class="btn btn-secondary" data-turbo="false">
                        <i class="bi bi-x-circle me-1"></i>
                        បោះបង់
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        កែប្រែ
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/academic_year_api.js') }}"></script>
<script src="{{ asset('js/cud/academic_year_cud.js') }}"></script>
@endpush
