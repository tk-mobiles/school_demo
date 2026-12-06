@extends('layouts.app')

@section('title', 'គ្រប់គ្រងថ្នាក់រៀន')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-journal-bookmark-fill text-primary me-2"></i>
                គ្រប់គ្រងថ្នាក់រៀន
            </h3>
            <small class="text-muted">
                បញ្ជីថ្នាក់រៀនទាំងអស់ក្នុងប្រព័ន្ធ
            </small>
        </div>

        <a href="{{ route('schoolclass.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            បន្ថែមថ្នាក់ថ្មី
        </a>
    </div>

    {{-- SEARCH --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form action="{{ route('schoolclass.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-10">
                        <label class="form-label">ស្វែងរកឈ្មោះថ្នាក់</label>
                        <input type="text" name="search" class="form-control" placeholder="បញ្ចូលឈ្មោះថ្នាក់..." value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                            ស្វែងរក
                        </button>

                        <a href="{{ route('schoolclass.index') }}" class="btn btn-outline-secondary" title="សម្អាត">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <strong>បញ្ជីថ្នាក់រៀន</strong>

                <span class="badge bg-primary">
                    សរុប {{ $schoolClasses->total() }} ថ្នាក់
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="65">ល.រ</th>
                            <th>ឈ្មោះថ្នាក់</th>
                            <th>ប្រភេទថ្នាក់</th>
                            <th>កម្រិតថ្នាក់</th>
                            <th class="text-center">ស្ថានភាព</th>
                            <th class="text-center" width="130">សកម្មភាព</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($schoolClasses as $schoolClass)

                        <tr>

                            <td class="text-center">
                                {{ $schoolClasses->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $schoolClass->class_name }}
                            </td>

                            <td>
                                {{ optional($schoolClass->classType)->name ?? '-' }}
                            </td>

                            <td>
                                {{ optional($schoolClass->classLevel)->level_name_kh
                                        ?? optional($schoolClass->classLevel)->level_name
                                        ?? '-' }}
                            </td>

                            <td class="text-center">

                                @if($schoolClass->status)
                                <span class="badge bg-success-subtle text-success">
                                    សកម្ម
                                </span>
                                @else
                                <span class="badge bg-danger-subtle text-danger">
                                    អសកម្ម
                                </span>
                                @endif

                            </td>

                            <td class="text-center">

                                <a href="{{ route('schoolclass.edit', $schoolClass->schoolclass_id) }}" class="btn btn-sm btn-outline-primary" title="កែប្រែ">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeSchoolClass({{ $schoolClass->schoolclass_id }})" title="លុប">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                មិនមានទិន្នន័យថ្នាក់រៀនទេ
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

        {{-- PAGINATION --}}
        @if($schoolClasses->hasPages())
        <div class="card-footer bg-white">
            {{ $schoolClasses->links() }}
        </div>
        @endif

    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/schoolclass_api.js') }}"></script>
<script src="{{ asset('js/cud/schoolclass_cud.js') }}"></script>
@endpush
