@extends('layouts.app')

@section('title', 'Room Management')

@push('styles')


<link rel="stylesheet" href="{{ asset('css/room/index.css') }}">
@endpush

@section('content')

<div class="container-fluid py-4 room-page">


    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="page-title mb-1">Room Management</h4>
            <p class="text-muted mb-0">គ្រប់គ្រងបន្ទប់រៀន</p>
        </div>

        <a href="{{ route('rooms.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            បង្កើតបន្ទប់
        </a>
    </div>

    {{-- ALERT --}}
    <div id="roomAlert" class="alert d-none" role="alert"></div>

    {{-- FILTER CARD --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">

                {{-- CLASS TYPE --}}
                <div class="col-md-6">
                    <label for="classTypeFilter" class="form-label">
                        ប្រភេទថ្នាក់
                    </label>

                    <select id="classTypeFilter" class="form-select" data-default="{{ $selectedClassTypeId }}">
                        @foreach($classTypes as $classType)
                        <option value="{{ $classType->class_type_id }}" @selected($classType->class_type_id == $selectedClassTypeId)
                            >
                            {{ $classType->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- CLASS LEVEL --}}
                <div class="col-md-6">
                    <label for="classLevelFilter" class="form-label">
                        កម្រិតថ្នាក់
                    </label>

                    <select id="classLevelFilter" class="form-select" data-default="{{ $selectedClassLevelId }}">
                        @foreach($classLevels as $classLevel)
                        <option value="{{ $classLevel->classlevel_id }}" @selected($classLevel->classlevel_id == $selectedClassLevelId)
                            >
                            {{ $classLevel->level_name_kh ?: $classLevel->level_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>
    </div>

    {{-- ROOM TABLE --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-door-open me-2"></i>
                បញ្ជីបន្ទប់រៀន
            </h6>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="80" class="text-center">ល.រ</th>
                            <th width="250">ថ្នាក់ទី</th>
                            <th>បន្ទប់</th>
                            <th width="120" class="text-center">សកម្មភាព</th>
                        </tr>
                    </thead>

                    <tbody id="roomTableBody">
                        <tr>
                            <td colspan="4" class="text-center py-4">
                                <div class="spinner-border text-primary"></div>
                                <div class="mt-2">
                                    កំពុងផ្ទុកទិន្នន័យ...
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


</div> @endsection

@push('scripts')

<script src="{{ asset('js/api/room_api.js') }}">


</script>

<script src="{{ asset('js/cud/room_cud.js') }}">


</script>

@endpush
