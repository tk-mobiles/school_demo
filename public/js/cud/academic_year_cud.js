$(document).ready(function () {
    const indexUrl = window.ACADEMIC_YEAR_INDEX_URL || "/academic-years";

    loadAcademicYears();

    function setAcademicYearSubmitButton(isEdit, isSaving = false) {
        const button = $("#btnSaveAcademicYear");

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

    function formatDateInput(value) {
        if (!value) return "";
        return String(value).slice(0, 10);
    }

    // =====================
    // LOAD ACADEMIC YEARS
    // =====================
    function loadAcademicYears() {
        getAcademicYears()
            .done(function (response) {
                const rowsData = Array.isArray(response)
                    ? response
                    : (Array.isArray(response?.data) ? response.data : []);

                let rows = "";

                if (rowsData.length === 0) {
                    rows = `
                        <tr class="empty-row">
                            <td colspan="3" class="text-center text-muted">
                                No academic years found
                            </td>
                        </tr>
                    `;
                } else {
                    rowsData.forEach(function (item, index) {
                        const safeId = escapeText(item.academic_year_id);
                        const yearLabel = item.year_name ?? item.name ?? "";
                        const safeName = escapeText(yearLabel);

                        rows += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${safeName}</td>
                                <td>
                                    <button type="button"
                                            class="btn btn-sm btn-warning btn-edit-academic-year"
                                            data-id="${safeId}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button type="button"
                                            class="btn btn-sm btn-danger btn-delete-academic-year"
                                            data-id="${safeId}"
                                            data-name="${safeName}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                }

                $("#academicYearTable").html(rows);
                applyAcademicYearSearch();
            })
            .fail(function () {
                $("#academicYearTable").html(`
                    <tr class="empty-row">
                        <td colspan="3" class="text-center text-danger">
                            Failed to load academic years
                        </td>
                    </tr>
                `);
            });
    }

    function applyAcademicYearSearch() {
        const value = ($("#searchAcademicYear").val() || "").toLowerCase();

        $("#academicYearTable tr").each(function () {
            if ($(this).hasClass("empty-row")) {
                return;
            }
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    }

    // =====================
    // RESET FORM
    // =====================
    window.resetAcademicYearForm = function () {
        const form = $("#academicYearForm")[0];
        if (form) {
            form.reset();
        }
        $("#academic_year_id").val("");
        $("#academic_year_name").val("");
        $("#start_date").val("");
        $("#end_date").val("");
        $("#status").prop("checked", false);
        $("#academicYearModalTitle").text("Add Academic Year");
        $("#academicYearErrors").addClass("d-none").text("");
        setAcademicYearSubmitButton(false);
    };

    // =====================
    // CREATE / UPDATE
    // =====================
    $(document).on("submit", "#academicYearForm", function (e) {
        e.preventDefault();

        const id = $("#academic_year_id").val();
        const isEdit = Boolean(id);
        const data = $(this).serialize();

        setAcademicYearSubmitButton(isEdit, true);
        $("#academicYearErrors").addClass("d-none").text("");

        const request = isEdit
            ? updateAcademicYear(id, data)
            : storeAcademicYear(data);

        request
            .done(function (response) {
                const modalEl = document.getElementById("academicYearModal");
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
                showAcademicYearErrors(xhr);
            })
            .always(function () {
                const stillEditing = Boolean($("#academic_year_id").val());
                setAcademicYearSubmitButton(stillEditing, false);
            });
    });

    // =====================
    // SEARCH
    // =====================
    $("#searchAcademicYear").on("keyup", function () {
        applyAcademicYearSearch();
    });

    // =====================
    // EDIT
    // =====================
    $("#academicYearTable").on("click", ".btn-edit-academic-year", function () {
        window.editAcademicYear($(this).data("id"));
    });

    window.editAcademicYear = function (id) {
        getAcademicYear(id)
            .done(function (response) {
                const item = response?.data ?? response;

                resetAcademicYearForm();

                $("#academic_year_id").val(item.academic_year_id ?? "");
                $("#academic_year_name").val(item.year_name ?? item.name ?? "");
                $("#start_date").val(formatDateInput(item.start_date));
                $("#end_date").val(formatDateInput(item.end_date));
                $("#status").prop("checked", Boolean(item.status));

                $("#academicYearModalTitle").text("Edit Academic Year");
                setAcademicYearSubmitButton(true);

                const modalEl = document.getElementById("academicYearModal");
                if (modalEl) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            })
            .fail(function (xhr) {
                Swal.fire({
                    title: "Error",
                    text: xhr.responseJSON?.message || "Failed to load academic year.",
                    icon: "error"
                });
            });
    };

    // =====================
    // DELETE
    // =====================
    $("#academicYearTable").on("click", ".btn-delete-academic-year", function () {
        const id = $(this).data("id");
        const name = $(this).attr("data-name") || "";
        window.removeAcademicYear(id, name);
    });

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
            .css("white-space", "pre-line")
            .removeClass("d-none")
            .text(message);
    }

    function escapeText(value) {
        return $("<div>").text(value ?? "").html();
    }
});
