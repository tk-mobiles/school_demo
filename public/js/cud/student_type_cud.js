$(document).ready(function () {
    const indexUrl = window.STUDENT_TYPE_INDEX_URL || "/student-types";

    loadStudentTypes();

    // =====================
    // LOAD STUDENT TYPES
    // =====================
    function loadStudentTypes() {
        getStudentTypes()
            .done(function (response) {
                const rowsData = Array.isArray(response)
                    ? response
                    : (Array.isArray(response?.data) ? response.data : []);

                let rows = "";

                if (rowsData.length === 0) {
                    rows = `
                        <tr class="empty-row">
                            <td colspan="3" class="text-center text-muted">
                                No student types found
                            </td>
                        </tr>
                    `;
                } else {
                    rowsData.forEach(function (item, index) {
                        const safeName = escapeCategoryText(item.name);
                        const id = escapeCategoryText(item.student_type_id);

                        rows += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${safeName}</td>
                                <td>
                                    <button type="button"
                                            class="btn btn-sm btn-warning btn-edit-student-type"
                                            data-id="${id}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button type="button"
                                            class="btn btn-sm btn-danger btn-delete-student-type"
                                            data-id="${id}"
                                            data-name="${safeName}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                }

                $("#studentTypeTable").html(rows);
                applyStudentTypeSearch();
            })
            .fail(function () {
                $("#studentTypeTable").html(`
                    <tr class="empty-row">
                        <td colspan="3" class="text-center text-danger">
                            Failed to load student types
                        </td>
                    </tr>
                `);
            });
    }

    function applyStudentTypeSearch() {
        const value = ($("#searchStudentType").val() || "").toLowerCase();

        $("#studentTypeTable tr").each(function () {
            if ($(this).hasClass("empty-row")) {
                return;
            }
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    }

    // =====================
    // RESET FORM
    // =====================
    window.resetStudentTypeForm = function () {
        const form = $("#studentTypeForm")[0];
        if (form) {
            form.reset();
        }
        $("#student_type_id").val("");
        $("#studentTypeModalTitle").text("Add Student Type");
        $("#studentTypeErrors").addClass("d-none").text("");
    };

    // =====================
    // CREATE / UPDATE
    // =====================
    $("#studentTypeForm").on("submit", function (e) {
        e.preventDefault();

        const id = $("#student_type_id").val();
        const data = $(this).serialize();
        const button = $("#btnSaveStudentType");

        button.prop("disabled", true);
        button.html('<span class="spinner-border spinner-border-sm"></span> Saving...');

        $("#studentTypeErrors").addClass("d-none").text("");

        const request = id
            ? updateStudentType(id, data)
            : storeStudentType(data);

        request
            .done(function (response) {
                const modalEl = document.getElementById("studentTypeModal");
                if (modalEl) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                }

                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "success",
                    title: response.message || "Saved successfully",
                    timer: 1000,
                    showConfirmButton: false
                });

                setTimeout(function () {
                    window.location.assign(indexUrl);
                }, 1000);
            })
            .fail(function (xhr) {
                showStudentTypeErrors(xhr);
            })
            .always(function () {
                button.prop("disabled", false);
                button.html('<i class="bi bi-save"></i> Save');
            });
    });

    // =====================
    // SEARCH
    // =====================
    $("#searchStudentType").on("keyup", function () {
        applyStudentTypeSearch();
    });

    // =====================
    // EDIT (DELEGATED)
    // =====================
    $("#studentTypeTable").on("click", ".btn-edit-student-type", function () {
        const id = $(this).data("id");
        window.editStudentType(id);
    });

    window.editStudentType = function (id) {
        getStudentType(id)
            .done(function (response) {
                const item = response?.data ?? response;

                resetStudentTypeForm();

                $("#student_type_id").val(item.student_type_id ?? "");
                $("#student_type_name").val(item.name ?? "");

                $("#studentTypeModalTitle").text("Edit Student Type");

                const modalEl = document.getElementById("studentTypeModal");
                if (modalEl) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            })
            .fail(function (xhr) {
                Swal.fire({
                    title: "Error",
                    text: xhr.responseJSON?.message || "Failed to load student type.",
                    icon: "error"
                });
            });
    };

    // =====================
    // DELETE (DELEGATED)
    // =====================
    $("#studentTypeTable").on("click", ".btn-delete-student-type", function () {
        const id = $(this).data("id");
        const name = $(this).attr("data-name") || "";
        window.removeStudentType(id, name);
    });

    window.removeStudentType = function (id, name) {
        Swal.fire({
            title: "Are you sure?",
            text: "Delete student type: " + name + "?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Yes, Delete",
            cancelButtonText: "Cancel"
        }).then((result) => {
            if (result.isConfirmed) {
                deleteStudentType(id)
                    .done(function (response) {
                        Swal.fire({
                            toast: true,
                            position: "top-end",
                            icon: "success",
                            title: response.message || "Deleted successfully",
                            timer: 1500,
                            showConfirmButton: false
                        });

                        loadStudentTypes();
                    })
                    .fail(function (xhr) {
                        Swal.fire({
                            title: "Error",
                            text: xhr.responseJSON?.message || "Delete failed",
                            icon: "error"
                        });
                    });
            }
        });
    };

    // =====================
    // SHOW ERRORS
    // =====================
    function showStudentTypeErrors(xhr) {
        let message = "Something went wrong.";

        if (xhr.status === 422 && xhr.responseJSON?.errors) {
            message = Object.values(xhr.responseJSON.errors)
                .flat()
                .join("\n");
        } else if (xhr.responseJSON?.message) {
            message = xhr.responseJSON.message;
        }

        $("#studentTypeErrors")
            .css("white-space", "pre-line")
            .removeClass("d-none")
            .text(message);
    }

    // Escape text before inserting into HTML
    function escapeCategoryText(value) {
        return $("<div>").text(value ?? "").html();
    }
});
