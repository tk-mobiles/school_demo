$(document).ready(function () {

    loadStudentStays();

    function setStudentStaySubmitButton(isEdit, isSaving = false) {
        const button = $("#btnSaveStudentStay");

        if (isSaving) {
            const savingLabel = isEdit ? "Updating..." : "Saving...";
            button.prop("disabled", true);
            button.html(`<span class="spinner-border spinner-border-sm"></span> ${savingLabel}`);
            return;
        }

        const icon = isEdit ? "bi-check2-square" : "bi-save";
        const label = isEdit ? "Update" : "Save";
        button.prop("disabled", false);
        button.html(`<i class="bi ${icon}"></i> ${label}`);
    }

    // =====================
    // LOAD STUDENT STAYS
    // =====================
    function loadStudentStays() {

        getStudentStays()
            .done(function (response) {

                const rowsData = Array.isArray(response)
                    ? response
                    : (Array.isArray(response?.data) ? response.data : []);

                let rows = "";

                if (rowsData.length === 0) {

                    rows = `
                        <tr class="empty-row">
                            <td colspan="3" class="text-center text-muted">
                                No student stays found
                            </td>
                        </tr>
                    `;

                } else {

                    rowsData.forEach(function (item, index) {
                        const safeId = escapeCategoryText(item.student_stay_id);
                        const safeName = escapeCategoryText(item.name);

                        rows += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${safeName}</td>
                                <td>
                                    <button type="button"
                                            class="btn btn-sm btn-warning btn-edit-student-stay"
                                            data-id="${safeId}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button type="button"
                                            class="btn btn-sm btn-danger btn-delete-student-stay"
                                            data-id="${safeId}"
                                            data-name="${safeName}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;

                    });

                }

                $("#studentStayTable").html(rows);
                applyStudentStaySearch();

            })
            .fail(function () {

                $("#studentStayTable").html(`
                    <tr class="empty-row">
                        <td colspan="3" class="text-center text-danger">
                            Failed to load student stays
                        </td>
                    </tr>
                `);

            });

    }

    function applyStudentStaySearch() {
        const value = ($("#searchStudentStay").val() || "").toLowerCase();

        $("#studentStayTable tr").each(function () {
            if ($(this).hasClass("empty-row")) {
                return;
            }
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    }


    // =====================
    // RESET FORM
    // =====================
    window.resetStudentStayForm = function () {

        const form = $("#studentStayForm")[0];
        if (form) {
            form.reset();
        }
        $("#student_stay_id").val("");
        $("#studentStayModalTitle").text("Add Student Stay");
        $("#studentStayErrors").addClass("d-none").text("");
        setStudentStaySubmitButton(false);

    };


    // =====================
    // CREATE / UPDATE
    // =====================
    $("#studentStayForm").on("submit", function (e) {

        e.preventDefault();

        const id = $("#student_stay_id").val();
        const isEdit = Boolean(id);
        const data = $(this).serialize();

        setStudentStaySubmitButton(isEdit, true);
        $("#studentStayErrors").addClass("d-none").text("");

        const request = isEdit
            ? updateStudentStay(id, data)
            : storeStudentStay(data);

                request
            .done(function (response) {

                const modalEl = document.getElementById("studentStayModal");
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

                showStudentStayErrors(xhr);

            })
            .always(function () {

                const stillEditing = Boolean($("#student_stay_id").val());
                setStudentStaySubmitButton(stillEditing, false);

            });

    });


    // =====================
    // SEARCH
    // =====================
    $("#searchStudentStay").on("keyup", function () {
        applyStudentStaySearch();
    });


    // =====================
    // EDIT
    // =====================
    $("#studentStayTable").on("click", ".btn-edit-student-stay", function () {
        window.editStudentStay($(this).data("id"));
    });

    window.editStudentStay = function (id) {

        getStudentStay(id)
            .done(function (response) {

                const item = response?.data ?? response;

                resetStudentStayForm();

                $("#student_stay_id").val(item.student_stay_id ?? "");
                $("#student_stay_name").val(item.name ?? "");

                $("#studentStayModalTitle").text("Edit Student Stay");
                setStudentStaySubmitButton(true);

                const modalEl = document.getElementById("studentStayModal");
                if (modalEl) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }

            })
            .fail(function (xhr) {

                Swal.fire({
                    title: "Error",
                    text: xhr.responseJSON?.message || "Failed to load student stay.",
                    icon: "error"
                });

            });

    };


    // =====================
    // DELETE
    // =====================
    $("#studentStayTable").on("click", ".btn-delete-student-stay", function () {
        const id = $(this).data("id");
        const name = $(this).attr("data-name") || "";
        window.removeStudentStay(id, name);
    });

    window.removeStudentStay = function (id, name) {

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

                        loadStudentStays();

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
            .css("white-space", "pre-line")
            .removeClass("d-none")
            .text(message);

    }


    function escapeCategoryText(value) {
        return $("<div>").text(value ?? "").html();
    }

});
