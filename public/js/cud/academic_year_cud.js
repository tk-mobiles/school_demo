(function (window, document) {
    function initAcademicYearCrud(config = {}) {
        if (window.__academicYearCrudInitialized) return;
        window.__academicYearCrudInitialized = true;

        const api = window.createAcademicYearApi({
            indexUrl: config.indexUrl,
            baseUrl: config.baseUrl,
            csrfToken: config.csrfToken,
        });

        const tableBody = document.getElementById('tableBody');
        const searchInput = document.getElementById('searchInput');
        const clearSearchBtn = document.getElementById('clearSearchBtn');
        const alertBox = document.getElementById('alertBox');
        const modal = document.getElementById('formModal');
        const modalTitle = document.getElementById('modalTitle');
        const form = document.getElementById('academicYearForm');
        const idInput = document.getElementById('academicYearId');
        const saveBtn = document.getElementById('saveBtn');

        function showAlert(message, type = 'success') {
            if (!alertBox) return;
            alertBox.textContent = message;
            alertBox.className =
                'ay-alert ' + (type === 'success' ? 'ay-alert-success' : 'ay-alert-error');
        }

        function clearErrors() {
            ['year_name', 'start_date', 'end_date'].forEach((field) => {
                const el = document.getElementById(`err_${field}`);
                if (el) {
                    el.textContent = '';
                    el.classList.add('ay-hidden');
                }
            });
        }

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function renderRows(rows = []) {
            if (!tableBody) return;

            if (!rows.length) {
                tableBody.innerHTML =
                    '<tr><td colspan="6" class="ay-empty">No academic years found.</td></tr>';
                return;
            }

            tableBody.innerHTML = rows
                .map(
                    (row, index) => `
                    <tr data-id="${row.academic_year_id}">
                        <td class="ay-muted">${index + 1}</td>
                        <td class="ay-strong">${escapeHtml(row.year_name)}</td>
                        <td>${escapeHtml((row.start_date ?? '').slice(0, 10)) || '—'}</td>
                        <td>${escapeHtml((row.end_date ?? '').slice(0, 10)) || '—'}</td>
                        <td>
                            ${
                                row.status
                                    ? '<span class="ay-badge ay-badge-active">Active</span>'
                                    : '<span class="ay-badge ay-badge-inactive">Inactive</span>'
                            }
                        </td>
                        <td class="ay-text-right ay-actions">
                            <button type="button" data-action="edit" data-id="${row.academic_year_id}" class="ay-action-edit" title="Edit" aria-label="Edit">✎</button>
                            <button type="button" data-action="delete" data-id="${row.academic_year_id}" class="ay-action-delete" title="Delete" aria-label="Delete">🗑</button>
                        </td>
                    </tr>
                `
                )
                .join('');
        }

        function openModal(mode, record = null) {
            clearErrors();
            form?.reset();

            const isEdit = mode === 'edit' && record;

            if (saveBtn) {
                saveBtn.textContent = isEdit ? 'Update' : 'Save';
            }

            if (isEdit) {
                if (modalTitle) modalTitle.textContent = 'Edit Academic Year';
                if (idInput) idInput.value = record.academic_year_id;
                const yearNameEl = document.getElementById('yearName');
                const startDateEl = document.getElementById('startDate');
                const endDateEl = document.getElementById('endDate');
                const statusEl = document.getElementById('statusInput');

                if (yearNameEl) yearNameEl.value = record.year_name ?? '';
                if (startDateEl) startDateEl.value = (record.start_date ?? '').slice(0, 10);
                if (endDateEl) endDateEl.value = (record.end_date ?? '').slice(0, 10);
                if (statusEl) statusEl.checked = Boolean(record.status);
            } else {
                if (modalTitle) modalTitle.textContent = 'Add Academic Year';
                if (idInput) idInput.value = '';
                const statusEl = document.getElementById('statusInput');
                if (statusEl) statusEl.checked = true;
            }

            modal?.classList.remove('ay-hidden');
            modal?.setAttribute('aria-hidden', 'false');
            document.getElementById('yearName')?.focus();
        }

        function closeModal() {
            modal?.classList.add('ay-hidden');
            modal?.setAttribute('aria-hidden', 'true');
        }

        async function refreshList(search = '') {
            try {
                const payload = await api.list(search);
                renderRows(payload.data ?? []);
            } catch (err) {
                showAlert(err.message || 'Failed to load academic years.', 'error');
            }
        }

        let searchTimer;
        searchInput?.addEventListener('input', (e) => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => refreshList(e.target.value), 250);
        });

        clearSearchBtn?.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            refreshList('');
        });

        document.getElementById('openCreateBtn')?.addEventListener('click', () => openModal('create'));
        document.getElementById('closeModalBtn')?.addEventListener('click', closeModal);
        document.getElementById('cancelModalBtn')?.addEventListener('click', closeModal);

        modal?.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        tableBody?.addEventListener('click', async (e) => {
            const btn = e.target.closest('button[data-action]');
            if (!btn) return;

            const id = btn.dataset.id;
            const action = btn.dataset.action;

            if (action === 'edit') {
                try {
                    const payload = await api.show(id);
                    openModal('edit', payload.data);
                } catch (err) {
                    showAlert(err.message || 'Could not fetch academic year details.', 'error');
                }
            }

            if (action === 'delete') {
                if (!confirm('Delete this academic year?')) return;

                try {
                    const payload = await api.destroy(id);
                    showAlert(payload.message || 'Academic Year deleted successfully');
                    refreshList(searchInput?.value || '');
                } catch (err) {
                    showAlert(err.message || 'Failed to delete academic year.', 'error');
                }
            }
        });

        form?.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearErrors();

            const id = idInput?.value || '';
            const isEdit = Boolean(id);

            const body = {
                year_name: document.getElementById('yearName')?.value ?? '',
                start_date: document.getElementById('startDate')?.value || null,
                end_date: document.getElementById('endDate')?.value || null,
                status: document.getElementById('statusInput')?.checked ? 1 : 0,
            };

            if (saveBtn) saveBtn.disabled = true;
            try {
                const payload = isEdit ? await api.update(id, body) : await api.create(body);
                closeModal();
                showAlert(payload.message || 'Saved successfully.');
                refreshList(searchInput?.value || '');
            } catch (err) {
                if (err.status === 422 && err.errors) {
                    Object.entries(err.errors).forEach(([field, messages]) => {
                        const el = document.getElementById(`err_${field}`);
                        if (el) {
                            el.textContent = messages[0];
                            el.classList.remove('ay-hidden');
                        }
                    });
                    return;
                }
                showAlert(err.message || 'Failed to save academic year.', 'error');
            } finally {
                if (saveBtn) saveBtn.disabled = false;
            }
        });
    }

    function bootAcademicYearCrud() {
        const configEl = document.getElementById('academicYearConfig');
        if (!configEl) return;

        initAcademicYearCrud({
            indexUrl: configEl.dataset.indexUrl,
            baseUrl: configEl.dataset.baseUrl,
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.content || '',
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootAcademicYearCrud);
    } else {
        bootAcademicYearCrud();
    }

    window.initAcademicYearCrud = initAcademicYearCrud;
})(window, document);
