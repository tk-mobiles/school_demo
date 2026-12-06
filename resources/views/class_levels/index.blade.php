
@extends('layouts.app')

@section('title', 'គ្រប់គ្រងកម្រិតថ្នាក់')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-layers-fill text-primary me-2"></i>
                គ្រប់គ្រងកម្រិតថ្នាក់
            </h3>
            <p class="text-muted mb-0">
                បញ្ជីកម្រិតថ្នាក់ និងលេខថ្នាក់
            </p>
        </div>

        <a href="{{ route('classlevels.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            បន្ថែមកម្រិតថ្នាក់
        </a>

    </div>


    {{-- SUMMARY --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">កម្រិតថ្នាក់សរុប</div>
                        <h3 class="fw-bold mb-0">{{ $classLevels->total() }}</h3>
                    </div>
                    <i class="bi bi-layers fs-1 text-primary"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">កំពុងដំណើរការ</div>
                        <h3 class="fw-bold text-success mb-0">
                            {{ $classLevels->where('status', true)->count() }}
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
                        <div class="text-muted small">បានបិទ</div>
                        <h3 class="fw-bold text-danger mb-0">
                            {{ $classLevels->where('status', false)->count() }}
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
            <h5 class="fw-bold mb-0">បញ្ជីកម្រិតថ្នាក់</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="60">ល.រ</th>
                            <th>ឈ្មោះកម្រិតថ្នាក់ (ខ្មែរ)</th>
                            <th>ឈ្មោះកម្រិតថ្នាក់ (អារ៉ាប់)</th>
                            <th class="text-center">Grade Start</th>
                            <th class="text-center">Grade End</th>
                            <th class="text-center">ចំនួនថ្នាក់</th>
                            <th class="text-center">ស្ថានភាព</th>
                            <th class="text-center" width="130">សកម្មភាព</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($classLevels as $index => $level)

                        <tr>

                            <td class="text-center">
                                {{ $classLevels->firstItem() + $index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $level->level_name_kh }}
                            </td>

                            <td dir="rtl">
                                {{ $level->level_name_arab ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $level->grade_start }}
                            </td>

                            <td class="text-center">
                                {{ $level->grade_end }}
                            </td>

                            <td class="text-center">
                                {{ $level->grade_end - $level->grade_start + 1 }}
                            </td>

                            <td class="text-center">
                                @if($level->status)
                                    <span class="badge bg-success">សកម្ម</span>
                                @else
                                    <span class="badge bg-danger">មិនសកម្ម</span>
                                @endif
                            </td>

                            <td class="text-center">

                                <a href="{{ route('classlevels.edit', $level->classlevel_id) }}"
                                   class="btn btn-sm btn-warning"
                                   title="កែប្រែ">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button type="button"
                                        class="btn btn-sm btn-danger"
                                        onclick="removeClassLevel({{ $level->classlevel_id }})"
                                        title="លុប">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                មិនទាន់មានទិន្នន័យកម្រិតថ្នាក់ទេ។
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $classLevels->links() }}
            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/classlevel_api.js') }}"></script>
<script src="{{ asset('js/cud/classlevel_cud.js') }}"></script>
@endpush
