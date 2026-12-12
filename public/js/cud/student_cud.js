$(document).ready(function () {
    // =====================
    // CREATE STUDENT
    // =====================
    $(document).on("submit", "#studentCreateForm", function (e) {
        e.preventDefault();

        let form = this;
        let data = new FormData(form);
        let button = $("#btnSave");

        if (button.prop("disabled")) {
            return;
        }

        button.prop("disabled", true);
        button.html(
            '<span class="spinner-border spinner-border-sm me-1"></span> Saving...',
        );

        clearStudentErrors();

        storeStudent(data)
            .done(function (response) {
                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "success",
                    title:
                        response.message || "Student registered successfully",
                    timer: 1500,
                    showConfirmButton: false,
                });

                setTimeout(function () {
                    window.location.href = "/students";
                }, 1500);
            })
            .fail(function (xhr) {
                showStudentErrors(xhr);

                button.prop("disabled", false);
                button.html('<i class="bi bi-save"></i> Save Student');
            });
    });

    // =====================
    // UPDATE STUDENT
    // =====================
    $(document).on("submit", "#studentEditForm", function (e) {
        e.preventDefault();

        let form = this;
        let id = $("#student_id").val();
        let data = new FormData(form);
        let button = $("#btnUpdate");

        if (button.prop("disabled")) {
            return;
        }

        button.prop("disabled", true);
        button.html(
            '<span class="spinner-border spinner-border-sm me-1"></span> Updating...',
        );

        clearStudentErrors();

        updateStudent(id, data)
            .done(function (response) {
                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "success",
                    title: response.message || "Student updated successfully",
                    timer: 1500,
                    showConfirmButton: false,
                });

                setTimeout(function () {
                    window.location.href = "/students";
                }, 1500);
            })
            .fail(function (xhr) {
                showStudentErrors(xhr);

                button.prop("disabled", false);
                button.html('<i class="bi bi-save"></i> Update Student');
            });
    });

    // =====================
    // IMAGE PREVIEW
    // =====================
    $(document).on("change", "#image", function () {
        let file = this.files[0];
        let preview = $("#imagePreview");

        if (!file) {
            return;
        }

        let allowedTypes = ["image/jpeg", "image/png", "image/jpg"];

        // Check image type
        if (!allowedTypes.includes(file.type)) {
            Swal.fire({
                icon: "error",
                title: "Invalid Image",
                text: "Only JPG, JPEG and PNG images are allowed.",
            });

            resetStudentImage();
            return;
        }

        // Check image size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            Swal.fire({
                icon: "error",
                title: "Image Too Large",
                text: "Image size must not exceed 2MB.",
            });

            resetStudentImage();
            return;
        }

        // Update selected file name if element exists
        $("#selectedFileName").text(
            file.name + " (" + (file.size / 1024).toFixed(0) + " KB)",
        );

        // Preview image
        let reader = new FileReader();

        reader.onload = function (e) {
            preview.attr("src", e.target.result);
            preview.removeClass("d-none");
        };

        reader.readAsDataURL(file);
    });

    // =====================
    // RESET IMAGE PREVIEW
    // =====================
    $(document).on("click", "#btnResetImage", function () {
        resetStudentImage();
    });

    // =====================
    // STUDENT PHOTO FALLBACK
    // =====================
    $("#imagePreview").on("error", function () {
        let defaultImage = $(this).data("default");

        if (defaultImage) {
            $(this).attr("src", defaultImage);
        }
    });
});

// =====================
// RESET STUDENT IMAGE
// =====================
function resetStudentImage() {
    $("#image").val("");

    let preview = $("#imagePreview");

    let originalImage = preview.data("original");
    let defaultImage = preview.data("default");

    if (originalImage) {
        preview.attr("src", originalImage);
        preview.removeClass("d-none");
    } else if (defaultImage) {
        preview.attr("src", defaultImage);
        preview.removeClass("d-none");
    } else {
        preview.attr("src", "");
        preview.addClass("d-none");
    }

    $("#selectedFileName")
        .text("No file selected")
        .attr("title", "No file selected");
}

// =====================
// CLEAR FORM ERRORS
// =====================
function clearStudentErrors() {
    $("#studentFormErrors").addClass("d-none").empty();

    $(".is-invalid").removeClass("is-invalid");

    $(".invalid-feedback").text("");
}

// =====================
// SHOW VALIDATION ERRORS
// =====================
function showStudentErrors(xhr) {
    clearStudentErrors();

    let message = "Something went wrong.";

    if (xhr.status === 422 && xhr.responseJSON?.errors) {
        let errors = xhr.responseJSON.errors;

        let errorList = $("<ul class='mb-0 ps-3'></ul>");

        $.each(errors, function (key, messages) {
            $.each(messages, function (index, error) {
                errorList.append($("<li></li>").text(error));
            });

            // Convert array validation key to input name
            let field = key.replace(/\.\d+$/, "[]");

            let input = $('[name="' + field + '"]');

            if (!input.length) {
                input = $('[name="' + key + '"]');
            }

            input.addClass("is-invalid");

            // Show inline validation message
            let feedback = input
                .first()
                .closest(".mb-3, .form-group, .col-md-6, .col-md-4")
                .find(".invalid-feedback")
                .first();

            if (feedback.length) {
                feedback.text(messages[0]);
            }
        });

        $("#studentFormErrors").removeClass("d-none").empty().append(errorList);

        return;
    } else if (xhr.responseJSON?.message) {
        message = xhr.responseJSON.message;
    }

    $("#studentFormErrors").removeClass("d-none").text(message);
}

// =====================
// DELETE STUDENT
// =====================
function removeStudent(id, name) {
    Swal.fire({
        title: "Are you sure?",
        text: "Delete student: " + name + "?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Yes, Delete",
        cancelButtonText: "Cancel",
    }).then((result) => {
        if (!result.isConfirmed) {
            return;
        }

        deleteStudent(id)
            .done(function (response) {
                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "success",
                    title: response.message || "Student deleted successfully",
                    timer: 1500,
                    showConfirmButton: false,
                });

                setTimeout(function () {
                    window.location.reload();
                }, 1500);
            })
            .fail(function (xhr) {
                let message = xhr.responseJSON?.message || "Delete failed";

                if (xhr.status === 409) {
                    message =
                        xhr.responseJSON?.message ||
                        "Cannot delete this student because related records exist.";
                }

                Swal.fire({
                    title: "Delete Failed",
                    text: message,
                    icon: "error",
                });
            });
    });
}
