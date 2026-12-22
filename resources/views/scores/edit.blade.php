@extends('layouts.app')

@section('title', 'Edit Score')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold" style="color:#07518b;">កែប្រែពិន្ទុសិស្ស</h3>
    </div>

    <div id="scoreEditAlert"></div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form id="scoreEditForm">
                <input type="hidden" id="scoreEditId" value="{{ $score->score_id }}">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">លេខកូដសិស្ស</label>
                        <input type="text" class="form-control" value="{{ $score->student_code }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">ឈ្មោះសិស្ស</label>
                        <input type="text" class="form-control" value="{{ $score->name_kh }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">មុខវិជ្ជា</label>
                        <input type="text" class="form-control" value="{{ $score->subject_name }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">មុខវិជ្ជារង</label>
                        <input type="text" class="form-control" value="{{ $score->sub_subject_name }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">ខែ</label>
                        <input type="text" class="form-control" value="ខែ {{ $score->score_month }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">ពិន្ទុ (0–100)</label>
                        <input type="number" class="form-control" id="scoreEditValue" min="0" max="100" step="0.01" value="{{ $score->score }}" required>
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('scores.index') }}" class="btn btn-outline-secondary">
                        ត្រឡប់ក្រោយ
                    </a>

                    <button type="submit" class="btn btn-primary" id="btnUpdateScore">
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
<script src="{{ asset('js/api/score_api.js') }}"></script>
<script src="{{ asset('js/cud/score_cud.js') }}"></script>
@endpush
