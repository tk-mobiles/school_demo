$(document).ready(function () {

    // =====================
    // LOAD STUDENT TYPES
    // =====================
    window.loadStudentTypes = function () {

        getStudentTypes()
            .done(function (data) {

                const list = Array.isArray(data) ? data : (data.data || []);
                let rows = "";

                if (list.length === 0) {
                    rows = `
                        <tr class="empty-row">
                            <td colspan="3" class="text-center text-muted">
                                No student types found
                            </td>
                        </tr>
                    `;
                } else {

                    list.forEach(function (item, index) {
                        const id = item.student_type_id ?? item.id;
                        const safeName = escapeCategoryText(item.name);

                        rows += `
                            <tr class="data-row">
                                <td>${index + 1}</td>
                                <td>${safeName}</td>
                                <td>
                                    <button type="button"
                                            class="btn btn-sm btn-warning btn-edit-type"
                                            data-id="${escapeCategoryText(id)}"
                                            title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button type="button"
                                            class="btn btn-sm btn-danger btn-delete-type"
                                            data-id="${escapeCategoryText(id)}"
                                            data-name="${safeName}"
                                            title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                    });

                }

                $("#studentTypeTable").html(rows);
                applySearchFilter();

            })
            .fail(function (xhr) {
                const msg = xhr.responseJSON?.message || "Failed to load student types";
                $("#studentTypeTable").html(`
                    <tr class="empty-row">
                        <td colspan="3" class="text-center text-danger">
                            ${escapeCategoryText(msg)}
                        </td>
                    </tr>
                `);
            });

    };

    window.loadStudentTypes();


    // =====================
    // RESET FORM
    // =====================
    window.resetStudentTypeForm = function () {

        $("#studentTypeForm")[0].reset();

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

                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("studentTypeModal")
                ).hide();

                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "success",
                    title: response.message || "Saved successfully",
                    timer: 1500,
                    showConfirmButton: false
                });

                window.loadStudentTypes();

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
    function applySearchFilter() {
        const value = ($("#searchStudentType").val() || "").toLowerCase().trim();

        $("#studentTypeTable tr.data-row").each(function () {
            const match = $(this).text().toLowerCase().indexOf(value) > -1;
            $(this).toggle(match);
        });
    }

    $("#searchStudentType").on("keyup input", applySearchFilter);


    // =====================
    // EDIT
    // =====================
    $(document).on("click", ".btn-edit-type", function () {

        const id = $(this).data("id");
        if (!id) return;

        getStudentType(id)
            .done(function (response) {

                const item = response?.data ?? response;

                resetStudentTypeForm();

                $("#student_type_id").val(item.student_type_id ?? item.id);
                $("#student_type_name").val(item.name ?? "");

                $("#studentTypeModalTitle").text("Edit Student Type");

                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("studentTypeModal")
                ).show();

            })
            .fail(function (xhr) {

                Swal.fire({
                    title: "Error",
                    text: xhr.responseJSON?.message || "Failed to load student type",
                    icon: "error"
                });

            });

    });


    // =====================
    // DELETE
    // =====================
    $(document).on("click", ".btn-delete-type", function () {

        const id = $(this).data("id");
        const name = $(this).data("name") || "this student type";
        if (!id) return;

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

                        window.loadStudentTypes();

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

    });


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
            .removeClass("d-none")
            .text(message);

    }


    // Escape text before inserting into HTML
    function escapeCategoryText(value) {
        return $("<div>").text(value ?? "").html();
    }

});