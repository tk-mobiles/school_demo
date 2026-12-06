@extends('layouts.app')

@section('title', 'Edit Fee')

@section('content')

<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h4 class="fw-bold mb-1">កែប្រែថ្លៃសិក្សា</h4>
            <small class="text-muted">កែប្រែព័ត៌មានកំណត់ថ្លៃសិក្សា</small>
        </div>

        <a href="{{ route('fees.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            ត្រឡប់
        </a>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-pencil-square text-warning me-2"></i>
                ព័ត៌មានថ្លៃសិក្សា
            </h6>
        </div>

        <div class="card-body p-4">

            <div id="feeAlert" class="alert d-none"></div>

            <form id="feeEditForm">

                <input type="hidden" id="fee_id" value="{{ $fee->fee_id }}">

                <div class="row g-3">

                    {{-- Academic Year --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            ឆ្នាំសិក្សា <span class="text-danger">*</span>
                        </label>

                        <select name="academic_year_id" class="form-select" required>

                            <option value="">-- ជ្រើសរើសឆ្នាំសិក្សា --</option>

                            @foreach($academicYears as $year)
                            <option value="{{ $year->academic_year_id }}" {{ $fee->academic_year_id == $year->academic_year_id ? 'selected' : '' }}>
                                {{ $year->name_kh ?? $year->name ?? $year->academic_year ?? '' }}
                            </option>
                            @endforeach

                        </select>

                        <div class="invalid-feedback" data-error="academic_year_id"></div>

                    </div>

                    {{-- Student Type --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            ប្រភេទសិស្ស <span class="text-danger">*</span>
                        </label>

                        <select name="student_type_id" class="form-select" required>

                            <option value="">-- ជ្រើសរើសប្រភេទសិស្ស --</option>

                            @foreach($studentTypes as $type)
                            <option value="{{ $type->student_type_id }}" {{ $fee->student_type_id == $type->student_type_id ? 'selected' : '' }}>
                                {{ $type->name_kh ?? $type->name ?? '' }}
                            </option>
                            @endforeach

                        </select>

                        <div class="invalid-feedback" data-error="student_type_id"></div>

                    </div>

                    {{-- Student Stay --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            ការស្នាក់នៅ <span class="text-danger">*</span>
                        </label>

                        <select name="student_stay_id" class="form-select" required>

                            <option value="">-- ជ្រើសរើសការស្នាក់នៅ --</option>

                            @foreach($studentStays as $stay)
                            <option value="{{ $stay->student_stay_id }}" {{ $fee->student_stay_id == $stay->student_stay_id ? 'selected' : '' }}>
                                {{ $stay->name_kh ?? $stay->name ?? '' }}
                            </option>
                            @endforeach

                        </select>

                        <div class="invalid-feedback" data-error="student_stay_id"></div>

                    </div>

                    {{-- Class Level --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            កម្រិតថ្នាក់ <span class="text-danger">*</span>
                        </label>

                        <select name="classlevel_id" class="form-select" required>

                            <option value="">-- ជ្រើសរើសកម្រិតថ្នាក់ --</option>

                            @foreach($classLevels as $level)
                            <option value="{{ $level->classlevel_id }}" {{ $fee->classlevel_id == $level->classlevel_id ? 'selected' : '' }}>
                                {{ $level->level_name_kh ?? $level->level_name ?? '' }}
                            </option>
                            @endforeach

                        </select>

                        <div class="invalid-feedback" data-error="classlevel_id"></div>

                    </div>

                    {{-- Amount --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            តម្លៃសិក្សា <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <input type="number" name="amount" class="form-control" min="0" step="0.01" value="{{ $fee->amount }}" required>

                            <span class="input-group-text">៛</span>

                        </div>

                        <div class="invalid-feedback" data-error="amount"></div>

                    </div>

                    {{-- Status --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            ស្ថានភាព <span class="text-danger">*</span>
                        </label>

                        <select name="status" class="form-select" required>

                            <option value="1" {{ $fee->status ? 'selected' : '' }}>
                                សកម្ម
                            </option>

                            <option value="0" {{ !$fee->status ? 'selected' : '' }}>
                                អសកម្ម
                            </option>

                        </select>

                        <div class="invalid-feedback" data-error="status"></div>

                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('fees.index') }}" class="btn btn-light border">
                        បោះបង់
                    </a>

                    <button type="submit" id="btnUpdateFee" class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        កែប្រែ
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/fee_api.js') }}"></script>
<script src="{{ asset('js/cud/fee_cud.js') }}"></script>
@endpush
