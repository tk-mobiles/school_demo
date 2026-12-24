@extends('layouts.app')

@section('title', 'Student Stays')

@section('content')
<div class="ss-page">
    <!-- Header -->
    <div class="ss-header">
        <div>
            <h1 class="ss-title">Student Stays</h1>
            <p class="ss-subtitle">Manage student living/stay categories (e.g. Dormitory, Family, Rental).</p>
        </div>
        <button type="button" id="openCreateBtn" class="ss-btn ss-btn-primary">
            + Add Student Stay
        </button>
    </div>

    <!-- Alert -->
    <div id="alertBox" class="ss-alert ss-hidden"></div>

    <!-- Search & Table Card -->
    <div class="ss-card">
        <div class="ss-toolbar">
            <input
                type="text"
                id="searchInput"
                class="ss-input ss-search"
                placeholder="Search by ID or name..."
            >
            <button type="button" id="clearSearchBtn" class="ss-btn ss-btn-outline">
                Reset
            </button>
        </div>

        <div class="ss-table-wrap">
            <table class="ss-table">
                <thead>
                    <tr>
                        <th style="width: 70px;">No</th>
                        <th>Student Stay</th>
                        <th class="ss-text-right">Action</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse ($studentStays as $index => $stay)
                        <tr data-id="{{ $stay->student_stay_id }}">
                            <td class="ss-muted">{{ $index + 1 }}</td>
                            <td class="ss-strong">{{ $stay->name }}</td>
                            <td class="ss-text-right ss-actions">
                                <button type="button" data-action="edit" data-id="{{ $stay->student_stay_id }}" class="ss-action-edit" title="Edit" aria-label="Edit">✎</button>
                                <button type="button" data-action="delete" data-id="{{ $stay->student_stay_id }}" class="ss-action-delete" title="Delete" aria-label="Delete">🗑</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="ss-empty">No student stays found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create / Edit Modal -->
<div id="formModal" class="ss-modal ss-hidden" aria-hidden="true">
    <div class="ss-modal-dialog">
        <div class="ss-modal-header">
            <h2 id="modalTitle" class="ss-modal-title">Add Student Stay</h2>
            <button type="button" id="closeModalBtn" class="ss-modal-close" aria-label="Close">&times;</button>
        </div>

        <form id="studentStayForm" novalidate>
            <input type="hidden" id="studentStayId">

            <div class="ss-field">
                <label for="stayName" class="ss-label">Name *</label>
                <input
                    type="text"
                    id="stayName"
                    name="name"
                    maxlength="100"
                    required
                    placeholder="e.g. Dormitory"
                    class="ss-input"
                >
                <p id="err_name" class="ss-error ss-hidden"></p>
            </div>

            <div class="ss-modal-footer">
                <button type="button" id="cancelModalBtn" class="ss-btn ss-btn-outline">Cancel</button>
                <button type="submit" id="saveBtn" class="ss-btn ss-btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<div
    id="studentStayConfig"
    data-index-url="{{ url('/api/student-stays') }}"
    data-base-url="{{ url('/api/student-stays') }}"
></div>

<style>
    .ss-page { width: 100%; padding: 8px 4px 24px; color: #0f172a; }
    .ss-hidden { display: none !important; }

    .ss-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }
    .ss-title { margin: 0; font-size: 28px; font-weight: 700; color: #0f172a; line-height: 1.2; }
    .ss-subtitle { margin: 4px 0 0; font-size: 14px; color: #64748b; }

    .ss-btn {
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
    .ss-btn-primary { background: #1d4ed8; color: #fff; }
    .ss-btn-primary:hover { background: #1e40af; }
    .ss-btn-outline { background: #fff; color: #334155; border-color: #cbd5e1; }
    .ss-btn-outline:hover { background: #f8fafc; }

    .ss-alert {
        margin-bottom: 16px;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        border: 1px solid transparent;
    }
    .ss-alert-success { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
    .ss-alert-error { background: #fef2f2; color: #991b1b; border-color: #fecaca; }

    .ss-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        padding: 16px;
    }
    .ss-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
    }
    .ss-search { width: 280px; max-width: 100%; flex: 0 1 320px; }

    .ss-table-wrap { width: 100%; overflow-x: auto; }
    .ss-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #d1d5db;
        font-size: 14px;
    }
    .ss-table th {
        padding: 12px 14px;
        text-align: left;
        font-size: 14px;
        font-weight: 700;
        color: #111827;
        background: #f3f4f6;
        border: 1px solid #d1d5db;
    }
    .ss-table td {
        padding: 12px 14px;
        border: 1px solid #d1d5db;
        color: #1f2937;
        vertical-align: middle;
    }
    .ss-table tbody tr:hover { background: #f9fafb; }
    .ss-muted { color: #374151; }
    .ss-strong { font-weight: 500; color: #111827; }
    .ss-empty { text-align: center; padding: 32px 16px; color: #64748b; }
    .ss-text-right { text-align: left !important; width: 110px; }

    .ss-actions { white-space: nowrap; }
    .ss-action-edit, .ss-action-delete {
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
    .ss-action-edit { background: #eab308; color: #111827; }
    .ss-action-edit:hover { background: #ca8a04; }
    .ss-action-delete { background: #dc2626; color: #fff; margin-right: 0; }
    .ss-action-delete:hover { background: #b91c1c; }

    .ss-modal {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(15, 23, 42, 0.55);
    }
    .ss-modal-dialog {
        width: 100%;
        max-width: 440px;
        background: #fff;
        border-radius: 12px;
        padding: 22px 24px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.25);
    }
    .ss-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }
    .ss-modal-title { margin: 0; font-size: 19px; font-weight: 700; color: #0f172a; }
    .ss-modal-close {
        background: transparent;
        border: none;
        font-size: 24px;
        line-height: 1;
        color: #64748b;
        cursor: pointer;
    }
    .ss-modal-close:hover { color: #0f172a; }

    .ss-field { margin-bottom: 14px; }
    .ss-label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 600; color: #334155; }
    .ss-input {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        color: #0f172a;
        box-sizing: border-box;
    }
    .ss-input:focus { outline: none; border-color: #1d4ed8; box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12); }
    .ss-error { margin: 5px 0 0; font-size: 12px; color: #dc2626; }
    .ss-modal-footer {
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
    <script src="{{ asset('js/api/student_stay_api.js') }}"></script>
    <script src="{{ asset('js/cud/student_stay_cud.js') }}"></script>
@endpush
