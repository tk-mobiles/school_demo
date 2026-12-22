@extends('layouts.app')

@section('title', 'Score List')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color:#07518b;">បញ្ជីពិន្ទុសិស្ស</h3>
            <p class="text-muted mb-0">ប្រវត្តិពិន្ទុសិស្ស</p>
        </div>

        <a href="{{ route('scores.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            បញ្ចូលពិន្ទុ
        </a>
    </div>

    <div id="scoreListAlert"></div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">ខែ</label>
                    <select id="scoreListMonth" class="form-select">
                        <option value="">គ្រប់ខែ</option>
                        @foreach(range(1, 12) as $month)
                        <option value="{{ $month }}">
                            ខែ {{ $month }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">ឆ្នាំសិក្សា</label>
                    <select id="scoreListYear" class="form-select">
                        <option value="">គ្រប់ឆ្នាំសិក្សា</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="55">ល.រ</th>
                            <th>លេខកូដសិស្ស</th>
                            <th>ឈ្មោះសិស្ស</th>
                            <th>ថ្នាក់</th>
                            <th>មុខវិជ្ជា</th>
                            <th>មុខវិជ្ជារង</th>
                            <th>ខែ</th>
                            <th>ពិន្ទុ</th>
                            <th width="100">សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody id="scoreListBody">
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                កំពុងទាញយកទិន្នន័យ...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/api/score_api.js') }}"></script>
<script src="{{ asset('js/cud/score_cud.js') }}"></script>
@endpush
