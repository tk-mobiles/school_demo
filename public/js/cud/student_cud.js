
$(document).ready(function () {

    // =====================
    // CREATE STUDENT + ENROLLMENT
    // =====================
    $(document).on("submit", "#studentCreateForm", function (e) {

        e.preventDefault();

        let form = this;
        let data = new FormData(form);
        let button = $("#btnSave");

        button.prop("disabled", true);
        button.html('<span class="spinner-border spinner-border-sm"></span> Saving...');

        $("#studentFormErrors").addClass("d-none").text("");

        storeStudent(data)
            .done(function (response) {

                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "success",
                    title: response.message || "Student registered successfully",
                    timer: 1500,
                    showConfirmButton: false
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

        button.prop("disabled", true);
        button.html('<span class="spinner-border spinner-border-sm"></span> Updating...');

        $("#studentFormErrors").addClass("d-none").text("");

        updateStudent(id, data)
            .done(function (response) {

                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "success",
                    title: response.message || "Student updated successfully",
                    timer: 1500,
                    showConfirmButton: false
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

});


// =====================
// SHOW VALIDATION ERRORS
// =====================
function showStudentErrors(xhr) {

    let message = "Something went wrong.";

    if (xhr.status === 422 && xhr.responseJSON?.errors) {

        message = Object.values(xhr.responseJSON.errors)
            .flat()
            .join("\n");

    } else if (xhr.responseJSON?.message) {

        message = xhr.responseJSON.message;

    }

    $("#studentFormErrors")
        .removeClass("d-none")
        .text(message);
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
        cancelButtonText: "Cancel"
    }).then((result) => {

        if (result.isConfirmed) {

            deleteStudent(id)
                .done(function (response) {

                    Swal.fire({
                        toast: true,
                        position: "top-end",
                        icon: "success",
                        title: response.message || "Student deleted successfully",
                        timer: 1500,
                        showConfirmButton: false
                    });

                    setTimeout(function () {
                        location.reload();
                    }, 1500);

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

}
