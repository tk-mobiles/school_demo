@extends('layouts.app')

@section('title', 'គ្រប់គ្រងបន្ទប់រៀន')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">គ្រប់គ្រងបន្ទប់រៀន</h4>
            <p class="text-muted mb-0">Room Management</p>
        </div>

        <a href="{{ route('rooms.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            បន្ថែមបន្ទប់
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="row g-3 mb-3">

                <div class="col-md-4">
                    <input type="text" id="roomSearch" class="form-control" placeholder="ស្វែងរកឈ្មោះបន្ទប់...">
                </div>

                <div class="col-md-4">
                    <select id="filterClassType" class="form-select">
                        <option value="">ប្រភេទថ្នាក់ទាំងអស់</option>

                        @foreach($classTypes as $type)
                        <option value="{{ $type->class_type_id }}">
                            {{ $type->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <select id="filterClassLevel" class="form-select">
                        <option value="">កម្រិតថ្នាក់ទាំងអស់</option>

                        @foreach($classLevels as $level)
                        <option value="{{ $level->classlevel_id }}">
                            {{ $level->level_name_kh ?? $level->level_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">ល.រ</th>
                            <th>ឈ្មោះបន្ទប់</th>
                            <th>ប្រភេទថ្នាក់</th>
                            <th>កម្រិតថ្នាក់</th>
                            <th>ថ្នាក់</th>
                            <th>ស្ថានភាព</th>
                            <th width="130">សកម្មភាព</th>
                        </tr>
                    </thead>

                    <tbody id="roomTableBody">
                        <tr>
                            <td colspan="7" class="text-center text-muted">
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
    document.addEventListener('DOMContentLoaded', function() {
        RoomCUD.initIndex();
    });

</script>
@endpush
