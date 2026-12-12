const RoomCUD = {
    /*
    |--------------------------------------------------------------------------
    | INDEX PAGE
    |--------------------------------------------------------------------------
    */

    initIndex: function () {
        const self = this;

        self.loadIndexSchoolClasses();

        // Change class type
        $("#filterClassType").on("change", function () {
            self.loadIndexSchoolClasses();
        });

        // Change class level
        $("#filterClassLevel").on("change", function () {
            self.loadIndexSchoolClasses();
        });

        // Change school class
        $("#filterSchoolClass").on("change", function () {
            self.loadRooms();
        });

        // Search
        $("#roomSearch").on("keyup", function () {
            self.loadRooms();
        });
    },

    /*
    |--------------------------------------------------------------------------
    | LOAD SCHOOL CLASSES FOR INDEX FILTER
    |--------------------------------------------------------------------------
    */

    loadIndexSchoolClasses: function () {
        const self = this;

        const classTypeId = $("#filterClassType").val();
        const classLevelId = $("#filterClassLevel").val();

        const $schoolClass = $("#filterSchoolClass");

        $schoolClass.html('<option value="">កំពុងទាញយក...</option>');

        if (!classTypeId || !classLevelId) {
            $schoolClass.html('<option value="">គ្មានថ្នាក់ទី</option>');

            $("#roomTableBody").html(
                '<tr><td colspan="7" class="text-center py-4 text-muted">មិនមានថ្នាក់ទីទេ។</td></tr>',
            );

            return;
        }

        getRoomSchoolClasses(classTypeId, classLevelId)
            .done(function (response) {
                const classes = response.data || [];

                $schoolClass.empty();

                if (classes.length === 0) {
                    $schoolClass.append(
                        '<option value="">គ្មានថ្នាក់ទី</option>',
                    );

                    $("#roomTableBody").html(
                        '<tr><td colspan="7" class="text-center py-4 text-muted">មិនមានថ្នាក់ទីក្នុងលក្ខខណ្ឌនេះទេ។</td></tr>',
                    );

                    return;
                }

                let selectedId = "";

                // Find grade 1
                $.each(classes, function (index, item) {
                    if (self.isGradeOne(item.class_name)) {
                        selectedId = item.schoolclass_id;
                        return false;
                    }
                });

                // If grade 1 does not exist, select first class
                if (!selectedId) {
                    selectedId = classes[0].schoolclass_id;
                }

                $.each(classes, function (index, item) {
                    const selected =
                        String(item.schoolclass_id) === String(selectedId)
                            ? "selected"
                            : "";

                    $schoolClass.append(`
                        <option value="${self.escapeHTML(item.schoolclass_id)}" ${selected}>
                            ${self.escapeHTML(item.class_name)}
                        </option>
                    `);
                });

                self.loadRooms();
            })
            .fail(function (xhr) {
                $schoolClass.html(
                    '<option value="">មិនអាចទាញយកថ្នាក់ទីបានទេ</option>',
                );

                self.showError(xhr);
            });
    },

    /*
    |--------------------------------------------------------------------------
    | CHECK GRADE 1
    |--------------------------------------------------------------------------
    */

    isGradeOne: function (className) {
        const name = String(className || "")
            .replace(/\s+/g, "")
            .toLowerCase();

        return ["ថ្នាក់ទី១", "ថ្នាក់ទី1", "grade1", "1"].includes(name);
    },

    /*
    |--------------------------------------------------------------------------
    | LOAD ROOMS
    |--------------------------------------------------------------------------
    */

    loadRooms: function () {
        const classTypeId = $("#filterClassType").val();
        const classLevelId = $("#filterClassLevel").val();
        const schoolClassId = $("#filterSchoolClass").val();
        const search = $("#roomSearch").val();

        if (!schoolClassId) {
            $("#roomTableBody").html(
                '<tr><td colspan="7" class="text-center py-4 text-muted">សូមជ្រើសរើសថ្នាក់ទី។</td></tr>',
            );

            return;
        }

        $("#roomTableBody").html(
            '<tr><td colspan="7" class="text-center py-4 text-muted">កំពុងទាញយកទិន្នន័យ...</td></tr>',
        );

        getRooms({
            class_type_id: classTypeId,
            classlevel_id: classLevelId,
            schoolclass_id: schoolClassId,
            search: search,
        })
            .done(function (response) {
                const rooms = response.data || [];

                RoomCUD.renderRooms(rooms);
            })
            .fail(function (xhr) {
                $("#roomTableBody").html(
                    '<tr><td colspan="7" class="text-center text-danger py-4">មានបញ្ហាក្នុងការទាញយកទិន្នន័យ។</td></tr>',
                );

                RoomCUD.showError(xhr);
            });
    },

    /*
    |--------------------------------------------------------------------------
    | RENDER ROOM TABLE
    |--------------------------------------------------------------------------
    */

    renderRooms: function (rooms) {
        const $tbody = $("#roomTableBody");

        $tbody.empty();

        if (!rooms.length) {
            $tbody.html(`
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        មិនមានទិន្នន័យបន្ទប់ទេ។
                    </td>
                </tr>
            `);

            return;
        }

        $.each(rooms, function (index, room) {
            const schoolClass = room.school_class || {};
            const classType = schoolClass.class_type || {};
            const classLevel = schoolClass.class_level || {};

            const statusBadge = room.status
                ? '<span class="badge bg-success">សកម្ម</span>'
                : '<span class="badge bg-secondary">អសកម្ម</span>';

            const row = `
                <tr>
                    <td>${index + 1}</td>

                    <td class="fw-semibold">
                        ${RoomCUD.escapeHTML(room.room_name)}
                    </td>

                    <td>
                        ${RoomCUD.escapeHTML(classType.name || "-")}
                    </td>

                    <td>
                        ${RoomCUD.escapeHTML(
                            classLevel.level_name_kh ||
                                classLevel.level_name ||
                                "-",
                        )}
                    </td>

                    <td>
                        ${RoomCUD.escapeHTML(schoolClass.class_name || "-")}
                    </td>

                    <td>${statusBadge}</td>

                    <td class="text-center">
                        <a
                            href="/rooms/${room.room_id}/edit"
                            class="btn btn-sm btn-warning"
                            title="កែប្រែ"
                        >
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        <button
                            type="button"
                            class="btn btn-sm btn-danger btn-delete-room"
                            data-id="${room.room_id}"
                            data-name="${RoomCUD.escapeHTML(room.room_name)}"
                            title="លុប"
                        >
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            $tbody.append(row);
        });
    },

    /*
    |--------------------------------------------------------------------------
    | DELETE ROOM
    |--------------------------------------------------------------------------
    */

    initDelete: function () {
        $(document).on("click", ".btn-delete-room", function () {
            const id = $(this).data("id");
            const name = $(this).data("name");

            RoomCUD.deleteRoom(id, name);
        });
    },

    deleteRoom: function (id, name) {
        Swal.fire({
            title: "តើអ្នកប្រាកដទេ?",
            text: `តើអ្នកចង់លុបបន្ទប់ ${name} មែនទេ?`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "យល់ព្រម លុប",
            cancelButtonText: "បោះបង់",
            confirmButtonColor: "#dc3545",
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            deleteRoom(id)
                .done(function (response) {
                    Swal.fire({
                        icon: "success",
                        title: "ជោគជ័យ",
                        text: response.message || "លុបបន្ទប់បានជោគជ័យ។",
                        timer: 1500,
                        showConfirmButton: false,
                    });

                    RoomCUD.loadRooms();
                })
                .fail(function (xhr) {
                    RoomCUD.showError(xhr);
                });
        });
    },

    /*
    |--------------------------------------------------------------------------
    | CREATE / EDIT FORM
    |--------------------------------------------------------------------------
    */

    initForm: function () {
        const self = this;
        const $form = $("#roomForm");

        if (!$form.length) {
            return;
        }

        const mode = $form.data("mode");

        if (mode === "edit") {
            const classTypeId = $form.data("class-type-id");
            const classLevelId = $form.data("classlevel-id");
            const schoolClassId = $form.data("schoolclass-id");

            $("#class_type_id").val(classTypeId);
            $("#classlevel_id").val(classLevelId);

            self.loadSchoolClasses(schoolClassId);
        }

        $("#class_type_id, #classlevel_id").on("change", function () {
            self.loadSchoolClasses();
        });

        $form.on("submit", function (e) {
            e.preventDefault();

            self.submitForm($form);
        });
    },

    /*
    |--------------------------------------------------------------------------
    | LOAD SCHOOL CLASSES FOR FORM
    |--------------------------------------------------------------------------
    */

    loadSchoolClasses: function (selectedId = null) {
        const classTypeId = $("#class_type_id").val();
        const classLevelId = $("#classlevel_id").val();

        const $schoolClass = $("#schoolclass_id");

        $schoolClass.html('<option value="">កំពុងទាញយក...</option>');

        if (!classTypeId || !classLevelId) {
            $schoolClass.html(
                '<option value="">សូមជ្រើសរើសប្រភេទ និងកម្រិតថ្នាក់</option>',
            );

            return;
        }

        getRoomSchoolClasses(classTypeId, classLevelId)
            .done(function (response) {
                const classes = response.data || [];

                $schoolClass.empty();

                if (!classes.length) {
                    $schoolClass.html(
                        '<option value="">មិនមានថ្នាក់រៀនទេ</option>',
                    );

                    return;
                }

                $.each(classes, function (index, item) {
                    const selected =
                        String(item.schoolclass_id) === String(selectedId)
                            ? "selected"
                            : "";

                    $schoolClass.append(`
                        <option value="${RoomCUD.escapeHTML(item.schoolclass_id)}" ${selected}>
                            ${RoomCUD.escapeHTML(item.class_name)}
                        </option>
                    `);
                });
            })
            .fail(function (xhr) {
                $schoolClass.html(
                    '<option value="">មិនអាចទាញយកថ្នាក់រៀនបានទេ</option>',
                );

                RoomCUD.showError(xhr);
            });
    },

    /*
    |--------------------------------------------------------------------------
    | SUBMIT FORM
    |--------------------------------------------------------------------------
    */

    submitForm: function ($form) {
        const mode = $form.data("mode");
        const roomId = $form.data("room-id");
        const indexUrl = $form.data("index-url");

        const formData = new FormData($form[0]);

        const $submitButton = $form.find('[type="submit"]');

        $submitButton.prop("disabled", true);

        let request;

        if (mode === "edit") {
            request = updateRoom(roomId, formData);
        } else {
            request = createRoom(formData);
        }

        request
            .done(function (response) {
                Swal.fire({
                    icon: "success",
                    title: "ជោគជ័យ",
                    text: response.message || "រក្សាទុកទិន្នន័យបានជោគជ័យ។",
                    timer: 1500,
                    showConfirmButton: false,
                }).then(function () {
                    window.location.href = indexUrl;
                });
            })
            .fail(function (xhr) {
                RoomCUD.showError(xhr);
            })
            .always(function () {
                $submitButton.prop("disabled", false);
            });
    },

    /*
    |--------------------------------------------------------------------------
    | ESCAPE HTML
    |--------------------------------------------------------------------------
    */

    escapeHTML: function (value) {
        return String(value ?? "").replace(/[&<>"']/g, function (char) {
            const entities = {
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;",
            };

            return entities[char];
        });
    },

    /*
    |--------------------------------------------------------------------------
    | SHOW ERROR
    |--------------------------------------------------------------------------
    */

    showError: function (xhr) {
        let message = "មានបញ្ហាក្នុងការដំណើរការ។";

        if (xhr.responseJSON) {
            if (xhr.responseJSON.errors) {
                message = Object.values(xhr.responseJSON.errors)
                    .flat()
                    .join("\n");
            } else if (xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
        }

        Swal.fire({
            icon: "error",
            title: "បរាជ័យ",
            text: message,
        });
    },
};

// Initialize delete event
$(document).ready(function () {
    RoomCUD.initDelete();
});
