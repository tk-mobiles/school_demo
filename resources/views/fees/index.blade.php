@extends('layouts.app')

@section('title', 'Fee List')

@section('content')

<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">គ្រប់គ្រងថ្លៃសិក្សា</h4>
            <small class="text-muted">បញ្ជីកំណត់ថ្លៃសិក្សាតាមឆ្នាំសិក្សា</small>
        </div>

        <a href="{{ route('fees.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            បន្ថែមថ្លៃសិក្សា
        </a>
    </div>

    {{-- Fee Summary --}}
    <div class="row g-3 mb-3">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 bg-primary bg-opacity-10 p-3 me-3">
                        <i class="bi bi-cash-stack fs-4 text-primary"></i>
                    </div>
                    <div>
                        <small class="text-muted">ចំនួនកំណត់ថ្លៃសិក្សា</small>
                        <h5 class="fw-bold mb-0">
                            {{ $fees->total() }}
                        </h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 bg-success bg-opacity-10 p-3 me-3">
                        <i class="bi bi-check-circle fs-4 text-success"></i>
                    </div>
                    <div>
                        <small class="text-muted">កំណត់ថ្លៃសកម្ម</small>
                        <h5 class="fw-bold mb-0">
                            {{ $fees->getCollection()->where('status', true)->count() }}
                        </h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 bg-secondary bg-opacity-10 p-3 me-3">
                        <i class="bi bi-pause-circle fs-4 text-secondary"></i>
                    </div>
                    <div>
                        <small class="text-muted">កំណត់ថ្លៃអសកម្ម</small>
                        <h5 class="fw-bold mb-0">
                            {{ $fees->getCollection()->where('status', false)->count() }}
                        </h5>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Fee Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-table me-2 text-primary"></i>
                បញ្ជីថ្លៃសិក្សា
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="60">ល.រ</th>
                            <th>ឆ្នាំសិក្សា</th>
                            <th>ប្រភេទសិស្ស</th>
                            <th>ការស្នាក់នៅ</th>
                            <th>កម្រិតថ្នាក់</th>
                            <th class="text-end">តម្លៃសិក្សា</th>
                            <th class="text-center">ស្ថានភាព</th>
                            <th class="text-center" width="110">សកម្មភាព</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($fees as $fee)

                        <tr>

                            <td class="text-center">
                                {{ $fees->firstItem() + $loop->index }}
                            </td>

                            {{-- FIXED: Academic Year --}}
                            <td>
                                {{ optional($fee->academicYear)->year_name ?? '-' }}
                            </td>

                            <td>
                                {{ $fee->studentType->name_kh ?? $fee->studentType->name ?? '-' }}
                            </td>

                            <td>
                                {{ $fee->studentStay->name_kh ?? $fee->studentStay->name ?? '-' }}
                            </td>

                            <td>
                                {{ $fee->classLevel->level_name_kh ?? $fee->classLevel->level_name ?? '-' }}
                            </td>

                            <td class="text-end fw-semibold">
                                {{ number_format((float) $fee->amount, 2) }} ៛
                            </td>

                            <td class="text-center">
                                @if($fee->status)
                                <span class="badge bg-success">សកម្ម</span>
                                @else
                                <span class="badge bg-secondary">អសកម្ម</span>
                                @endif
                            </td>

                            <td class="text-center">

                                <a href="{{ route('fees.edit', $fee->fee_id) }}" class="btn btn-sm btn-warning" title="កែប្រែ">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button type="button" class="btn btn-sm btn-danger" onclick="removeFee({{ $fee->fee_id }})" title="លុប">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                មិនទាន់មានទិន្នន័យថ្លៃសិក្សាទេ
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $fees->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/fee_api.js') }}"></script>
<script src="{{ asset('js/cud/fee_cud.js') }}"></script>
@endpush
