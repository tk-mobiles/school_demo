(function (window, document) {
    function initStudentStayCrud(config = {}) {
        if (window.__studentStayCrudInitialized) return;
        window.__studentStayCrudInitialized = true;

        const api = window.createStudentStayApi({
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
        const form = document.getElementById('studentStayForm');
        const idInput = document.getElementById('studentStayId');
        const saveBtn = document.getElementById('saveBtn');

        function showAlert(message, type = 'success') {
            if (!alertBox) return;
            alertBox.textContent = message;
            alertBox.className =
                'ss-alert ' + (type === 'success' ? 'ss-alert-success' : 'ss-alert-error');
        }

        function clearErrors() {
            const el = document.getElementById('err_name');
            if (el) {
                el.textContent = '';
                el.classList.add('ss-hidden');
            }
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
                    '<tr><td colspan="3" class="ss-empty">No student stays found.</td></tr>';
                return;
            }

            tableBody.innerHTML = rows
                .map(
                    (row, index) => `
                    <tr data-id="${row.student_stay_id}">
                        <td class="ss-muted">${index + 1}</td>
                        <td class="ss-strong">${escapeHtml(row.name)}</td>
                        <td class="ss-text-right ss-actions">
                            <button type="button" data-action="edit" data-id="${row.student_stay_id}" class="ss-action-edit" title="Edit" aria-label="Edit">✎</button>
                            <button type="button" data-action="delete" data-id="${row.student_stay_id}" class="ss-action-delete" title="Delete" aria-label="Delete">🗑</button>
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
                if (modalTitle) modalTitle.textContent = 'Edit Student Stay';
                if (idInput) idInput.value = record.student_stay_id;
                const nameEl = document.getElementById('stayName');
                if (nameEl) nameEl.value = record.name ?? '';
            } else {
                if (modalTitle) modalTitle.textContent = 'Add Student Stay';
                if (idInput) idInput.value = '';
            }

            modal?.classList.remove('ss-hidden');
            modal?.setAttribute('aria-hidden', 'false');
            document.getElementById('stayName')?.focus();
        }

        function closeModal() {
            modal?.classList.add('ss-hidden');
            modal?.setAttribute('aria-hidden', 'true');
        }

        async function refreshList(search = '') {
            try {
                const payload = await api.list(search);
                renderRows(payload.data ?? []);
            } catch (err) {
                showAlert(err.message || 'Failed to load student stays.', 'error');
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
                    showAlert(err.message || 'Could not fetch student stay details.', 'error');
                }
            }

            if (action === 'delete') {
                if (!confirm('Delete this student stay?')) return;

                try {
                    const payload = await api.destroy(id);
                    showAlert(payload.message || 'Student Stay deleted successfully');
                    refreshList(searchInput?.value || '');
                } catch (err) {
                    showAlert(err.message || 'Failed to delete student stay.', 'error');
                }
            }
        });

        form?.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearErrors();

            const id = idInput?.value || '';
            const isEdit = Boolean(id);

            const body = {
                name: document.getElementById('stayName')?.value ?? '',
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
                            el.classList.remove('ss-hidden');
                        }
                    });
                    return;
                }
                showAlert(err.message || 'Failed to save student stay.', 'error');
            } finally {
                if (saveBtn) saveBtn.disabled = false;
            }
        });
    }

    function bootStudentStayCrud() {
        const configEl = document.getElementById('studentStayConfig');
        if (!configEl) return;

        initStudentStayCrud({
            indexUrl: configEl.dataset.indexUrl,
            baseUrl: configEl.dataset.baseUrl,
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.content || '',
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootStudentStayCrud);
    } else {
        bootStudentStayCrud();
    }

    window.initStudentStayCrud = initStudentStayCrud;
})(window, document);
