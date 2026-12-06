
@extends('layouts.app')

@section('title', 'គ្រប់គ្រងប្រភេទថ្នាក់')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-translate text-primary me-2"></i>
                គ្រប់គ្រងប្រភេទថ្នាក់
            </h3>
            <p class="text-muted mb-0">
                គ្រប់គ្រងប្រភេទភាសាសិក្សា ខ្មែរ និង អារ៉ាប់
            </p>
        </div>

        <a href="{{ route('classtypes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            បន្ថែមប្រភេទថ្នាក់
        </a>
    </div>

    {{-- SUMMARY --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">ប្រភេទថ្នាក់សរុប</small>
                        <h3 class="fw-bold mb-0">
                            {{ \App\Models\ClassType::count() }}
                        </h3>
                    </div>
                    <i class="bi bi-translate fs-1 text-primary"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">កំពុងដំណើរការ</small>
                        <h3 class="fw-bold text-success mb-0">
                            {{ \App\Models\ClassType::where('status', true)->count() }}
                        </h3>
                    </div>
                    <i class="bi bi-check-circle fs-1 text-success"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">បានបិទ</small>
                        <h3 class="fw-bold text-danger mb-0">
                            {{ \App\Models\ClassType::where('status', false)->count() }}
                        </h3>
                    </div>
                    <i class="bi bi-x-circle fs-1 text-danger"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- TABLE --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-list-ul text-primary me-2"></i>
                បញ្ជីប្រភេទថ្នាក់
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="70">ល.រ</th>
                            <th>ឈ្មោះប្រភេទថ្នាក់</th>
                            <th class="text-center">ស្ថានភាព</th>
                            <th class="text-center" width="120">សកម្មភាព</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($classTypes as $index => $type)
                            <tr>

                                <td class="text-center text-muted">
                                    {{ $classTypes->firstItem() + $index }}
                                </td>

                                <td class="fw-semibold">
                                    <i class="bi bi-translate text-primary me-2"></i>
                                    {{ $type->name }}
                                </td>

                                <td class="text-center">
                                    @if($type->status)
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                            សកម្ម
                                        </span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                                            អសកម្ម
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="{{ route('classtypes.edit', $type->class_type_id) }}"
                                           class="btn btn-sm btn-outline-warning"
                                           title="កែប្រែ">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="removeClassType({{ $type->class_type_id }})"
                                                title="លុប">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    មិនទាន់មានទិន្នន័យប្រភេទថ្នាក់ទេ។
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $classTypes->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>

@endsection

@push('styles')
<style>
    .card {
        border-radius: 12px;
    }

    .table th {
        font-size: 13px;
        white-space: nowrap;
        padding: 14px 12px;
    }

    .table td {
        font-size: 14px;
        padding: 13px 12px;
    }

    .btn {
        border-radius: 7px;
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('js/api/classtype_api.js') }}"></script>
<script src="{{ asset('js/cud/classtype_cud.js') }}"></script>
@endpush
