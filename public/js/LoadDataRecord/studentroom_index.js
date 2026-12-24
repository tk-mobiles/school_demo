$(document).ready(function () {
    const page = $("#studentRoomPage");

    if (!page.length) return;

    const filterForm = $("#studentRoomFilterForm");
    const searchInput = $("#studentRoomSearch");
    const yearSelect = $("#studentRoomYear");
    const schoolClassSelect = $("#studentRoomSchoolClass");
    const roomSelect = $("#studentRoomRoom");
    const tableBody = $("#studentRoomTableBody");
    const pagination = $("#studentRoomPagination");
    const totalLabel = $("#studentRoomTotal");
    const classTypeInput = $("#studentRoomClassType");

    let currentClassType = page.data("class-type") || "KH";
    let currentPage = 1;
    let searchTimer = null;

    let activeRequest = null;
    let defaultsRequest = null;
    let schoolClassRequest = null;
    let roomRequest = null;

    // Default values from Blade
    let defaultYear = String(page.attr("data-default-year") || "");
    let defaultClass = String(page.attr("data-default-class") || "");
    let defaultRoom = String(page.attr("data-default-room") || "");

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {
        return $("<div>")
            .text(value == null ? "" : String(value))
            .html();
    }

    function showLoading() {
        tableBody.html(`
            <tr>
                <td colspan="4" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div class="text-muted mt-2">កំពុងទាញយកទិន្នន័យ...</div>
                </td>
            </tr>
        `);
    }

    function showEmpty() {
        tableBody.html(`
            <tr>
                <td colspan="4" class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size:42px;"></i>
                    <p class="text-muted mt-2 mb-0">មិនមានទិន្នន័យទេ</p>
                </td>
            </tr>
        `);
    }

    function showError(xhr) {
        let message = "មិនអាចទាញយកទិន្នន័យបានទេ។ សូមព្យាយាមម្ដងទៀត។";

        if (xhr.responseJSON && xhr.responseJSON.message) {
            message = xhr.responseJSON.message;
        }

        tableBody.html(`
            <tr>
                <td colspan="4" class="text-center text-danger py-5">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    ${escapeHtml(message)}
                </td>
            </tr>
        `);
    }

    function abortRequest(request) {
        if (request && request.readyState !== 4) {
            request.abort();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER DATA
    |--------------------------------------------------------------------------
    */

    function getFilterData(pageNumber = 1) {
        return {
            class_type: currentClassType,
            search: searchInput.val().trim(),
            academic_year_id: yearSelect.val() || "",
            schoolclass_id: schoolClassSelect.val() || "",
            room_id: roomSelect.val() || "",
            page: pageNumber,
        };
    }

    /*
    |--------------------------------------------------------------------------
    | RENDER TABLE
    |--------------------------------------------------------------------------
    */

    function renderRows(rows, from = 1) {
        if (!rows || rows.length === 0) {
            showEmpty();
            return;
        }

        let html = "";

        $.each(rows, function (index, item) {
            const student = item.student_class?.student || {};

            const studentCode = student.student_code || "-";
            const studentName = student.name_kh || "-";
            const id = Number(item.student_room_id);

            html += `
                <tr>
                    <td class="text-center text-muted">
                        ${from + index}
                    </td>

                    <td>
                        <span class="student-code">
                            ${escapeHtml(studentCode)}
                        </span>
                    </td>

                    <td class="fw-semibold">
                        ${escapeHtml(studentName)}
                    </td>

                    <td class="text-center">
                        <a href="/student-room/${id}/edit"
                           class="btn btn-sm btn-outline-primary action-btn"
                           title="កែប្រែ">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        <button type="button"
                                class="btn btn-sm btn-outline-danger action-btn js-delete-student-room"
                                data-id="${id}"
                                title="លុប">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        tableBody.html(html);
    }

    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

    function renderPagination(response) {
        const current = Number(response.current_page || 1);
        const last = Number(response.last_page || 1);

        if (last <= 1) {
            pagination.empty();
            return;
        }

        let html = `
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    បង្ហាញ ${response.from || 0} ដល់ ${response.to || 0}
                    នៃ ${response.total || 0} នាក់
                </small>

                <nav aria-label="Student room pagination">
                    <ul class="pagination pagination-sm mb-0">
        `;

        html += `
            <li class="page-item ${current <= 1 ? "disabled" : ""}">
                <button class="page-link"
                        type="button"
                        data-page="${current - 1}">
                    <i class="bi bi-chevron-left"></i>
                </button>
            </li>
        `;

        for (let i = 1; i <= last; i++) {
            if (
                i === 1 ||
                i === last ||
                (i >= current - 2 && i <= current + 2)
            ) {
                html += `
                    <li class="page-item ${i === current ? "active" : ""}">
                        <button class="page-link"
                                type="button"
                                data-page="${i}">
                            ${i}
                        </button>
                    </li>
                `;
            } else if (i === current - 3 || i === current + 3) {
                html += `
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                `;
            }
        }

        html += `
            <li class="page-item ${current >= last ? "disabled" : ""}">
                <button class="page-link"
                        type="button"
                        data-page="${current + 1}">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </li>
                    </ul>
                </nav>
            </div>
        `;

        pagination.html(html);
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD STUDENT ROOMS
    |--------------------------------------------------------------------------
    */

    function loadStudentRooms(pageNumber = 1) {
        currentPage = pageNumber;

        abortRequest(activeRequest);

        showLoading();

        const requestClassType = currentClassType;

        activeRequest = getStudentRooms(getFilterData(pageNumber))
            .done(function (response) {
                // Ignore old response after changing KH / AR
                if (requestClassType !== currentClassType) {
                    return;
                }

                renderRows(response.data || [], response.from || 1);

                totalLabel.html(`
                    <i class="bi bi-people-fill me-1"></i>
                    សរុប ${Number(response.total || 0).toLocaleString()} នាក់
                `);

                renderPagination(response);
            })
            .fail(function (xhr, status) {
                if (status === "abort") return;

                if (requestClassType !== currentClassType) {
                    return;
                }

                showError(xhr);
            });
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD SCHOOL CLASSES
    |--------------------------------------------------------------------------
    */

    function loadSchoolClasses(selectedId = "") {
        abortRequest(schoolClassRequest);
        abortRequest(roomRequest);

        schoolClassSelect.html('<option value=""></option>');
        roomSelect.html('<option value=""></option>');

        const requestClassType = currentClassType;

        schoolClassRequest = getStudentRoomSchoolClasses(requestClassType);

        return schoolClassRequest.done(function (classes) {
            if (requestClassType !== currentClassType) {
                return;
            }

            $.each(classes, function (_, item) {
                const selected =
                    String(item.schoolclass_id) === String(selectedId)
                        ? "selected"
                        : "";

                schoolClassSelect.append(`
                    <option value="${item.schoolclass_id}" ${selected}>
                        ${escapeHtml(item.class_name)}
                    </option>
                `);
            });

            schoolClassSelect.val(selectedId ? String(selectedId) : "");
        });
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD ROOMS
    |--------------------------------------------------------------------------
    */

    function loadRooms(selectedId = "") {
        abortRequest(roomRequest);

        const schoolClassId = schoolClassSelect.val() || "";

        roomSelect.html('<option value=""></option>');

        const requestClassType = currentClassType;

        roomRequest = getStudentRoomRooms(schoolClassId, requestClassType);

        return roomRequest.done(function (rooms) {
            if (requestClassType !== currentClassType) {
                return;
            }

            $.each(rooms, function (_, item) {
                const selected =
                    String(item.room_id) === String(selectedId)
                        ? "selected"
                        : "";

                roomSelect.append(`
                    <option value="${item.room_id}" ${selected}>
                        ${escapeHtml(item.room_name)}
                    </option>
                `);
            });

            roomSelect.val(selectedId ? String(selectedId) : "");
        });
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE CLASS TYPE BUTTONS
    |--------------------------------------------------------------------------
    */

    function updateClassTypeButtons() {
        $(".student-room-class-type").each(function () {
            const buttonType = $(this).data("class-type");
            const isActive = buttonType === currentClassType;

            $(this)
                .toggleClass("active", isActive)
                .attr("aria-pressed", isActive ? "true" : "false");
        });

        classTypeInput.val(currentClassType);
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD DEFAULTS BY CLASS TYPE
    |--------------------------------------------------------------------------
    */

    function loadClassTypeDefaults(type) {
        abortRequest(defaultsRequest);
        abortRequest(activeRequest);
        abortRequest(schoolClassRequest);
        abortRequest(roomRequest);

        currentClassType = type;
        currentPage = 1;

        updateClassTypeButtons();

        showLoading();
        pagination.empty();

        defaultsRequest = getStudentRoomDefaults(type);

        defaultsRequest
            .done(function (response) {
                // Ignore old defaults response
                if (type !== currentClassType) {
                    return;
                }

                if (!response.success || !response.defaults) {
                    showError({
                        responseJSON: {
                            message:
                                "មិនអាចរក Default របស់ប្រភេទថ្នាក់នេះបានទេ។",
                        },
                    });

                    return;
                }

                const defaults = response.defaults;

                // Update default values
                defaultYear = String(defaults.academic_year_id || "");
                defaultClass = String(defaults.schoolclass_id || "");
                defaultRoom = String(defaults.room_id || "");

                // Set default academic year
                yearSelect.val(defaultYear);

                // Load school classes using the new default class
                loadSchoolClasses(defaultClass)
                    .done(function () {
                        if (type !== currentClassType) {
                            return;
                        }

                        // Load rooms using the new default room
                        loadRooms(defaultRoom)
                            .done(function () {
                                if (type !== currentClassType) {
                                    return;
                                }

                                // Load table without page reload
                                loadStudentRooms(1);
                            })
                            .fail(function (xhr, status) {
                                if (status === "abort") return;

                                showError(xhr);
                            });
                    })
                    .fail(function (xhr, status) {
                        if (status === "abort") return;

                        showError(xhr);
                    });
            })
            .fail(function (xhr, status) {
                if (status === "abort") return;

                if (type !== currentClassType) {
                    return;
                }

                showError(xhr);
            });
    }

    /*
    |--------------------------------------------------------------------------
    | CLASS TYPE BUTTONS
    |--------------------------------------------------------------------------
    */

    $(".student-room-class-type").on("click", function (event) {
        event.preventDefault();

        const type = String($(this).data("class-type") || "");

        if (!type || type === currentClassType) {
            return;
        }

        if (type !== "KH" && type !== "AR") {
            return;
        }

        loadClassTypeDefaults(type);
    });

    /*
    |--------------------------------------------------------------------------
    | AUTO SEARCH
    |--------------------------------------------------------------------------
    */

    searchInput.on("input", function () {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            loadStudentRooms(1);
        }, 400);
    });

    /*
    |--------------------------------------------------------------------------
    | AUTO FILTER
    |--------------------------------------------------------------------------
    */

    yearSelect.on("change", function () {
        loadStudentRooms(1);
    });

    schoolClassSelect.on("change", function () {
        loadRooms("").always(function () {
            loadStudentRooms(1);
        });
    });

    roomSelect.on("change", function () {
        loadStudentRooms(1);
    });

    /*
    |--------------------------------------------------------------------------
    | PAGINATION CLICK
    |--------------------------------------------------------------------------
    */

    pagination.on("click", ".page-link[data-page]", function () {
        const pageNumber = Number($(this).data("page"));

        if (pageNumber > 0) {
            loadStudentRooms(pageNumber);
        }
    });

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    tableBody.on("click", ".js-delete-student-room", function () {
        const id = $(this).data("id");

        function confirmDelete() {
            deleteStudentRoom(id)
                .done(function (response) {
                    if (typeof Swal !== "undefined") {
                        Swal.fire({
                            icon: "success",
                            title: "ជោគជ័យ",
                            text: response.message || "លុបទិន្នន័យបានជោគជ័យ។",
                            timer: 1500,
                            showConfirmButton: false,
                        });
                    }

                    loadStudentRooms(currentPage);
                })
                .fail(function (xhr) {
                    let message = "មិនអាចលុបទិន្នន័យបានទេ។";

                    if (xhr.responseJSON?.message) {
                        message = xhr.responseJSON.message;
                    }

                    if (typeof Swal !== "undefined") {
                        Swal.fire("បរាជ័យ", message, "error");
                    } else {
                        alert(message);
                    }
                });
        }

        if (typeof Swal !== "undefined") {
            Swal.fire({
                title: "តើអ្នកចង់លុបមែនទេ?",
                text: "ទិន្នន័យនេះនឹងត្រូវលុបចេញ។",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "យល់ព្រម លុប",
                cancelButtonText: "បោះបង់",
                confirmButtonColor: "#dc3545",
            }).then(function (result) {
                if (result.isConfirmed) {
                    confirmDelete();
                }
            });
        } else if (confirm("តើអ្នកចង់លុបទិន្នន័យនេះមែនទេ?")) {
            confirmDelete();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | FORM SUBMIT
    |--------------------------------------------------------------------------
    */

    filterForm.on("submit", function (event) {
        event.preventDefault();

        loadStudentRooms(1);
    });

    /*
    |--------------------------------------------------------------------------
    | INITIAL LOAD
    |--------------------------------------------------------------------------
    */

    updateClassTypeButtons();

    yearSelect.val(defaultYear);

    loadSchoolClasses(defaultClass)
        .done(function () {
            loadRooms(defaultRoom)
                .done(function () {
                    loadStudentRooms(1);
                })
                .fail(function (xhr, status) {
                    if (status === "abort") return;

                    showError(xhr);
                });
        })
        .fail(function (xhr, status) {
            if (status === "abort") return;

            showError(xhr);
        });
});
