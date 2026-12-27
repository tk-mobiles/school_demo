@extends('layouts.app')

@section('title', 'គ្រប់គ្រងប្រភេទស្នាក់នៅ')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/student_stay/index.css') }}">
@endpush

@section('content')

<div class="container-fluid student-stay-page py-4">

    {{-- PAGE HEADER --}}
    <div class="student-stay-header">

        <div class="student-stay-header-info">

            <div class="student-stay-title-icon">
                <i class="bi bi-house-door"></i>
            </div>

            <div>
                <h2 class="student-stay-title">
                    គ្រប់គ្រងប្រភេទស្នាក់នៅ
                </h2>

                <p class="student-stay-subtitle">
                    គ្រប់គ្រងប្រភេទស្នាក់នៅរបស់សិស្ស
                </p>
            </div>

        </div>

        <a href="{{ route('student-stays.create') }}" class="btn-add-student-stay">

            <i class="bi bi-plus-circle"></i>
            បន្ថែមថ្មី

        </a>

    </div>

    {{-- MAIN CARD --}}
    <div class="student-stay-card">

        {{-- CARD HEADER --}}
        <div class="student-stay-card-header">

            <div class="student-stay-card-heading">

                <div class="student-stay-heading-icon">
                    <i class="bi bi-list-ul"></i>
                </div>

                <div>
                    <h5>បញ្ជីប្រភេទស្នាក់នៅ</h5>

                    <span>
                        ព័ត៌មានប្រភេទស្នាក់នៅទាំងអស់
                    </span>
                </div>

            </div>

        </div>

        {{-- TABLE --}}
        <div class="student-stay-table-wrapper">

            <table class="table student-stay-table">

                <thead>
                    <tr>
                        <th class="text-center">ល.រ</th>
                        <th>ឈ្មោះប្រភេទស្នាក់នៅ</th>
                        <th class="text-center">សកម្មភាព</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($studentStays as $index => $studentStay)

                    @php
                    $isUsed = $studentStay->students_count > 0;
                    @endphp

                    <tr>

                        <td class="text-center">
                            {{ $index + 1 }}
                        </td>

                        <td>
                            {{ $studentStay->name }}
                        </td>

                        <td class="student-stay-actions">

                            {{-- EDIT --}}
                            <a href="{{ route('student-stays.edit', $studentStay->student_stay_id) }}" class="btn btn-warning" title="កែប្រែ">

                                <i class="bi bi-pencil-square"></i>

                            </a>

                            {{-- DELETE --}}
                            @if ($isUsed)

                            <span class="student-stay-delete-wrapper" data-name="{{ $studentStay->name }}" data-students-count="{{ $studentStay->students_count }}">

                                <button type="button" class="btn student-stay-delete-disabled" disabled title="មិនអាចលុបបាន">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </span>

                            @else

                            <button type="button" class="btn student-stay-delete-active btn-delete-student-stay" data-id="{{ $studentStay->student_stay_id }}" data-name="{{ $studentStay->name }}" title="លុប">

                                <i class="bi bi-trash"></i>

                            </button>

                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            មិនមានទិន្នន័យប្រភេទស្នាក់នៅទេ
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/api/student_stay_api.js') }}"></script>
<script src="{{ asset('js/cud/student_stay_cud.js') }}"></script>
@endpush
