
@extends('layouts.app')

@section('title', 'ផ្ទាំងគ្រប់គ្រង')

@section('content')

<div class="container-fluid dashboard-page">

    {{-- HEADER --}}
    <div class="dashboard-header">
        <div>
            <h3 class="dashboard-title">ផ្ទាំងគ្រប់គ្រង</h3>
            <p class="dashboard-subtitle">សង្ខេបព័ត៌មានសាលារៀន</p>
        </div>

        <div class="dashboard-date">
            <i class="bi bi-calendar3"></i>
            {{ now()->format('d/m/Y') }}
        </div>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row g-4 mb-4">

        {{-- STUDENTS --}}
        <div class="col-xl-6 col-md-6">
            <div class="summary-card student-card">
                <div class="summary-icon">
                    <i class="bi bi-people-fill"></i>
                </div>

                <div>
                    <p>សិស្សសរុប</p>
                    <h3>{{ $totalStudents }}</h3>
                    <span>ចំនួនសិស្សក្នុងប្រព័ន្ធ</span>
                </div>
            </div>
        </div>

        {{-- TEACHERS --}}
        <div class="col-xl-6 col-md-6">
            <div class="summary-card teacher-card">
                <div class="summary-icon">
                    <i class="bi bi-person-workspace"></i>
                </div>

                <div>
                    <p>គ្រូបង្រៀនសរុប</p>
                    <h3>{{ $totalTeachers }}</h3>
                    <span>ចំនួនគ្រូបង្រៀនក្នុងប្រព័ន្ធ</span>
                </div>
            </div>
        </div>

    </div>

    {{-- CHARTS --}}
    <div class="row g-4">

        {{-- BAR CHART --}}
        <div class="col-lg-8">
            <div class="dashboard-box">
                <div class="box-header">
                    <div>
                        <h5>លទ្ធផល</h5>
                        <p>ស្ថិតិព័ត៌មានសាលារៀន</p>
                    </div>

                    <i class="bi bi-bar-chart-line"></i>
                </div>

                <div class="chart-container">
                    <canvas id="resultChart"></canvas>
                </div>
            </div>
        </div>

        {{-- DONUT CHART --}}
        <div class="col-lg-4">
            <div class="dashboard-box">
                <div class="box-header">
                    <div>
                        <h5>សមាមាត្រ</h5>
                        <p>សិស្ស និងគ្រូបង្រៀន</p>
                    </div>

                    <i class="bi bi-pie-chart"></i>
                </div>

                <div class="donut-container">
                    <canvas id="ratioChart"></canvas>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const totalStudents = {{ $totalStudents }};
    const totalTeachers = {{ $totalTeachers }};

    // BAR CHART
    new Chart(document.getElementById('resultChart'), {
        type: 'bar',

        data: {
            labels: ['សិស្ស', 'គ្រូបង្រៀន'],

            datasets: [{
                label: 'ចំនួនសរុប',
                data: [totalStudents, totalTeachers],

                backgroundColor: [
                    '#4e73df',
                    '#1cc88a'
                ],

                borderRadius: 8,
                barThickness: 55
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                },

                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });


    // DONUT CHART
    new Chart(document.getElementById('ratioChart'), {
        type: 'doughnut',

        data: {
            labels: ['សិស្ស', 'គ្រូបង្រៀន'],

            datasets: [{
                data: [totalStudents, totalTeachers],

                backgroundColor: [
                    '#4e73df',
                    '#1cc88a'
                ],

                borderWidth: 0
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',

            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

});
</script>

@endpush
