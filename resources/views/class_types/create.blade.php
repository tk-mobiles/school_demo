@extends('layouts.app')

@section('title', 'បន្ថែមប្រភេទថ្នាក់')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-plus-circle text-primary me-2"></i>
                បន្ថែមប្រភេទថ្នាក់
            </h3>
            <p class="text-muted mb-0">
                បញ្ចូលព័ត៌មានប្រភេទភាសាសិក្សា
            </p>
        </div>

        <a href="{{ route('classtypes.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            ត្រឡប់ក្រោយ
        </a>
    </div>

    {{-- FORM --}}
    <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        ព័ត៌មានប្រភេទថ្នាក់
                    </h5>
                </div>

                <div class="card-body p-4">

                    <div id="classTypeAlert"></div>

                    <form id="classTypeCreateForm">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                ឈ្មោះប្រភេទថ្នាក់
                                <span class="text-danger">*</span>
                            </label>

                            <select name="name" class="form-select" required>
                                <option value="">-- ជ្រើសរើសប្រភេទថ្នាក់ --</option>
                                <option value="Khmer">Khmer (ភាសាខ្មែរ)</option>
                                <option value="Arabic">Arabic (ភាសាអារ៉ាប់)</option>
                            </select>

                            <small class="text-muted">
                                ជ្រើសរើសភាសាដែលប្រើសម្រាប់ការសិក្សា។
                            </small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                ស្ថានភាព
                                <span class="text-danger">*</span>
                            </label>

                            <select name="status" class="form-select" required>
                                <option value="1" selected>សកម្ម</option>
                                <option value="0">អសកម្ម</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('classtypes.index') }}" class="btn btn-light border">
                                បោះបង់
                            </a>

                            <button type="submit" id="btnSaveClassType" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>
                                រក្សាទុក
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/classtype_api.js') }}"></script>
<script src="{{ asset('js/cud/classtype_cud.js') }}"></script>
@endpush
