@extends('layouts.app')

@section('title', 'គ្រប់គ្រងការចាត់ថ្នាក់សិស្ស')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-person-lines-fill text-primary me-2"></i>
                គ្រប់គ្រងការចាត់ថ្នាក់សិស្ស
            </h3>
            <p class="text-muted mb-0">បញ្ជីសិស្សតាមថ្នាក់ និងឆ្នាំសិក្សា</p>
        </div>

        <a href="{{ route('studentclass.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            ចាត់សិស្សចូលថ្នាក់
        </a>
    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('studentclass.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ស្វែងរកសិស្ស</label>
                        <input type="text" name="search" class="form-control" placeholder="លេខកូដ ឬឈ្មោះសិស្ស..." value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">ឆ្នាំសិក្សា</label>
                        <select name="academic_year_id" class="form-select">
                            <option value="">ឆ្នាំសិក្សាទាំងអស់</option>
                            @foreach($academicYears as $year)
                            <option value="{{ $year->academic_year_id }}" {{ request('academic_year_id') == $year->academic_year_id ? 'selected' : '' }}>
                                {{ $year->year_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">ថ្នាក់រៀន</label>
                        <select name="schoolclass_id" class="form-select">
                            <option value="">ថ្នាក់ទាំងអស់</option>
                            @foreach($schoolClasses as $class)
                            <option value="{{ $class->schoolclass_id }}" {{ request('schoolclass_id') == $class->schoolclass_id ? 'selected' : '' }}>
                                {{ $class->class_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i> ស្វែងរក
                        </button>

                        <a href="{{ route('studentclass.index') }}" class="btn btn-outline-secondary" title="សម្អាត">
                            <i class="bi bi-arrow-counterclockwise"></i>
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
                <h5 class="fw-bold mb-0">បញ្ជីការចាត់ថ្នាក់សិស្ស</h5>
                <span class="badge bg-primary">
                    សរុប {{ $studentClasses->total() }} នាក់
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="60">ល.រ</th>
                            <th>លេខកូដសិស្ស</th>
                            <th>ឈ្មោះសិស្ស</th>
                            <th>ថ្នាក់រៀន</th>
                            <th>ប្រភេទថ្នាក់</th>
                            <th>កម្រិតថ្នាក់</th>
                            <th>ឆ្នាំសិក្សា</th>
                            <th class="text-center" width="130">សកម្មភាព</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($studentClasses as $index => $studentClass)
                        <tr>
                            <td class="text-center">
                                {{ $studentClasses->firstItem() + $index }}
                            </td>

                            <td class="fw-semibold text-primary">
                                {{ optional($studentClass->student)->student_code ?? '-' }}
                            </td>

                            <td>
                                {{ optional($studentClass->student)->name_kh ?? '-' }}
                            </td>

                            <td>
                                {{ optional($studentClass->schoolClass)->class_name ?? '-' }}
                            </td>

                            <td>
                                {{ optional(optional($studentClass->schoolClass)->classType)->name ?? '-' }}
                            </td>

                            <td>
                                {{ optional(optional($studentClass->schoolClass)->classLevel)->level_name_kh
                                        ?? optional(optional($studentClass->schoolClass)->classLevel)->level_name
                                        ?? '-' }}
                            </td>

                            <td>
                                {{ optional($studentClass->academicYear)->year_name ?? '-' }}
                            </td>

                            <td class="text-center">
                                <a href="{{ route('studentclass.edit', $studentClass->student_class_id) }}" class="btn btn-sm btn-outline-primary" title="កែប្រែ">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeStudentClass({{ $studentClass->student_class_id }})" title="លុប">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                មិនមានទិន្នន័យទេ
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION --}}
        @if($studentClasses->hasPages())
        <div class="card-footer bg-white">
            <div class="d-flex justify-content-end">
                {{ $studentClasses->links() }}
            </div>
        </div>
        @endif
    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/studentclass_api.js') }}"></script>
<script src="{{ asset('js/cud/studentclass_cud.js') }}"></script>
@endpush
