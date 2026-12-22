@extends('layouts.app')

@section('title', 'Edit Room')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/room/edit.css') }}">
@endpush

@section('content')
<div class="container-fluid py-4 room-page">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="page-title mb-1">Edit Room</h4>
            <p class="text-muted mb-0">កែប្រែព័ត៌មានបន្ទប់រៀន</p>
        </div>

        <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            ត្រឡប់ក្រោយ
        </a>
    </div>

    {{-- ALERT --}}
    <div id="roomAlert" class="alert d-none" role="alert"></div>

    {{-- EDIT FORM --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-door-open me-2"></i>
                ព័ត៌មានបន្ទប់រៀន
            </h6>
        </div>

        <div class="card-body">

            <form id="roomForm" data-mode="edit" data-room-id="{{ $room->room_id }}" data-schoolclass-id="{{ $room->schoolclass_id }}" data-index-url="{{ route('rooms.index') }}">

                @csrf

                {{-- CLASS INFORMATION --}}
                <div class="row g-3 mb-4">

                    {{-- CLASS TYPE --}}
                    <div class="col-md-4">
                        <label for="class_type_id" class="form-label">
                            ប្រភេទថ្នាក់
                        </label>

                        <select name="class_type_id" id="class_type_id" class="form-select" disabled>
                            @foreach($classTypes as $classType)
                            <option value="{{ $classType->class_type_id }}" @selected( $room->schoolClass->class_type_id == $classType->class_type_id
                                )
                                >
                                {{ $classType->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- CLASS LEVEL --}}
                    <div class="col-md-4">
                        <label for="classlevel_id" class="form-label">
                            កម្រិតថ្នាក់
                        </label>

                        <select name="classlevel_id" id="classlevel_id" class="form-select" disabled>
                            @foreach($classLevels as $classLevel)
                            <option value="{{ $classLevel->classlevel_id }}" @selected( $room->schoolClass->classlevel_id == $classLevel->classlevel_id
                                )
                                >
                                {{ $classLevel->level_name_kh ?: $classLevel->level_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- SCHOOL CLASS --}}
                    <div class="col-md-4">
                        <label class="form-label">
                            School Class
                        </label>

                        <input type="text" class="form-control" value="{{ $room->schoolClass->class_name }}" disabled>
                    </div>

                </div>

                <hr>

                {{-- ROOM NAMES --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-semibold mb-1">ឈ្មោះបន្ទប់</h6>

                        <small class="text-muted">
                            អ្នកអាចបន្ថែម កែឈ្មោះ ឬលុបបន្ទប់ក្នុងថ្នាក់តែមួយ។
                        </small>
                    </div>

                    <button type="button" id="btnAddRoom" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-plus-circle me-1"></i>
                        បន្ថែមបន្ទប់
                    </button>
                </div>

                {{-- ROOM DELETE NOTICE --}}
                <div class="alert alert-warning py-2">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    បន្ទប់ដែលមានសិស្សមិនអាចលុបបានទេ។
                    សូមផ្ទេរសិស្សចេញពីបន្ទប់នោះជាមុនសិន។
                </div>

                {{-- ROOM INPUT LIST --}}
                <div id="roomNameList">

                    @foreach($rooms as $item)

                    <div class="room-input-row d-flex gap-2 mb-2 align-items-center">

                        <input type="hidden" name="room_ids[]" value="{{ $item->room_id }}">

                        <div class="flex-grow-1">
                            <input type="text" name="room_names[]" class="form-control room-name-input" value="{{ $item->room_name }}" placeholder="បញ្ចូលឈ្មោះបន្ទប់" required>

                            @if($item->students_count > 0)
                            <small class="text-danger">
                                <i class="bi bi-lock-fill"></i>
                                មានសិស្ស {{ $item->students_count }} នាក់
                                មិនអាចលុបបាន
                            </small>
                            @endif
                        </div>

                        <button type="button" class="btn btn-danger btn-remove-room" data-has-students="{{ $item->students_count > 0 ? 1 : 0 }}" @disabled($item->students_count > 0 || $rooms->count() <= 1) title="{{ $item->students_count > 0
                                    ? 'បន្ទប់នេះមានសិស្ស មិនអាចលុបបានទេ'
                                    : ($rooms->count() <= 1
                                        ? 'មិនអាចលុបបន្ទប់ចុងក្រោយបានទេ'
                                        : 'លុបបន្ទប់')
                                }}">
                                <i class="bi bi-trash"></i>
                        </button>

                    </div>

                    @endforeach

                </div>

                <div class="text-danger small mt-1" data-error="room_names"></div>

                <hr>

                {{-- STATUS --}}
                <div class="mb-4">
                    <label for="status" class="form-label">
                        ស្ថានភាព
                    </label>

                    <select name="status" id="status" class="form-select">
                        <option value="1" @selected($room->status == 1)>
                            Active
                        </option>

                        <option value="0" @selected($room->status == 0)>
                            Inactive
                        </option>
                    </select>

                    <div class="text-danger small mt-1" data-error="status"></div>
                </div>

                {{-- BUTTONS --}}
                <div class="d-flex justify-content-end gap-2 form-actions">

                    <a href="{{ route('rooms.index') }}" class="btn btn-light border">
                        <i class="bi bi-x-circle me-1"></i>
                        បោះបង់
                    </a>

                    <button type="button" id="btnUpdateRoom" class="btn btn-primary">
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
<script src="{{ asset('js/api/room_api.js') }}"></script>
<script src="{{ asset('js/cud/room_cud.js') }}"></script>
@endpush
