@extends('layouts.app')

@section('title', 'Academic Years')

@section('content')
<div class="ay-page">
    <!-- Header -->
    <div class="ay-header">
        <div>
            <h1 class="ay-title">Academic Years</h1>
            <p class="ay-subtitle">Manage academic year periods and active statuses.</p>
        </div>
        <button type="button" id="openCreateBtn" class="ay-btn ay-btn-primary">
            + Add Academic Year
        </button>
    </div>

    <!-- Alert -->
    <div id="alertBox" class="ay-alert ay-hidden"></div>

    <!-- Search & Table Card -->
    <div class="ay-card">
        <div class="ay-toolbar">
            <input
                type="text"
                id="searchInput"
                class="ay-input ay-search"
                placeholder="Search by ID or year name..."
            >
            <button type="button" id="clearSearchBtn" class="ay-btn ay-btn-outline">
                Reset
            </button>
        </div>

        <div class="ay-table-wrap">
            <table class="ay-table">
                <thead>
                    <tr>
                        <th style="width: 70px;">No</th>
                        <th>Year Name</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th class="ay-text-right">Action</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse ($academicYears as $index => $year)
                        <tr data-id="{{ $year->academic_year_id }}">
                            <td class="ay-muted">{{ $index + 1 }}</td>
                            <td class="ay-strong">{{ $year->year_name }}</td>
                            <td>{{ optional($year->start_date)->format('Y-m-d') ?? '—' }}</td>
                            <td>{{ optional($year->end_date)->format('Y-m-d') ?? '—' }}</td>
                            <td>
                                @if ($year->status)
                                    <span class="ay-badge ay-badge-active">Active</span>
                                @else
                                    <span class="ay-badge ay-badge-inactive">Inactive</span>
                                @endif
                            </td>
                            <td class="ay-text-right ay-actions">
                                <button type="button" data-action="edit" data-id="{{ $year->academic_year_id }}" class="ay-action-edit" title="Edit" aria-label="Edit">✎</button>
                                <button type="button" data-action="delete" data-id="{{ $year->academic_year_id }}" class="ay-action-delete" title="Delete" aria-label="Delete">🗑</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="ay-empty">No academic years found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create / Edit Modal -->
<div id="formModal" class="ay-modal ay-hidden" aria-hidden="true">
    <div class="ay-modal-dialog">
        <div class="ay-modal-header">
            <h2 id="modalTitle" class="ay-modal-title">Add Academic Year</h2>
            <button type="button" id="closeModalBtn" class="ay-modal-close" aria-label="Close">&times;</button>
        </div>

        <form id="academicYearForm" novalidate>
            <input type="hidden" id="academicYearId">

            <div class="ay-field">
                <label for="yearName" class="ay-label">Year Name *</label>
                <input
                    type="text"
                    id="yearName"
                    name="year_name"
                    maxlength="100"
                    required
                    placeholder="e.g. 2026-2027"
                    class="ay-input"
                >
                <p id="err_year_name" class="ay-error ay-hidden"></p>
            </div>

            <div class="ay-grid-2">
                <div class="ay-field">
                    <label for="startDate" class="ay-label">Start Date</label>
                    <input type="date" id="startDate" name="start_date" class="ay-input">
                    <p id="err_start_date" class="ay-error ay-hidden"></p>
                </div>

                <div class="ay-field">
                    <label for="endDate" class="ay-label">End Date</label>
                    <input type="date" id="endDate" name="end_date" class="ay-input">
                    <p id="err_end_date" class="ay-error ay-hidden"></p>
                </div>
            </div>

            <div class="ay-field ay-check-row">
                <input type="checkbox" id="statusInput" name="status" value="1" checked>
                <label for="statusInput" class="ay-label ay-check-label">Active</label>
            </div>

            <div class="ay-modal-footer">
                <button type="button" id="cancelModalBtn" class="ay-btn ay-btn-outline">Cancel</button>
                <button type="submit" id="saveBtn" class="ay-btn ay-btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<div
    id="academicYearConfig"
    data-index-url="{{ url('/api/academic-years') }}"
    data-base-url="{{ url('/api/academic-years') }}"
></div>

<style>
    .ay-page { width: 100%; padding: 8px 4px 24px; color: #0f172a; }
    .ay-hidden { display: none !important; }

    .ay-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }
    .ay-title { margin: 0; font-size: 28px; font-weight: 700; color: #0f172a; line-height: 1.2; }
    .ay-subtitle { margin: 4px 0 0; font-size: 14px; color: #64748b; }

    .ay-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid transparent;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .ay-btn-primary { background: #1d4ed8; color: #fff; }
    .ay-btn-primary:hover { background: #1e40af; }
    .ay-btn-outline { background: #fff; color: #334155; border-color: #cbd5e1; }
    .ay-btn-outline:hover { background: #f8fafc; }

    .ay-alert {
        margin-bottom: 16px;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        border: 1px solid transparent;
    }
    .ay-alert-success { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
    .ay-alert-error { background: #fef2f2; color: #991b1b; border-color: #fecaca; }

    .ay-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        padding: 16px;
    }
    .ay-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
    }
    .ay-search { width: 280px; max-width: 100%; flex: 0 1 320px; }

    .ay-table-wrap { width: 100%; overflow-x: auto; }
    .ay-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #d1d5db;
        font-size: 14px;
    }
    .ay-table th {
        padding: 12px 14px;
        text-align: left;
        font-size: 14px;
        font-weight: 700;
        color: #111827;
        background: #f3f4f6;
        border: 1px solid #d1d5db;
    }
    .ay-table td {
        padding: 12px 14px;
        border: 1px solid #d1d5db;
        color: #1f2937;
        vertical-align: middle;
    }
    .ay-table tbody tr:hover { background: #f9fafb; }
    .ay-muted { color: #374151; }
    .ay-strong { font-weight: 500; color: #111827; }
    .ay-empty { text-align: center; padding: 32px 16px; color: #64748b; }
    .ay-text-right { text-align: left !important; width: 110px; }

    .ay-actions { white-space: nowrap; }
    .ay-action-edit, .ay-action-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        margin-right: 4px;
    }
    .ay-action-edit { background: #eab308; color: #111827; }
    .ay-action-edit:hover { background: #ca8a04; }
    .ay-action-delete { background: #dc2626; color: #fff; margin-right: 0; }
    .ay-action-delete:hover { background: #b91c1c; }

    .ay-modal {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(15, 23, 42, 0.55);
    }
    .ay-modal-dialog {
        width: 100%;
        max-width: 480px;
        background: #fff;
        border-radius: 12px;
        padding: 22px 24px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.25);
    }
    .ay-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }
    .ay-modal-title { margin: 0; font-size: 19px; font-weight: 700; color: #0f172a; }
    .ay-modal-close {
        background: transparent;
        border: none;
        font-size: 24px;
        line-height: 1;
        color: #64748b;
        cursor: pointer;
    }
    .ay-modal-close:hover { color: #0f172a; }

    .ay-field { margin-bottom: 14px; }
    .ay-label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 600; color: #334155; }
    .ay-input {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        color: #0f172a;
        box-sizing: border-box;
    }
    .ay-input:focus { outline: none; border-color: #1d4ed8; box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12); }
    .ay-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .ay-check-row { display: flex; align-items: center; gap: 8px; }
    .ay-check-label { margin: 0; }
    .ay-error { margin: 5px 0 0; font-size: 12px; color: #dc2626; }
    .ay-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 18px;
        padding-top: 14px;
        border-top: 1px solid #e2e8f0;
    }
</style>
@endsection

@push('scripts')
    <script src="{{ asset('js/api/academic_year_api.js') }}"></script>
    <script src="{{ asset('js/cud/academic_year_cud.js') }}"></script>
@endpush
