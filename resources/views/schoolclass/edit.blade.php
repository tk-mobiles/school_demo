@extends('layouts.app')

@section('title', 'កែប្រែថ្នាក់រៀន')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-pencil-square text-primary me-2"></i>
                កែប្រែព័ត៌មានថ្នាក់រៀន
            </h3>

            <small class="text-muted">
                កែប្រែព័ត៌មានថ្នាក់រៀនដែលមានស្រាប់
            </small>
        </div>

        <a href="{{ route('schoolclass.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            ត្រឡប់
        </a>
    </div>

    {{-- FORM CARD --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <strong>
                <i class="bi bi-pencil-square text-primary me-2"></i>
                ព័ត៌មានថ្នាក់រៀន
            </strong>
        </div>

        <div class="card-body p-4">

            {{-- ALERT --}}
            <div id="schoolclassAlert" class="alert alert-danger d-none"></div>

            <form id="schoolclassEditForm">

                @csrf

                {{-- SCHOOLCLASS ID --}}
                <input type="hidden" id="schoolclass_id" name="schoolclass_id" value="{{ $schoolClass->schoolclass_id }}">

                <div class="row g-3">

                    {{-- CLASS NAME --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            ឈ្មោះថ្នាក់ <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="class_name" class="form-control" value="{{ $schoolClass->class_name }}" maxlength="100" required>

                        <div class="invalid-feedback"></div>
                    </div>

                    {{-- CLASS TYPE --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            ប្រភេទថ្នាក់ <span class="text-danger">*</span>
                        </label>

                        <select name="class_type_id" class="form-select" required>
                            <option value="">-- ជ្រើសរើសប្រភេទថ្នាក់ --</option>

                            @foreach($classTypes as $type)
                            <option value="{{ $type->class_type_id }}" {{ $schoolClass->class_type_id == $type->class_type_id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                            @endforeach
                        </select>

                        <div class="invalid-feedback"></div>
                    </div>

                    {{-- CLASS LEVEL --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            កម្រិតថ្នាក់ <span class="text-danger">*</span>
                        </label>

                        <select name="classlevel_id" class="form-select" required>
                            <option value="">-- ជ្រើសរើសកម្រិតថ្នាក់ --</option>

                            @foreach($classLevels as $level)
                            <option value="{{ $level->classlevel_id }}" {{ $schoolClass->classlevel_id == $level->classlevel_id ? 'selected' : '' }}>
                                {{ $level->level_name_kh ?? $level->level_name }}
                            </option>
                            @endforeach
                        </select>

                        <div class="invalid-feedback"></div>
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            ស្ថានភាព <span class="text-danger">*</span>
                        </label>

                        <select name="status" class="form-select" required>
                            <option value="1" {{ $schoolClass->status ? 'selected' : '' }}>
                                សកម្ម
                            </option>

                            <option value="0" {{ !$schoolClass->status ? 'selected' : '' }}>
                                អសកម្ម
                            </option>
                        </select>

                        <div class="invalid-feedback"></div>
                    </div>

                </div>

                <hr class="my-4">

                {{-- BUTTONS --}}
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('schoolclass.index') }}" class="btn btn-light border">
                        បោះបង់
                    </a>

                    <button type="submit" id="btnUpdateSchoolClass" class="btn btn-primary">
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
<script src="{{ asset('js/api/schoolclass_api.js') }}"></script>
<script src="{{ asset('js/cud/schoolclass_cud.js') }}"></script>
@endpush
