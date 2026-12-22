
$(document).ready(function () {
    /*
    |--------------------------------------------------------------------------
    | ELEMENTS
    |--------------------------------------------------------------------------
    */

    const roomForm = $("#roomForm");
    const roomAlert = $("#roomAlert");
    const roomNameList = $("#roomNameList");

    let schoolClassRequest = null;

    /*
    |--------------------------------------------------------------------------
    | ALERT
    |--------------------------------------------------------------------------
    */

    function showRoomAlert(type, message) {
        if (!roomAlert.length) return;

        roomAlert
            .removeClass(
                "d-none alert-success alert-danger alert-warning alert-info"
            )
            .addClass("alert-" + type)
            .text(message);

        $("html, body").animate(
            {
                scrollTop: roomAlert.offset().top - 100,
            },
            300
        );
    }

    function clearRoomAlert() {
        roomAlert
            .addClass("d-none")
            .removeClass(
                "alert-success alert-danger alert-warning alert-info"
            )
            .text("");
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    function clearValidationErrors() {
        $("[data-error]").text("");
        $(".is-invalid").removeClass("is-invalid");
    }

    function showValidationErrors(errors) {
        clearValidationErrors();

        $.each(errors, function (field, messages) {
            const message = Array.isArray(messages)
                ? messages[0]
                : messages;

            if (
                field === "room_names" ||
                field.startsWith("room_names.")
            ) {
                $('[data-error="room_names"]').text(message);
                return;
            }

            const input = $('[name="' + field + '"]');

            input.addClass("is-invalid");

            $('[data-error="' + field + '"]').text(message);
        });
    }

    function getErrorMessage(xhr) {
        if (xhr.responseJSON?.errors) {
            const errors = xhr.responseJSON.errors;
            const firstField = Object.keys(errors)[0];

            if (firstField && errors[firstField]?.length) {
                return errors[firstField][0];
            }
        }

        return (
            xhr.responseJSON?.message ||
            "មានបញ្ហាក្នុងការដំណើរការ។ សូមព្យាយាមម្តងទៀត។"
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HTML ESCAPE
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {
        return $("<div>")
            .text(value ?? "")
            .html();
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE REMOVE BUTTONS
    |--------------------------------------------------------------------------
    */

    function updateRemoveButtons() {
        const rows = roomNameList.find(".room-input-row");

        rows.each(function () {
            const button = $(this).find(
                ".btn-remove-room, .btnRemoveRoom"
            );

            const hasStudents =
                String(button.attr("data-has-students")) === "1";

            button.prop(
                "disabled",
                rows.length <= 1 || hasStudents
            );
        });
    }

    /*
    |--------------------------------------------------------------------------
    | ADD ROOM INPUT
    |--------------------------------------------------------------------------
    */

    function addRoomInput() {
        if (!roomNameList.length) return;

        const row = `
            <div class="room-input-row d-flex gap-2 mb-2 align-items-center">

                <input
                    type="hidden"
                    name="room_ids[]"
                    value=""
                >

                <input
                    type="text"
                    name="room_names[]"
                    class="form-control room-name-input"
                    placeholder="បញ្ចូលឈ្មោះបន្ទប់"
                    required
                >

                <button
                    type="button"
                    class="btn btn-danger btn-remove-room"
                    data-has-students="0"
                    title="លុបបន្ទប់"
                >
                    <i class="bi bi-trash"></i>
                </button>

            </div>
        `;

        roomNameList.append(row);

        updateRemoveButtons();
    }

    $(document).on("click", "#btnAddRoom", function () {
        clearRoomAlert();
        addRoomInput();
    });

    /*
    |--------------------------------------------------------------------------
    | REMOVE ROOM INPUT
    |--------------------------------------------------------------------------
    */

    $(document).on(
        "click",
        ".btn-remove-room, .btnRemoveRoom",
        function () {
            const button = $(this);

            if (button.prop("disabled")) return;

            const hasStudents =
                String(button.attr("data-has-students")) === "1";

            if (hasStudents) {
                showRoomAlert(
                    "warning",
                    "បន្ទប់នេះមានសិស្ស មិនអាចលុបបានទេ។ សូមផ្ទេរសិស្សចេញពីបន្ទប់នេះជាមុនសិន។"
                );

                return;
            }

            if (roomNameList.find(".room-input-row").length <= 1) {
                return;
            }

            button.closest(".room-input-row").remove();

            clearRoomAlert();

            updateRemoveButtons();
        }
    );

    /*
    |--------------------------------------------------------------------------
    | SELECTED CLASS TYPE AND LEVEL
    |--------------------------------------------------------------------------
    */

    function getSelectedClassType() {
        return $("#class_type_id").val() || "";
    }

    function getSelectedClassLevel() {
        return $("#classlevel_id").val() || "";
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX: LOAD ROOMS
    |--------------------------------------------------------------------------
    */

    function loadRooms() {
        const tableBody = $("#roomTableBody");

        if (!tableBody.length) return;

        const classTypeId = $("#classTypeFilter").val();
        const classLevelId = $("#classLevelFilter").val();

        tableBody.html(`
            <tr>
                <td colspan="4" class="text-center py-4">
                    <div class="spinner-border spinner-border-sm"></div>
                    Loading...
                </td>
            </tr>
        `);

        getRooms({
            class_type_id: classTypeId,
            classlevel_id: classLevelId
        })
            .done(function (response) {
                if (!response.success) {
                    tableBody.html(`
                        <tr>
                            <td colspan="4" class="text-center text-danger">
                                មិនអាចទាញយកទិន្នន័យបានទេ។
                            </td>
                        </tr>
                    `);

                    return;
                }

                renderRooms(response.data || []);
            })
            .fail(function (xhr) {
                tableBody.html(`
                    <tr>
                        <td colspan="4" class="text-center text-danger">
                            ${escapeHtml(getErrorMessage(xhr))}
                        </td>
                    </tr>
                `);
            });
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX: RENDER ROOMS
    |--------------------------------------------------------------------------
    */

    function renderRooms(rooms) {
        const tableBody = $("#roomTableBody");

        tableBody.empty();

        if (!rooms.length) {
            tableBody.html(`
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        មិនមានទិន្នន័យបន្ទប់ទេ។
                    </td>
                </tr>
            `);

            return;
        }

        const groupedRooms = {};

        $.each(rooms, function (_, room) {
            const schoolClassId = room.schoolclass_id;

            if (!groupedRooms[schoolClassId]) {
                groupedRooms[schoolClassId] = {
                    schoolClass: room.school_class || {},
                    rooms: []
                };
            }

            groupedRooms[schoolClassId].rooms.push(room);
        });

        let index = 1;

        $.each(groupedRooms, function (_, group) {
            const schoolClassName =
                group.schoolClass.class_name || "-";

            const roomNames = group.rooms
                .map(function (room) {
                    return escapeHtml(room.room_name);
                })
                .join(", ");

            const firstRoomId = group.rooms[0].room_id;

            const row = `
                <tr>
                    <td class="text-center">${index++}</td>

                    <td>${escapeHtml(schoolClassName)}</td>

                    <td class="room-names">${roomNames}</td>

                    <td class="text-center">
                        <a
                            href="/rooms/${firstRoomId}/edit"
                            class="btn btn-sm btn-warning"
                            title="កែប្រែបន្ទប់"
                        >
                            <i class="bi bi-pencil-square"></i>
                            Edit
                        </a>
                    </td>
                </tr>
            `;

            tableBody.append(row);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX: FILTER CHANGE
    |--------------------------------------------------------------------------
    */

    $(document).on(
        "change",
        "#classTypeFilter, #classLevelFilter",
        function () {
            loadRooms();
        }
    );

    /*
    |--------------------------------------------------------------------------
    | CREATE: LOAD SCHOOL CLASSES
    |--------------------------------------------------------------------------
    */

    function loadSchoolClasses(selectedId = "") {
        const schoolClassSelect = $("#schoolclass_id");

        if (!schoolClassSelect.length) return;

        const classTypeId = getSelectedClassType();
        const classLevelId = getSelectedClassLevel();

        // Cancel previous request.
        if (schoolClassRequest) {
            schoolClassRequest.abort();
            schoolClassRequest = null;
        }

        if (!classTypeId || !classLevelId) {
            schoolClassSelect.html(`
                <option value="">
                    សូមជ្រើសរើសប្រភេទ និងកម្រិតថ្នាក់
                </option>
            `);

            schoolClassSelect.prop("disabled", false);

            return;
        }

        schoolClassSelect.prop("disabled", true);

        schoolClassSelect.html(`
            <option value="">កំពុងទាញយកទិន្នន័យ...</option>
        `);

        const currentRequest = getRoomSchoolClasses({
            class_type_id: classTypeId,
            classlevel_id: classLevelId
        });

        schoolClassRequest = currentRequest;

        currentRequest
            .done(function (response) {
                // Ignore old response.
                if (schoolClassRequest !== currentRequest) return;

                schoolClassSelect.empty();

                if (
                    !response ||
                    response.success !== true ||
                    !Array.isArray(response.data) ||
                    response.data.length === 0
                ) {
                    schoolClassSelect.html(`
                        <option value="">មិនមានថ្នាក់រៀនទេ</option>
                    `);

                    return;
                }

                schoolClassSelect.append(
                    $("<option>", {
                        value: "",
                        text: "ជ្រើសរើសថ្នាក់រៀន"
                    })
                );

                let selectedExists = false;

                $.each(response.data, function (_, item) {
                    const schoolClassId = item.schoolclass_id;

                    const option = $("<option>", {
                        value: schoolClassId,
                        text: item.class_name || "គ្មានឈ្មោះថ្នាក់"
                    });

                    if (
                        String(schoolClassId) === String(selectedId)
                    ) {
                        option.prop("selected", true);
                        selectedExists = true;
                    }

                    schoolClassSelect.append(option);
                });

                if (selectedExists) {
                    schoolClassSelect.val(String(selectedId));
                } else {
                    schoolClassSelect.prop("selectedIndex", 1);
                }
            })
            .fail(function (xhr, status) {
                if (status === "abort") return;

                if (schoolClassRequest !== currentRequest) return;

                schoolClassSelect.html(`
                    <option value="">
                        មិនអាចទាញយកថ្នាក់រៀនបានទេ
                    </option>
                `);

                console.error(
                    "Load School Classes Error:",
                    xhr.responseJSON || xhr.responseText
                );
            })
            .always(function () {
                if (schoolClassRequest !== currentRequest) return;

                schoolClassSelect.prop("disabled", false);

                schoolClassRequest = null;
            });
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE: CLASS TYPE / LEVEL CHANGE
    |--------------------------------------------------------------------------
    */

    $(document).on(
        "change",
        "#class_type_id, #classlevel_id",
        function () {
            clearRoomAlert();
            clearValidationErrors();

            loadSchoolClasses();
        }
    );

    /*
    |--------------------------------------------------------------------------
    | FORM SUBMIT: CREATE AND EDIT
    |--------------------------------------------------------------------------
    */

    roomForm.on("submit", function (e) {
        e.preventDefault();

        clearRoomAlert();
        clearValidationErrors();

        const mode = roomForm.data("mode");

        if (mode !== "create" && mode !== "edit") {
            return;
        }

        // Validate required fields.
        if (!roomForm[0].checkValidity()) {
            roomForm[0].reportValidity();
            return;
        }

        const formData = new FormData(roomForm[0]);

        let button;
        let request;

        if (mode === "create") {
            button = $("#btnSaveRoom");

            if (!button.length) {
                button = roomForm.find('[type="submit"]');
            }

            request = storeRoom(formData);
        } else {
            button = $("#btnUpdateRoom");

            const roomId = roomForm.data("room-id");

            if (!roomId) {
                showRoomAlert(
                    "danger",
                    "មិនមានលេខសម្គាល់បន្ទប់ទេ។"
                );

                return;
            }

            request = updateRoom(roomId, formData);
        }

        if (button.prop("disabled")) return;

        button.prop("disabled", true);

        request
            .done(function (response) {
                if (response.success) {
                    Swal.fire({
                        icon: "success",
                        title: "ជោគជ័យ",
                        text: response.message ||
                            (
                                mode === "create"
                                    ? "បង្កើតបន្ទប់បានជោគជ័យ។"
                                    : "កែប្រែបន្ទប់បានជោគជ័យ។"
                            ),
                        confirmButtonText: "OK"
                    }).then(function () {
                        window.location.href =
                            roomForm.data("index-url") || "/rooms";
                    });

                    return;
                }

                showRoomAlert(
                    "danger",
                    response.message || "មានបញ្ហាក្នុងការរក្សាទុកទិន្នន័យ។"
                );
            })
            .fail(function (xhr) {
                if (
                    xhr.status === 422 &&
                    xhr.responseJSON?.errors
                ) {
                    showValidationErrors(xhr.responseJSON.errors);
                }

                showRoomAlert("danger", getErrorMessage(xhr));
            })
            .always(function () {
                button.prop("disabled", false);
            });
    });

    /*
    |--------------------------------------------------------------------------
    | CREATE: SAVE BUTTON
    |--------------------------------------------------------------------------
    */

    $(document).on("click", "#btnSaveRoom", function (e) {
        e.preventDefault();

        if (roomForm.data("mode") !== "create") return;

        roomForm.trigger("submit");
    });

    /*
    |--------------------------------------------------------------------------
    | EDIT: UPDATE BUTTON
    |--------------------------------------------------------------------------
    */

    $(document).on("click", "#btnUpdateRoom", function (e) {
        e.preventDefault();

        if (roomForm.data("mode") !== "edit") return;

        roomForm.trigger("submit");
    });

    /*
    |--------------------------------------------------------------------------
    | DELETE ROOM
    |--------------------------------------------------------------------------
    */

    $(document).on("click", ".btnDeleteRoom", function () {
        const button = $(this);

        if (button.prop("disabled")) return;

        const roomId = button.data("id");

        if (!roomId) return;

        Swal.fire({
            icon: "warning",
            title: "តើអ្នកប្រាកដថាចង់លុបបន្ទប់នេះមែនទេ?",
            text: "ទិន្នន័យដែលបានលុបមិនអាចយកមកវិញបានទេ។",
            showCancelButton: true,
            confirmButtonText: "លុប",
            cancelButtonText: "បោះបង់",
            confirmButtonColor: "#dc3545"
        }).then(function (result) {
            if (!result.isConfirmed) return;

            button.prop("disabled", true);

            deleteRoom(roomId)
                .done(function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: "success",
                            title: "ជោគជ័យ",
                            text: response.message || "លុបបន្ទប់បានជោគជ័យ។"
                        });

                        loadRooms();

                        return;
                    }

                    Swal.fire({
                        icon: "error",
                        title: "មិនអាចលុបបានទេ",
                        text: response.message ||
                            "មានបញ្ហាក្នុងការលុបបន្ទប់។"
                    });
                })
                .fail(function (xhr) {
                    Swal.fire({
                        icon: "error",
                        title: "មិនអាចលុបបានទេ",
                        text: getErrorMessage(xhr)
                    });
                })
                .always(function () {
                    button.prop("disabled", false);
                });
        });
    });

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    updateRemoveButtons();

    // INDEX
    if ($("#roomTableBody").length) {
        loadRooms();
    }

    // CREATE
    if (
        roomForm.length &&
        roomForm.data("mode") === "create"
    ) {
        const defaultSchoolClassId =
            $("#schoolclass_id").attr("data-default") ||
            $("#schoolclass_id").val() ||
            "";

        loadSchoolClasses(defaultSchoolClassId);
    }
});
