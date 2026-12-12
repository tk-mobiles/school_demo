@extends('layouts.app')

@section('title', 'កែប្រែបន្ទប់រៀន')

@section('content')

<div class="container-fluid py-4">

    {{-- PAGE HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold">កែប្រែបន្ទប់រៀន</h4>
        <p class="text-muted">Edit Room Information</p>
    </div>

    {{-- ROOM FORM CARD --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <form id="roomForm" data-mode="edit" data-room-id="{{ $room->room_id }}" data-index-url="{{ route('rooms.index') }}" data-class-type-id="{{ $room->schoolClass?->class_type_id }}" data-classlevel-id="{{ $room->schoolClass?->classlevel_id }}" data-schoolclass-id="{{ $room->schoolclass_id }}" data-room-name="{{ $room->room_name }}" data-status="{{ (int) $room->status }}">

                <div class="row g-3">

                    {{-- CLASS TYPE --}}
                    <div class="col-md-6">

                        <label for="class_type_id" class="form-label fw-semibold">
                            ប្រភេទថ្នាក់
                        </label>

                        <select id="class_type_id" class="form-select" required>

                            <option value="">ជ្រើសរើសប្រភេទថ្នាក់</option>

                            @foreach($classTypes as $type)
                            <option value="{{ $type->class_type_id }}">
                                {{ $type->name }}
                            </option>
                            @endforeach

                        </select>

                    </div>

                    {{-- CLASS LEVEL --}}
                    <div class="col-md-6">

                        <label for="classlevel_id" class="form-label fw-semibold">
                            កម្រិតថ្នាក់
                        </label>

                        <select id="classlevel_id" class="form-select" required>

                            <option value="">ជ្រើសរើសកម្រិតថ្នាក់</option>

                            @foreach($classLevels as $level)
                            <option value="{{ $level->classlevel_id }}">
                                {{ $level->level_name_kh ?? $level->level_name }}
                            </option>
                            @endforeach

                        </select>

                    </div>

                    {{-- SCHOOL CLASS --}}
                    <div class="col-md-6">

                        <label for="schoolclass_id" class="form-label fw-semibold">
                            ថ្នាក់
                        </label>

                        <select id="schoolclass_id" class="form-select" required disabled>

                            <option value="">ជ្រើសរើសថ្នាក់</option>

                        </select>

                    </div>

                    {{-- ROOM NAME --}}
                    <div class="col-md-6">

                        <label for="room_name" class="form-label fw-semibold">
                            ឈ្មោះបន្ទប់
                        </label>

                        <input type="text" id="room_name" class="form-control" maxlength="100" placeholder="ឧ. បន្ទប់ ក" required>

                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-6">

                        <label for="status" class="form-label fw-semibold">
                            ស្ថានភាព
                        </label>

                        <select id="status" class="form-select" required>

                            <option value="1">សកម្ម</option>
                            <option value="0">អសកម្ម</option>

                        </select>

                    </div>

                </div>

                <hr class="my-4">

                {{-- ACTION BUTTONS --}}
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('rooms.index') }}" class="btn btn-light border">
                        ត្រឡប់ក្រោយ
                    </a>

                    <button type="submit" id="saveRoomBtn" class="btn btn-primary">

                        <i class="bi bi-save me-1"></i>
                        រក្សាទុកការកែប្រែ

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script src="{{ asset('js/api/room_api.js') }}"></script>
<script src="{{ asset('js/cud/room_cud.js') }}"></script>

<script>
    $(document).ready(function() {

        // Initialize Room Form
        RoomCUD.initForm();

    });

</script>

@endpush
