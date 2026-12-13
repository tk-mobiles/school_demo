$(document).ready(function () {

    // =====================
    // LOAD STUDENT STAYS
    // =====================
    window.loadStudentStays = function () {

        getStudentStays()
            .done(function (data) {

                const list = Array.isArray(data) ? data : (data.data || []);
                let rows = "";

                if (list.length === 0) {
                    rows = `
                        <tr class="empty-row">
                            <td colspan="3" class="text-center text-muted">
                                No student stays found
                            </td>
                        </tr>
                    `;
                } else {

                    list.forEach(function (item, index) {
                        const id = item.student_stay_id ?? item.id;
                        const safeName = escapeStayText(item.name);

                        rows += `
                            <tr class="data-row">
                                <td>${index + 1}</td>
                                <td>${safeName}</td>
                                <td>
                                    <button type="button"
                                            class="btn btn-sm btn-warning btn-edit-stay"
                                            data-id="${escapeStayText(id)}"
                                            title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button type="button"
                                            class="btn btn-sm btn-danger btn-delete-stay"
                                            data-id="${escapeStayText(id)}"
                                            data-name="${safeName}"
                                            title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                    });

                }

                $("#studentStayTable").html(rows);
                applySearchFilter();

            })
            .fail(function (xhr) {
                const msg = xhr.responseJSON?.message || "Failed to load student stays";
                $("#studentStayTable").html(`
                    <tr class="empty-row">
                        <td colspan="3" class="text-center text-danger">
                            ${escapeStayText(msg)}
                        </td>
                    </tr>
                `);
            });

    };

    window.loadStudentStays();


    // =====================
    // RESET FORM
    // =====================
    window.resetStudentStayForm = function () {

        $("#studentStayForm")[0].reset();

        $("#student_stay_id").val("");

        $("#studentStayModalTitle").text("Add Student Stay");

        $("#studentStayErrors").addClass("d-none").text("");

    };


    // =====================
    // CREATE / UPDATE
    // =====================
    $("#studentStayForm").on("submit", function (e) {

        e.preventDefault();

        const id = $("#student_stay_id").val();
        const data = $(this).serialize();
        const button = $("#btnSaveStudentStay");

        button.prop("disabled", true);
        button.html('<span class="spinner-border spinner-border-sm"></span> Saving...');

        $("#studentStayErrors").addClass("d-none").text("");

        const request = id
            ? updateStudentStay(id, data)
            : storeStudentStay(data);

        request
            .done(function (response) {

                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("studentStayModal")
                ).hide();

                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "success",
                    title: response.message || "Saved successfully",
                    timer: 1500,
                    showConfirmButton: false
                });

                window.loadStudentStays();

            })
            .fail(function (xhr) {

                showStudentStayErrors(xhr);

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
        const value = ($("#searchStudentStay").val() || "").toLowerCase().trim();

        $("#studentStayTable tr.data-row").each(function () {
            const match = $(this).text().toLowerCase().indexOf(value) > -1;
            $(this).toggle(match);
        });
    }

    $("#searchStudentStay").on("keyup input", applySearchFilter);


    // =====================
    // EDIT
    // =====================
    $(document).on("click", ".btn-edit-stay", function () {

        const id = $(this).data("id");
        if (!id) return;

        getStudentStay(id)
            .done(function (response) {

                const item = response?.data ?? response;

                resetStudentStayForm();

                $("#student_stay_id").val(item.student_stay_id ?? item.id);
                $("#student_stay_name").val(item.name ?? "");

                $("#studentStayModalTitle").text("Edit Student Stay");

                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("studentStayModal")
                ).show();

            })
            .fail(function (xhr) {

                Swal.fire({
                    title: "Error",
                    text: xhr.responseJSON?.message || "Failed to load student stay",
                    icon: "error"
                });

            });

    });


    // =====================
    // DELETE
    // =====================
    $(document).on("click", ".btn-delete-stay", function () {

        const id = $(this).data("id");
        const name = $(this).data("name") || "this student stay";
        if (!id) return;

        Swal.fire({
            title: "Are you sure?",
            text: "Delete student stay: " + name + "?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Yes, Delete",
            cancelButtonText: "Cancel"
        }).then((result) => {

            if (result.isConfirmed) {

                deleteStudentStay(id)
                    .done(function (response) {

                        Swal.fire({
                            toast: true,
                            position: "top-end",
                            icon: "success",
                            title: response.message || "Deleted successfully",
                            timer: 1500,
                            showConfirmButton: false
                        });

                        window.loadStudentStays();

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
    function showStudentStayErrors(xhr) {

        let message = "Something went wrong.";

        if (xhr.status === 422 && xhr.responseJSON?.errors) {

            message = Object.values(xhr.responseJSON.errors)
                .flat()
                .join("\n");

        } else if (xhr.responseJSON?.message) {

            message = xhr.responseJSON.message;

        }

        $("#studentStayErrors")
            .removeClass("d-none")
            .text(message);

    }


    // Escape text before inserting into HTML
    function escapeStayText(value) {
        return $("<div>").text(value ?? "").html();
    }

});