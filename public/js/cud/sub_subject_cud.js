$(document).ready(function () {
    /*
    |--------------------------------------------------------------------------
    | COMMON FUNCTIONS
    |--------------------------------------------------------------------------
    */

    function showAlert(message, type = "success") {
        $("#subSubjectAlert")
            .removeClass("d-none alert-success alert-danger alert-warning")
            .addClass("alert-" + type)
            .text(message);
    }

    function clearAlert() {
        $("#subSubjectAlert")
            .addClass("d-none")
            .removeClass("alert-success alert-danger alert-warning")
            .text("");
    }

    function updateRemoveButtons() {
        let total = $(".sub-subject-row").length;

        $(".btnRemoveSubSubject").prop("disabled", total <= 1);
    }

    function clearErrors(form) {
        form.find(".is-invalid").removeClass("is-invalid");
        form.find(".invalid-feedback").remove();
    }

    function showValidationErrors(form, errors) {
        $.each(errors, function (field, messages) {
            let match = field.match(/^([a-z_]+)\.(\d+)$/);

            if (match) {
                let fieldName = match[1];
                let index = parseInt(match[2]);

                let input = form.find('[name="' + fieldName + '[]"]').eq(index);

                input.addClass("is-invalid");

                input.after(
                    '<div class="invalid-feedback">' + messages[0] + "</div>",
                );
            } else {
                let input = form.find('[name="' + field + '"]');

                input.addClass("is-invalid");

                input.after(
                    '<div class="invalid-feedback">' + messages[0] + "</div>",
                );
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | ADD ROW
    |--------------------------------------------------------------------------
    */

    $("#btnAddSubSubjectRow").on("click", function () {
        let isEdit = $("#subSubjectEditForm").length > 0;

        // New row must have an empty ID when editing
        let idInput = isEdit
            ? '<input type="hidden" name="sub_subject_ids[]" value="">'
            : "";

        let row = `
            <div class="sub-subject-row subsubject-row mb-3">

                ${idInput}

                <div class="row align-items-end">

                    <div class="col-md-7 mb-2">

                        <label class="form-label subsubject-label">
                            Sub Subject Name
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="sub_subject_names[]"
                               class="form-control subsubject-form-control"
                               maxlength="150"
                               required
                               placeholder="Enter sub subject name">

                    </div>

                    <div class="col-md-3 mb-2">

                        <label class="form-label subsubject-label">
                            Status
                        </label>

                        <select name="statuses[]"
                                class="form-select subsubject-form-control"
                                required>

                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>

                        </select>

                    </div>

                    <div class="col-md-2 mb-2">

                        <button type="button"
                                class="btn btn-danger btn-subsubject-remove btnRemoveSubSubject w-100">

                            <i class="bi bi-trash"></i>
                            Remove

                        </button>

                    </div>

                </div>

            </div>
        `;

        $("#subSubjectRows").append(row);

        updateRemoveButtons();
    });

    /*
    |--------------------------------------------------------------------------
    | REMOVE ROW
    |--------------------------------------------------------------------------
    */

    $(document).on("click", ".btnRemoveSubSubject", function () {
        $(this).closest(".sub-subject-row").remove();

        updateRemoveButtons();
    });

    updateRemoveButtons();

    /*
    |--------------------------------------------------------------------------
    | CREATE MULTIPLE
    |--------------------------------------------------------------------------
    */

    $("#subSubjectCreateForm").on("submit", function (e) {
        e.preventDefault();

        let form = $(this);
        let button = $("#btnSaveSubSubject");

        clearAlert();
        clearErrors(form);

        let formData = new FormData(this);

        button
            .prop("disabled", true)
            .html(
                '<span class="spinner-border spinner-border-sm"></span> Saving...',
            );

        storeSubSubject(formData)
            .done(function (response) {
                showAlert(
                    response.message || "Sub Subjects saved successfully.",
                    "success",
                );

                form[0].reset();

                $("#subSubjectRows .sub-subject-row:not(:first)").remove();

                let firstRow = $("#subSubjectRows .sub-subject-row:first");

                firstRow.find('input[name="sub_subject_names[]"]').val("");

                firstRow.find('select[name="statuses[]"]').val("1");

                updateRemoveButtons();

                setTimeout(function () {
                    window.location.href = "/sub-subjects";
                }, 1000);
            })

            .fail(function (xhr) {
                let response = xhr.responseJSON || {};

                showAlert(
                    response.message || "Failed to save Sub Subjects.",
                    "danger",
                );

                if (xhr.status === 422 && response.errors) {
                    showValidationErrors(form, response.errors);
                }
            })

            .always(function () {
                button
                    .prop("disabled", false)
                    .html('<i class="bi bi-save"></i> Save All');
            });
    });

    /*
    |--------------------------------------------------------------------------
    | UPDATE MULTIPLE
    |--------------------------------------------------------------------------
    */

    $("#subSubjectEditForm").on("submit", function (e) {
        e.preventDefault();

        let form = $(this);

        // Get the real SubSubject ID from the form
        let id = form.data("id");

        let button = $("#btnUpdateSubSubject");

        clearAlert();
        clearErrors(form);

        // Prevent undefined ID
        if (!id || id === "undefined") {
            showAlert(
                "Sub Subject ID not found. Please refresh the page.",
                "danger",
            );

            return;
        }

        let formData = new FormData(this);

        button
            .prop("disabled", true)
            .html(
                '<span class="spinner-border spinner-border-sm"></span> Updating...',
            );

        updateSubSubject(id, formData)
            .done(function (response) {
                showAlert(
                    response.message || "Sub Subjects updated successfully.",
                    "success",
                );

                setTimeout(function () {
                    window.location.href = "/sub-subjects";
                }, 1000);
            })

            .fail(function (xhr) {
                let response = xhr.responseJSON || {};

                showAlert(
                    response.message || "Failed to update Sub Subjects.",
                    "danger",
                );

                if (xhr.status === 422 && response.errors) {
                    showValidationErrors(form, response.errors);
                }
            })

            .always(function () {
                button
                    .prop("disabled", false)
                    .html('<i class="bi bi-save"></i> Update All');
            });
    });

    /*
    |--------------------------------------------------------------------------
    | DELETE ONE - INDEX PAGE
    |--------------------------------------------------------------------------
    */

    window.removeSubSubject = function (id) {
        if (!id) {
            Swal.fire("Error", "Sub Subject ID not found.", "error");
            return;
        }

        Swal.fire({
            title: "Are you sure?",
            text: "This Sub Subject will be deleted.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete",
            cancelButtonText: "Cancel",
            confirmButtonColor: "#d33",
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            deleteSubSubject(id)
                .done(function (response) {
                    Swal.fire(
                        "Deleted!",
                        response.message || "Sub Subject deleted successfully.",
                        "success",
                    );

                    if (typeof loadSubSubjects === "function") {
                        loadSubSubjects();
                    } else {
                        window.location.reload();
                    }
                })

                .fail(function (xhr) {
                    Swal.fire(
                        "Error",
                        xhr.responseJSON?.message || "Delete failed.",
                        "error",
                    );
                });
        });
    };
});
