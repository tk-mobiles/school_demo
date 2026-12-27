@extends('layouts.app')

@section('title', 'គ្រប់គ្រងប្រភេទសិស្ស')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/student_type/index.css') }}">
@endpush

@section('content')

<div class="container-fluid student-type-page py-4">

    {{-- FLASH MESSAGE --}}
    <div id="studentTypeFlash" data-success="{{ session('success') }}" data-error="{{ session('error') }}">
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

        <a href="{{ route('student-types.create') }}" class="btn-add-student-type">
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

            {{-- SEARCH --}}
            <div class="student-type-search">
                <i class="bi bi-search"></i>

                <input type="text" id="searchStudentType" placeholder="ស្វែងរកប្រភេទសិស្ស..." autocomplete="off">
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

                <tbody id="studentTypeTable">

                    {{-- Data loaded by AJAX --}}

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
