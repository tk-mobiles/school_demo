@extends('layouts.app')

@section('title', 'បន្ថែមថ្នាក់រៀន')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-journal-plus text-primary me-2"></i>
                បន្ថែមថ្នាក់រៀនថ្មី
            </h3>
            <small class="text-muted">បំពេញព័ត៌មានថ្នាក់រៀន</small>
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
                <i class="bi bi-journal-plus text-primary me-2"></i>
                ព័ត៌មានថ្នាក់រៀន
            </strong>
        </div>

        <div class="card-body p-4">

            {{-- ALERT --}}
            <div id="schoolclassAlert" class="alert alert-danger d-none"></div>

            <form id="schoolclassCreateForm">

                @csrf

                <div class="row g-3">

                    {{-- CLASS NAME --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            ឈ្មោះថ្នាក់ <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="class_name" class="form-control" placeholder="ឧ. ថ្នាក់ទី ១ ក" maxlength="100" required>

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
                            <option value="{{ $type->class_type_id }}">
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
                            <option value="{{ $level->classlevel_id }}">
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
                            <option value="1" selected>សកម្ម</option>
                            <option value="0">អសកម្ម</option>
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

                    <button type="submit" id="btnSaveSchoolClass" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        រក្សាទុក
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
