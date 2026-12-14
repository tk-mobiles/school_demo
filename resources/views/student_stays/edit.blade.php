@extends('layouts.app')

@section('title', 'កែប្រែកម្រិតថ្នាក់')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-pencil-square text-warning me-2"></i>
                កែប្រែកម្រិតថ្នាក់
            </h3>
            <p class="text-muted mb-0">កែប្រែព័ត៌មានកម្រិតថ្នាក់</p>
        </div>

        <a href="{{ route('classlevels.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            ត្រឡប់ក្រោយ
        </a>

    </div>


    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">ព័ត៌មានកម្រិតថ្នាក់</h5>
        </div>

        <div class="card-body p-4">

            <div id="classLevelAlert" class="alert d-none"></div>

            <form id="classLevelEditForm">

                @csrf

                <input type="hidden" id="classlevel_id" value="{{ $classLevel->classlevel_id }}">

                <div class="row g-3">

                    {{-- KHMER NAME --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            ឈ្មោះកម្រិតថ្នាក់ (ខ្មែរ)
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="level_name_kh" class="form-control" value="{{ $classLevel->level_name_kh }}" required>

                        <small class="text-danger" data-error="level_name_kh"></small>

                    </div>


                    {{-- ARABIC NAME --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            ឈ្មោះកម្រិតថ្នាក់ (អារ៉ាប់)
                        </label>

                        <input type="text" name="level_name_arab" class="form-control text-end" dir="rtl" value="{{ $classLevel->level_name_arab }}" placeholder="اسم المستوى">

                        <small class="text-danger" data-error="level_name_arab"></small>

                    </div>


                    {{-- GRADE START --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Grade Start
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number" name="grade_start" class="form-control" min="0" max="12" value="{{ $classLevel->grade_start }}" required>

                        <small class="text-danger" data-error="grade_start"></small>

                    </div>


                    {{-- GRADE END --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Grade End
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number" name="grade_end" class="form-control" min="0" max="12" value="{{ $classLevel->grade_end }}" required>

                        <small class="text-danger" data-error="grade_end"></small>

                    </div>


                    {{-- STATUS --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            ស្ថានភាព
                            <span class="text-danger">*</span>
                        </label>

                        <select name="status" class="form-select" required>

                            <option value="1" {{ $classLevel->status ? 'selected' : '' }}>
                                សកម្ម
                            </option>

                            <option value="0" {{ !$classLevel->status ? 'selected' : '' }}>
                                មិនសកម្ម
                            </option>

                        </select>

                        <small class="text-danger" data-error="status"></small>

                    </div>

                </div>


                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('classlevels.index') }}" class="btn btn-light border">
                        បោះបង់
                    </a>

                    <button type="submit" id="btnUpdateClassLevel" class="btn btn-primary">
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
<script src="{{ asset('js/api/classlevel_api.js') }}"></script>
<script src="{{ asset('js/cud/classlevel_cud.js') }}"></script>
@endpush
