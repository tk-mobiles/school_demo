@extends('layouts.app')

@section('title', 'Room Management')

@section('content')

<div class="container-fluid py-4">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-door-open-fill text-primary me-2"></i>
                Room Management
            </h3>
            <p class="text-muted mb-0">
                គ្រប់គ្រងបន្ទប់តាមប្រភេទថ្នាក់ កម្រិតថ្នាក់ និងថ្នាក់ទី
            </p>
        </div>

        <a href="{{ route('rooms.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            បង្កើតបន្ទប់ថ្មី
        </a>
    </div>

    {{-- FILTER CARD --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">

                {{-- CLASS TYPE --}}
                <div class="col-md-3">
                    <label for="filterClassType" class="form-label fw-semibold">
                        ប្រភេទថ្នាក់
                    </label>

                    <select id="filterClassType" class="form-select">
                        @foreach ($classTypes as $type)
                        <option value="{{ $type->class_type_id }}" {{ $selectedClassTypeId == $type->class_type_id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- CLASS LEVEL --}}
                <div class="col-md-3">
                    <label for="filterClassLevel" class="form-label fw-semibold">
                        កម្រិតថ្នាក់
                    </label>

                    <select id="filterClassLevel" class="form-select">
                        @foreach ($classLevels as $level)
                        <option value="{{ $level->classlevel_id }}" {{ $selectedClassLevelId == $level->classlevel_id ? 'selected' : '' }}>
                            {{ $level->level_name_kh ?? $level->level_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- SCHOOL CLASS --}}
                <div class="col-md-3">
                    <label for="filterSchoolClass" class="form-label fw-semibold">
                        ថ្នាក់ទី
                    </label>

                    <select id="filterSchoolClass" class="form-select" data-selected="{{ $selectedSchoolClassId }}">
                        @foreach ($schoolClasses as $schoolClass)
                        <option value="{{ $schoolClass->schoolclass_id }}" {{ $selectedSchoolClassId == $schoolClass->schoolclass_id ? 'selected' : '' }}>
                            {{ $schoolClass->class_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- SEARCH --}}
                <div class="col-md-3">
                    <label for="roomSearch" class="form-label fw-semibold">
                        ស្វែងរក
                    </label>

                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text" id="roomSearch" class="form-control" placeholder="ស្វែងរកឈ្មោះបន្ទប់...">
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ROOM TABLE --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-list-ul text-primary me-2"></i>
                បញ្ជីបន្ទប់
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="70">ល.រ</th>
                            <th>ឈ្មោះបន្ទប់</th>
                            <th>ប្រភេទថ្នាក់</th>
                            <th>កម្រិតថ្នាក់</th>
                            <th>ថ្នាក់ទី</th>
                            <th>ស្ថានភាព</th>
                            <th width="130" class="text-center">សកម្មភាព</th>
                        </tr>
                    </thead>

                    <tbody id="roomTableBody">
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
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
<script src="{{ asset('js/api/room_api.js') }}"></script>
<script src="{{ asset('js/cud/room_cud.js') }}"></script>

<script>
    $(document).ready(function() {
        RoomCUD.initIndex();
    });

</script>
@endpush
