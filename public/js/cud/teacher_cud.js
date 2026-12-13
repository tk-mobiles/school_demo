$(document).ready(function () {
    // =====================
    // INITIALIZE FORM
    // =====================
    initializeTeacherForm();

    // =====================
    // FORM VALIDATION
    // =====================
    $("#teacherCreateForm, #teacherEditForm").on("submit", function (e) {
        let form = this;

        if (!form.checkValidity()) {
            e.preventDefault();
            form.reportValidity();
            return false;
        }
    });
});

// =====================
// ERROR MESSAGE
// =====================
function getTeacherError(error, defaultMessage) {
    if (error.responseJSON?.errors) {
        return Object.values(error.responseJSON.errors).flat().join("\n");
    }

    return error.responseJSON?.message || defaultMessage;
}

// =====================
// INITIALIZE FORM
// =====================
function initializeTeacherForm() {
    // =====================
    // FLATPICKR
    // =====================
    if (typeof flatpickr !== "undefined" && $("#dob").length) {
        if ($("#dob")[0]._flatpickr) {
            $("#dob")[0]._flatpickr.destroy();
        }

        flatpickr("#dob", {
            dateFormat: "Y-m-d",
            allowInput: true,
        });
    }

    // =====================
    // IMAGE PREVIEW
    // =====================
    $("#image")
        .off("change.teacher")
        .on("change.teacher", function () {
            let file = this.files[0];

            if (!file) {
                return;
            }

            let allowedTypes = ["image/jpeg", "image/png"];

            if (!allowedTypes.includes(file.type)) {
                Swal.fire(
                    "Invalid Image",
                    "Only JPG, JPEG and PNG images are allowed.",
                    "warning",
                );

                this.value = "";
                return;
            }

            if (file.size > 10 * 1024 * 1024) {
                Swal.fire(
                    "Invalid Image",
                    "Image size must not exceed 10MB.",
                    "warning",
                );

                this.value = "";
                return;
            }

            let reader = new FileReader();

            reader.onload = function (e) {
                $("#imagePreview").attr("src", e.target.result);
            };

            reader.readAsDataURL(file);

            let sizeKB = (file.size / 1024).toFixed(0);

            $("#selectedFileName")
                .text(file.name + " (" + sizeKB + " KB)")
                .attr("title", file.name);

            // មានរូបថ្មី មិនត្រូវលុបរូបចាស់
            $("#removeImage").val("0");
        });

    // =====================
    // RESET IMAGE
    // =====================
    $("#btnResetImage")
        .off("click.teacher")
        .on("click.teacher", function () {
            let defaultImage = $("#imagePreview").attr("data-default");

            $("#image").val("");

            $("#imagePreview").attr("src", defaultImage);

            $("#selectedFileName")
                .text("No file selected")
                .attr("title", "No file selected");

            // Edit Page: សម្គាល់ថាត្រូវលុបរូបចាស់
            if ($("#removeImage").length) {
                $("#removeImage").val("1");
            }
        });

    // =====================
    // CALCULATE SERVICE YEARS
    // =====================
    $("#startWorkDate")
        .off("change.teacher")
        .on("change.teacher", function () {
            let startDate = $(this).val();

            if (!startDate) {
                $("#serviceYears").val("");
                return;
            }

            let start = new Date(startDate + "T00:00:00");
            let today = new Date();

            if (isNaN(start.getTime())) {
                return;
            }

            let years = today.getFullYear() - start.getFullYear();

            let monthDifference = today.getMonth() - start.getMonth();

            if (
                monthDifference < 0 ||
                (monthDifference === 0 && today.getDate() < start.getDate())
            ) {
                years--;
            }

            $("#serviceYears").val(Math.max(0, years));
        });

    // គណនាតែនៅ Create ប៉ុណ្ណោះ
    if ($("#teacherCreateForm").length) {
        $("#startWorkDate").trigger("change");
    }
}

// =====================
// DELETE
// =====================
function removeTeacher(id, name = "") {
    Swal.fire({
        title: "Delete Teacher?",

        text: name
            ? "Are you sure you want to delete " + name + "?"
            : "Are you sure you want to delete this teacher?",

        icon: "warning",

        showCancelButton: true,

        confirmButtonText: "Delete",

        cancelButtonText: "Cancel",
    }).then(function (result) {
        if (result.isConfirmed) {
            deleteTeacher(id)
                .done(function () {
                    Swal.fire({
                        toast: true,
                        position: "top-end",
                        icon: "success",
                        title: "Teacher Deleted",
                        timer: 1500,
                        showConfirmButton: false,
                    });

                    setTimeout(function () {
                        location.reload();
                    }, 1500);
                })

                .fail(function (error) {
                    Swal.fire(
                        "Error",
                        getTeacherError(error, "Delete failed."),
                        "error",
                    );
                });
        }
    });
}
