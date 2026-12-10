
const RoomCUD = {

    // =====================
    // HELPER
    // =====================

    escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    },

    showError(error) {
        const messages = Object.values(error.errors || {})
            .flat()
            .join('\n');

        Swal.fire({
            icon: 'error',
            title: 'មានបញ្ហា!',
            text: messages || error.message || 'មានបញ្ហាក្នុងការដំណើរការ'
        });
    },

    // =====================
    // INDEX
    // =====================

    initIndex() {
        const search = document.getElementById('roomSearch');
        const typeFilter = document.getElementById('filterClassType');
        const levelFilter = document.getElementById('filterClassLevel');

        const load = () => {
            this.loadRooms({
                search: search.value,
                class_type_id: typeFilter.value,
                classlevel_id: levelFilter.value
            });
        };

        search.addEventListener('input', load);
        typeFilter.addEventListener('change', load);
        levelFilter.addEventListener('change', load);

        this.loadRooms();
    },

    async loadRooms(params = {}) {
        const tbody = document.getElementById('roomTableBody');

        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center">
                    កំពុងទាញយកទិន្នន័យ...
                </td>
            </tr>
        `;

        try {
            const result = await RoomAPI.getAll(params);
            const rooms = result.data || [];

            if (rooms.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            មិនមានទិន្នន័យបន្ទប់រៀនទេ
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = rooms.map((room, index) => {
                const schoolClass = room.school_class || {};
                const classType = schoolClass.class_type || {};
                const classLevel = schoolClass.class_level || {};

                const status = Number(room.status) === 1;

                return `
                    <tr>
                        <td>${index + 1}</td>

                        <td class="fw-semibold">
                            ${this.escapeHTML(room.room_name)}
                        </td>

                        <td>
                            ${this.escapeHTML(classType.code || classType.name || '-')}
                        </td>

                        <td>
                            ${this.escapeHTML(
                                classLevel.level_name_kh ||
                                classLevel.level_name ||
                                '-'
                            )}
                        </td>

                        <td>
                            ${this.escapeHTML(schoolClass.class_name || '-')}
                        </td>

                        <td>
                            <span class="badge ${status ? 'bg-success' : 'bg-secondary'}">
                                ${status ? 'សកម្ម' : 'អសកម្ម'}
                            </span>
                        </td>

                        <td>
                            <div class="d-flex gap-1">
                                <a href="/rooms/${room.room_id}/edit"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button type="button"
                                        class="btn btn-sm btn-danger"
                                        onclick="RoomCUD.deleteRoom(${Number(room.room_id)})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');

        } catch (error) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-danger py-4">
                        មិនអាចទាញយកទិន្នន័យបានទេ
                    </td>
                </tr>
            `;

            console.error(error);
        }
    },

    // =====================
    // CREATE / EDIT FORM
    // =====================

    initForm() {
        const form = document.getElementById('roomForm');

        const typeSelect = document.getElementById('class_type_id');
        const levelSelect = document.getElementById('classlevel_id');
        const classSelect = document.getElementById('schoolclass_id');

        const roomNameInput = document.getElementById('room_name');
        const statusInput = document.getElementById('status');

        const config = window.ROOM_CONFIG || {};

        typeSelect.addEventListener('change', () => {
            this.loadSchoolClasses();
        });

        levelSelect.addEventListener('change', () => {
            this.loadSchoolClasses();
        });

        if (config.mode === 'edit' && config.existing) {
            typeSelect.value = config.existing.class_type_id;
            levelSelect.value = config.existing.classlevel_id;
            roomNameInput.value = config.existing.room_name;
            statusInput.value = String(config.existing.status);

            this.loadSchoolClasses(config.existing.schoolclass_id);
        }

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const button = document.getElementById('saveRoomBtn');

            const data = {
                schoolclass_id: classSelect.value,
                room_name: roomNameInput.value.trim(),
                status: statusInput.value
            };

            if (!data.schoolclass_id) {
                Swal.fire({
                    icon: 'warning',
                    title: 'សូមជ្រើសរើសថ្នាក់'
                });
                return;
            }

            if (!data.room_name) {
                Swal.fire({
                    icon: 'warning',
                    title: 'សូមបញ្ចូលឈ្មោះបន្ទប់'
                });
                return;
            }

            button.disabled = true;

            try {
                if (config.mode === 'edit') {
                    await RoomAPI.update(config.roomId, data);
                } else {
                    await RoomAPI.create(data);
                }

                await Swal.fire({
                    icon: 'success',
                    title: 'ជោគជ័យ!',
                    text: config.mode === 'edit'
                        ? 'កែប្រែបន្ទប់បានជោគជ័យ'
                        : 'បង្កើតបន្ទប់បានជោគជ័យ',
                    timer: 1500,
                    showConfirmButton: false
                });

                window.location.href = config.indexUrl;

            } catch (error) {
                this.showError(error);
                button.disabled = false;
            }
        });
    },

    // =====================
    // LOAD SCHOOL CLASSES
    // =====================

    async loadSchoolClasses(selectedId = null) {
        const typeSelect = document.getElementById('class_type_id');
        const levelSelect = document.getElementById('classlevel_id');
        const classSelect = document.getElementById('schoolclass_id');

        const typeId = typeSelect.value;
        const levelId = levelSelect.value;

        if (!typeId || !levelId) {
            classSelect.innerHTML = `
                <option value="">សូមជ្រើសរើសប្រភេទ និងកម្រិតថ្នាក់ជាមុន</option>
            `;
            classSelect.disabled = true;
            return;
        }

        classSelect.disabled = true;
        classSelect.innerHTML = `
            <option value="">កំពុងទាញយកទិន្នន័យ...</option>
        `;

        try {
            const result = await RoomAPI.getSchoolClasses(typeId, levelId);
            const classes = result.data || [];

            classSelect.innerHTML = `
                <option value="">ជ្រើសរើសថ្នាក់</option>
            `;

            classes.forEach(item => {
                const option = document.createElement('option');

                option.value = item.schoolclass_id;
                option.textContent = item.class_name;

                if (
                    selectedId &&
                    Number(selectedId) === Number(item.schoolclass_id)
                ) {
                    option.selected = true;
                }

                classSelect.appendChild(option);
            });

            if (classes.length === 0) {
                classSelect.innerHTML = `
                    <option value="">មិនមានថ្នាក់នេះទេ</option>
                `;
            }

            classSelect.disabled = classes.length === 0;

        } catch (error) {
            console.error(error);

            classSelect.innerHTML = `
                <option value="">មិនអាចទាញយកថ្នាក់បានទេ</option>
            `;

            classSelect.disabled = true;
        }
    },

    // =====================
    // DELETE
    // =====================

    async deleteRoom(id) {
        const confirm = await Swal.fire({
            icon: 'warning',
            title: 'តើអ្នកចង់លុបបន្ទប់នេះមែនទេ?',
            text: 'ទិន្នន័យដែលបានលុបមិនអាចត្រឡប់វិញបានទេ!',
            showCancelButton: true,
            confirmButtonText: 'យល់ព្រម លុប',
            cancelButtonText: 'បោះបង់',
            confirmButtonColor: '#dc3545'
        });

        if (!confirm.isConfirmed) return;

        try {
            await RoomAPI.delete(id);

            await Swal.fire({
                icon: 'success',
                title: 'បានលុបជោគជ័យ',
                timer: 1200,
                showConfirmButton: false
            });

            this.initIndexReload();

        } catch (error) {
            this.showError(error);
        }
    },

    initIndexReload() {
        const search = document.getElementById('roomSearch');
        const typeFilter = document.getElementById('filterClassType');
        const levelFilter = document.getElementById('filterClassLevel');

        this.loadRooms({
            search: search.value,
            class_type_id: typeFilter.value,
            classlevel_id: levelFilter.value
        });
    }
};
