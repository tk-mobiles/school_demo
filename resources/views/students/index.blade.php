
@extends('layouts.app')

@section('title', 'Manage Students')

@section('content')

<div class="container-fluid py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold">Manage Students</h3>

        <a href="{{ route('students.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Student
        </a>

    </div>

    <!-- STUDENT TABLE -->
    <div class="card shadow-sm border-0">

        <div class="card-body">

            <!-- SEARCH -->
            <div class="mb-3">
                <input type="text"
                       id="searchStudent"
                       class="form-control"
                       placeholder="Search student...">
            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Student Code</th>
                            <th>Khmer Name</th>
                            <th>Arabic Name</th>
                            <th>Phone</th>
                            <th>Student Type</th>
                            <th>Stay</th>
                            <th>Status</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>

                    <tbody id="studentTable">

                        @forelse($students as $student)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $student->student_code }}</td>

                            <td>{{ $student->name_kh }}</td>

                            <td>{{ $student->name_arab ?? '-' }}</td>

                            <td>{{ $student->phone ?? '-' }}</td>

                            <td>
                                {{ $student->studentType->name ?? '-' }}
                            </td>

                            <td>
                                {{ $student->studentStay->name ?? '-' }}
                            </td>

                            <td>
                                @if($student->status)
                                    <span class="badge bg-success">
                                        Active
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td>

                                <!-- EDIT -->
                                <a href="{{ route('students.edit', $student->id) }}"
                                   class="btn btn-sm btn-warning"
                                   title="Edit Student">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <!-- DELETE -->
                                <button type="button"
                                        onclick='removeStudent(
                                            {{ $student->id }},
                                            @json($student->name_kh)
                                        )'
                                        class="btn btn-sm btn-danger"
                                        title="Delete Student">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No students found
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')

    <script src="{{ asset('js/api/student_api.js') }}"></script>
    <script src="{{ asset('js/cud/student_cud.js') }}"></script>

    <!-- SEARCH STUDENT -->
    <script>
        $(document).ready(function () {

            $("#searchStudent").on("keyup", function () {

                let value = $(this).val().toLowerCase();

                $("#studentTable tr").filter(function () {

                    $(this).toggle(
                        $(this).text().toLowerCase().indexOf(value) > -1
                    );

                });

            });

        });
    </script>

@endpush
