@extends('layouts.app')

@section('title', 'Student Types')

@section('content')
<div class="st-page">
    <!-- Header -->
    <div class="st-header">
        <div>
            <h1 class="st-title">Student Types</h1>
            <p class="st-subtitle">Manage student types.</p>
        </div>
        <button type="button" id="openCreateBtn" class="st-btn st-btn-primary">
            + Add Student Type
        </button>
    </div>

    <!-- Alert -->
    <div id="alertBox" class="st-alert st-hidden"></div>

    <!-- Search & Table Card -->
    <div class="st-card">
        <div class="st-toolbar">
            <input
                type="text"
                id="searchInput"
                class="st-input st-search"
                placeholder="Search by ID or name..."
            >
            <button type="button" id="clearSearchBtn" class="st-btn st-btn-outline">
                Reset
            </button>
        </div>

        <div class="st-table-wrap">
            <table class="st-table">
                <thead>
                    <tr>
                        <th style="width: 70px;">No</th>
                        <th>Student Type</th>
                        <th class="st-text-right">Action</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse ($studentTypes as $index => $type)
                        <tr data-id="{{ $type->student_type_id }}">
                            <td class="st-muted">{{ $index + 1 }}</td>
                            <td class="st-strong">{{ $type->name }}</td>
                            <td class="st-text-right st-actions">
                                <button type="button" data-action="edit" data-id="{{ $type->student_type_id }}" class="st-action-edit" title="Edit" aria-label="Edit">✎</button>
                                <button type="button" data-action="delete" data-id="{{ $type->student_type_id }}" class="st-action-delete" title="Delete" aria-label="Delete">🗑</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="st-empty">No student types found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create / Edit Modal -->
<div id="formModal" class="st-modal st-hidden" aria-hidden="true">
    <div class="st-modal-dialog">
        <div class="st-modal-header">
            <h2 id="modalTitle" class="st-modal-title">Add Student Type</h2>
            <button type="button" id="closeModalBtn" class="st-modal-close" aria-label="Close">&times;</button>
        </div>

        <form id="studentTypeForm" novalidate>
            <input type="hidden" id="studentTypeId">

            <div class="st-field">
                <label for="typeName" class="st-label">Student Type Name *</label>
                <input
                    type="text"
                    id="typeName"
                    name="name"
                    maxlength="100"
                    required
                    placeholder="e.g. Scholarship"
                    class="st-input"
                >
                <p id="err_name" class="st-error st-hidden"></p>
            </div>

            <div class="st-modal-footer">
                <button type="button" id="cancelModalBtn" class="st-btn st-btn-outline">Cancel</button>
                <button type="submit" id="saveBtn" class="st-btn st-btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<div
    id="studentTypeConfig"
    data-index-url="{{ url('/api/student-types') }}"
    data-base-url="{{ url('/api/student-types') }}"
></div>

<style>
    .st-page { width: 100%; padding: 8px 4px 24px; color: #0f172a; }
    .st-hidden { display: none !important; }

    .st-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }
    .st-title { margin: 0; font-size: 28px; font-weight: 700; color: #0f172a; line-height: 1.2; }
    .st-subtitle { margin: 4px 0 0; font-size: 14px; color: #64748b; }

    .st-btn {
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
    .st-btn-primary { background: #1d4ed8; color: #fff; }
    .st-btn-primary:hover { background: #1e40af; }
    .st-btn-outline { background: #fff; color: #334155; border-color: #cbd5e1; }
    .st-btn-outline:hover { background: #f8fafc; }

    .st-alert {
        margin-bottom: 16px;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        border: 1px solid transparent;
    }
    .st-alert-success { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
    .st-alert-error { background: #fef2f2; color: #991b1b; border-color: #fecaca; }

    .st-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        padding: 16px;
    }
    .st-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
    }
    .st-search { width: 280px; max-width: 100%; flex: 0 1 320px; }

    .st-table-wrap { width: 100%; overflow-x: auto; }
    .st-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #d1d5db;
        font-size: 14px;
    }
    .st-table th {
        padding: 12px 14px;
        text-align: left;
        font-size: 14px;
        font-weight: 700;
        color: #111827;
        background: #f3f4f6;
        border: 1px solid #d1d5db;
    }
    .st-table td {
        padding: 12px 14px;
        border: 1px solid #d1d5db;
        color: #1f2937;
        vertical-align: middle;
    }
    .st-table tbody tr:hover { background: #f9fafb; }
    .st-muted { color: #374151; }
    .st-strong { font-weight: 500; color: #111827; }
    .st-empty { text-align: center; padding: 32px 16px; color: #64748b; }
    .st-text-right { text-align: left !important; width: 110px; }

    .st-actions { white-space: nowrap; }
    .st-action-edit, .st-action-delete {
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
    .st-action-edit { background: #eab308; color: #111827; }
    .st-action-edit:hover { background: #ca8a04; }
    .st-action-delete { background: #dc2626; color: #fff; margin-right: 0; }
    .st-action-delete:hover { background: #b91c1c; }

    .st-modal {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(15, 23, 42, 0.55);
    }
    .st-modal-dialog {
        width: 100%;
        max-width: 440px;
        background: #fff;
        border-radius: 12px;
        padding: 22px 24px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.25);
    }
    .st-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }
    .st-modal-title { margin: 0; font-size: 19px; font-weight: 700; color: #0f172a; }
    .st-modal-close {
        background: transparent;
        border: none;
        font-size: 24px;
        line-height: 1;
        color: #64748b;
        cursor: pointer;
    }
    .st-modal-close:hover { color: #0f172a; }

    .st-field { margin-bottom: 14px; }
    .st-label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 600; color: #334155; }
    .st-input {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        color: #0f172a;
        box-sizing: border-box;
    }
    .st-input:focus { outline: none; border-color: #1d4ed8; box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12); }
    .st-error { margin: 5px 0 0; font-size: 12px; color: #dc2626; }
    .st-modal-footer {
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
    <script src="{{ asset('js/api/student_type_api.js') }}"></script>
    <script src="{{ asset('js/cud/student_type_cud.js') }}"></script>
@endpush
