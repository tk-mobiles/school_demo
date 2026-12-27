
@extends('layouts.app')

@section('title', 'គ្រប់គ្រងប្រភេទសិស្ស')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/student_type/index.css') }}">
@endpush

@section('content')

<div class="container-fluid student-type-page py-4">

    {{-- FLASH MESSAGE --}}
    <div id="studentTypeFlash"
         data-success="{{ session('success') }}"
         data-error="{{ session('error') }}">
    </div>

    {{-- PAGE HEADER --}}
    <div class="student-type-header">

        <div class="student-type-header-info">

            <div class="student-type-title-icon">
                <i class="bi bi-people-fill"></i>
            </div>

            <div>
                <h3 class="student-type-title">
                    គ្រប់គ្រងប្រភេទសិស្ស
                </h3>

                <p class="student-type-subtitle">
                    គ្រប់គ្រង និងតាមដានព័ត៌មានប្រភេទសិស្សរបស់សាលា
                </p>
            </div>

        </div>

        <a href="{{ route('student-types.create') }}"
           class="btn-add-student-type">

            <i class="bi bi-plus-lg"></i>
            <span>បន្ថែមប្រភេទសិស្ស</span>

        </a>

    </div>

    {{-- TABLE CARD --}}
    <div class="student-type-card">

        <div class="student-type-card-header">

            <div class="student-type-card-heading">

                <div class="student-type-heading-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <h5>បញ្ជីប្រភេទសិស្ស</h5>
                    <span>ព័ត៌មានប្រភេទសិស្សទាំងអស់ក្នុងប្រព័ន្ធ</span>
                </div>

            </div>

        </div>

        {{-- TABLE --}}
        <div class="table-responsive student-type-table-wrapper">

            <table class="table student-type-table align-middle mb-0">

                <thead>
                    <tr>
                        <th class="text-center student-type-col-number">
                            ល.រ
                        </th>

                        <th>ឈ្មោះប្រភេទសិស្ស</th>

                        <th class="text-center student-type-col-actions">
                            សកម្មភាព
                        </th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($studentTypes as $index => $studentType)

                        @php
                            $isUsed = $studentType->students_count > 0;
                        @endphp

                        <tr>

                            <td class="text-center">
                                {{ $index + 1 }}
                            </td>

                            <td>
                                {{ $studentType->name }}
                            </td>

                            <td class="student-type-actions">

                                {{-- EDIT --}}
                                <a href="{{ route('student-types.edit', $studentType->student_type_id) }}"
                                   class="btn btn-warning"
                                   title="កែប្រែ">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                {{-- DELETE --}}
                                @if ($isUsed)

                                    <span class="student-type-delete-wrapper"
                                          data-name="{{ $studentType->name }}"
                                          data-students-count="{{ $studentType->students_count }}"
                                          title="មិនអាចលុបបានទេ ព្រោះមានសិស្សកំពុងប្រើប្រាស់ប្រភេទនេះ">

                                        <button type="button"
                                                class="btn student-type-delete-disabled"
                                                disabled
                                                aria-label="មិនអាចលុបបាន">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </span>

                                @else

                                    <button type="button"
                                            class="btn student-type-delete-active btn-delete-student-type"
                                            data-id="{{ $studentType->student_type_id }}"
                                            data-name="{{ $studentType->name }}"
                                            title="លុប">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                មិនមានទិន្នន័យប្រភេទសិស្សទេ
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
<script src="{{ asset('js/api/student_type_api.js') }}"></script>
<script src="{{ asset('js/cud/student_type_cud.js') }}"></script>
@endpush
