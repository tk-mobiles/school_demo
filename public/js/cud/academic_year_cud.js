
$(document).ready(function () {

    loadAcademicYears();

    // =====================
    // LOAD ACADEMIC YEARS
    // =====================
    function loadAcademicYears() {

        getAcademicYears()
            .done(function (data) {

                let rows = "";

                if (data.length === 0) {

                    rows = `
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                No academic years found
                            </td>
                        </tr>
                    `;

                } else {

                    data.forEach(function (item, index) {

                        let status = item.status
                            ? '<span class="badge bg-success">Active</span>'
                            : '<span class="badge bg-secondary">Inactive</span>';

                        rows += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${escapeCategoryText(item.year_name)}</td>
                                <td>${item.start_date}</td>
                                <td>${item.end_date}</td>
                                <td>${status}</td>
                                <td>
                                    <button class="btn btn-sm btn-warning"
                                            onclick="editAcademicYear(${item.academic_year_id})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button class="btn btn-sm btn-danger"
                                            onclick="removeAcademicYear(${item.academic_year_id}, ${JSON.stringify(item.year_name).replace(/</g, '\\u003c')})">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;

                    });

                }

                $("#academicYearTable").html(rows);

            })
            .fail(function () {

                $("#academicYearTable").html(`
                    <tr>
                        <td colspan="6" class="text-center text-danger">
                            Failed to load academic years
                        </td>
                    </tr>
                `);

            });

    }


    // =====================
    // RESET FORM
    // =====================
    window.resetAcademicYearForm = function () {

        $("#academicYearForm")[0].reset();

        $("#academic_year_id").val("");

        $("#academic_year_status").val("1");

        $("#academicYearModalTitle").text("Add Academic Year");

        $("#academicYearErrors").addClass("d-none").text("");

    };


    // =====================
    // CREATE / UPDATE
    // =====================
    $("#academicYearForm").on("submit", function (e) {

        e.preventDefault();

        let id = $("#academic_year_id").val();
        let data = $(this).serialize();
        let button = $("#btnSaveAcademicYear");

        button.prop("disabled", true);
        button.html('<span class="spinner-border spinner-border-sm"></span> Saving...');

        $("#academicYearErrors").addClass("d-none").text("");

        let request = id
            ? updateAcademicYear(id, data)
            : storeAcademicYear(data);

        request
            .done(function (response) {

                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("academicYearModal")
                ).hide();

                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "success",
                    title: response.message || "Saved successfully",
                    timer: 1500,
                    showConfirmButton: false
                });

                loadAcademicYears();

            })
            .fail(function (xhr) {

                showAcademicYearErrors(xhr);

            })
            .always(function () {

                button.prop("disabled", false);
                button.html('<i class="bi bi-save"></i> Save');

            });

    });


    // =====================
    // SEARCH
    // =====================
    $("#searchAcademicYear").on("keyup", function () {

        let value = $(this).val().toLowerCase();

        $("#academicYearTable tr").filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });

    });


    // =====================
    // EDIT
    // =====================
    window.editAcademicYear = function (id) {

        getAcademicYear(id)
            .done(function (item) {

                resetAcademicYearForm();

                $("#academic_year_id").val(item.academic_year_id);
                $("#year_name").val(item.year_name);
                $("#start_date").val(item.start_date);
                $("#end_date").val(item.end_date);
                $("#academic_year_status").val(item.status ? "1" : "0");

                $("#academicYearModalTitle").text("Edit Academic Year");

                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("academicYearModal")
                ).show();

            });

    };


    // =====================
    // DELETE
    // =====================
    window.removeAcademicYear = function (id, name) {

        Swal.fire({
            title: "Are you sure?",
            text: "Delete academic year: " + name + "?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Yes, Delete",
            cancelButtonText: "Cancel"
        }).then((result) => {

            if (result.isConfirmed) {

                deleteAcademicYear(id)
                    .done(function (response) {

                        Swal.fire({
                            toast: true,
                            position: "top-end",
                            icon: "success",
                            title: response.message || "Deleted successfully",
                            timer: 1500,
                            showConfirmButton: false
                        });

                        loadAcademicYears();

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
    function showAcademicYearErrors(xhr) {

        let message = "Something went wrong.";

        if (xhr.status === 422 && xhr.responseJSON?.errors) {

            message = Object.values(xhr.responseJSON.errors)
                .flat()
                .join("\n");

        } else if (xhr.responseJSON?.message) {

            message = xhr.responseJSON.message;

        }

        $("#academicYearErrors")
            .removeClass("d-none")
            .text(message);

    }


    function escapeCategoryText(value) {
        return $("<div>").text(value ?? "").html();
    }

});
