
$(document).ready(function () {

    loadStudentStays();

    // =====================
    // LOAD STUDENT STAYS
    // =====================
    function loadStudentStays() {

        getStudentStays()
            .done(function (data) {

                let rows = "";

                if (data.length === 0) {

                    rows = `
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                No student stays found
                            </td>
                        </tr>
                    `;

                } else {

                    data.forEach(function (item, index) {

                        rows += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${escapeCategoryText(item.name)}</td>
                                <td>
                                    <button class="btn btn-sm btn-warning"
                                            onclick="editStudentStay(${item.student_stay_id})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button class="btn btn-sm btn-danger"
                                            onclick="removeStudentStay(${item.student_stay_id}, ${JSON.stringify(item.name).replace(/</g, '\\u003c')})">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;

                    });

                }

                $("#studentStayTable").html(rows);

            })
            .fail(function () {

                $("#studentStayTable").html(`
                    <tr>
                        <td colspan="3" class="text-center text-danger">
                            Failed to load student stays
                        </td>
                    </tr>
                `);

            });

    }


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

        let id = $("#student_stay_id").val();
        let data = $(this).serialize();
        let button = $("#btnSaveStudentStay");

        button.prop("disabled", true);
        button.html('<span class="spinner-border spinner-border-sm"></span> Saving...');

        $("#studentStayErrors").addClass("d-none").text("");

        let request = id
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

                loadStudentStays();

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
    $("#searchStudentStay").on("keyup", function () {

        let value = $(this).val().toLowerCase();

        $("#studentStayTable tr").filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });

    });


    // =====================
    // EDIT
    // =====================
    window.editStudentStay = function (id) {

        getStudentStay(id)
            .done(function (item) {

                resetStudentStayForm();

                $("#student_stay_id").val(item.student_stay_id);
                $("#student_stay_name").val(item.name);

                $("#studentStayModalTitle").text("Edit Student Stay");

                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("studentStayModal")
                ).show();

            });

    };


    // =====================
    // DELETE
    // =====================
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
            .removeClass("d-none")
            .text(message);

    }


    function escapeCategoryText(value) {
        return $("<div>").text(value ?? "").html();
    }

});
