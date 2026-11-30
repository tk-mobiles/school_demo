
$(document).ready(function () {

    loadStudentTypes();

    // =====================
    // LOAD STUDENT TYPES
    // =====================
    function loadStudentTypes() {

        getStudentTypes()
            .done(function (data) {

                let rows = "";

                if (data.length === 0) {
                    rows = `
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                No student types found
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
                                            onclick="editStudentType(${item.student_type_id})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button class="btn btn-sm btn-danger"
                                            onclick="removeStudentType(${item.student_type_id}, ${JSON.stringify(item.name).replace(/</g, '\\u003c')})">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                    });

                }

                $("#studentTypeTable").html(rows);

            })
            .fail(function () {
                $("#studentTypeTable").html(`
                    <tr>
                        <td colspan="3" class="text-center text-danger">
                            Failed to load student types
                        </td>
                    </tr>
                `);
            });

    }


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

        let id = $("#student_type_id").val();
        let data = $(this).serialize();
        let button = $("#btnSaveStudentType");

        button.prop("disabled", true);
        button.html('<span class="spinner-border spinner-border-sm"></span> Saving...');

        $("#studentTypeErrors").addClass("d-none").text("");

        let request = id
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

                loadStudentTypes();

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

        let value = $(this).val().toLowerCase();

        $("#studentTypeTable tr").filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });

    });


    // =====================
    // EDIT
    // =====================
    window.editStudentType = function (id) {

        getStudentType(id)
            .done(function (item) {

                resetStudentTypeForm();

                $("#student_type_id").val(item.student_type_id);
                $("#student_type_name").val(item.name);

                $("#studentTypeModalTitle").text("Edit Student Type");

                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("studentTypeModal")
                ).show();

            });

    };


    // =====================
    // DELETE
    // =====================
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
            .removeClass("d-none")
            .text(message);

    }


    // Escape text before inserting into HTML
    function escapeCategoryText(value) {
        return $("<div>").text(value ?? "").html();
    }

});
