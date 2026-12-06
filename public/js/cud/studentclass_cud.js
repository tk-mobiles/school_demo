$(document).ready(function () {
    // =========================
    // CREATE STUDENT CLASS
    // =========================
    $("#studentClassCreateForm").on("submit", function (e) {
        e.preventDefault();

        let form = this;
        let data = new FormData(form);
        let button = $("#btnSaveStudentClass");

        button.prop("disabled", true).html("កំពុងរក្សាទុក...");

        storeStudentClass(data)
            .done(function (response) {
                Swal.fire({
                    icon: "success",
                    title: "ជោគជ័យ",
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false,
                }).then(function () {
                    window.location.href = "/student-class";
                });
            })
            .fail(function (xhr) {
                let message =
                    xhr.responseJSON?.message || "មិនអាចរក្សាទុកទិន្នន័យបានទេ។";

                Swal.fire({
                    icon: "error",
                    title: "បរាជ័យ",
                    text: message,
                });

                button.prop("disabled", false).html("រក្សាទុក");
            });
    });

    // =========================
    // UPDATE STUDENT CLASS
    // =========================
    $("#studentClassEditForm").on("submit", function (e) {
        e.preventDefault();

        let form = this;
        let id = $("#student_class_id").val();
        let data = new FormData(form);
        let button = $("#btnUpdateStudentClass");

        button.prop("disabled", true).html("កំពុងកែប្រែ...");

        updateStudentClass(id, data)
            .done(function (response) {
                Swal.fire({
                    icon: "success",
                    title: "ជោគជ័យ",
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false,
                }).then(function () {
                    window.location.href = "/student-class";
                });
            })
            .fail(function (xhr) {
                let message =
                    xhr.responseJSON?.message || "មិនអាចកែប្រែទិន្នន័យបានទេ។";

                Swal.fire({
                    icon: "error",
                    title: "បរាជ័យ",
                    text: message,
                });

                button.prop("disabled", false).html("កែប្រែ");
            });
    });
});

// =========================
// DELETE STUDENT CLASS
// =========================
function removeStudentClass(id) {
    Swal.fire({
        title: "តើអ្នកប្រាកដទេ?",
        text: "តើអ្នកចង់លុបការចាត់ថ្នាក់សិស្សនេះមែនទេ?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "បាទ/ចាស លុប",
        cancelButtonText: "បោះបង់",
    }).then(function (result) {
        if (result.isConfirmed) {
            deleteStudentClass(id)
                .done(function (response) {
                    Swal.fire({
                        icon: "success",
                        title: "ជោគជ័យ",
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false,
                    }).then(function () {
                        window.location.reload();
                    });
                })
                .fail(function (xhr) {
                    let message =
                        xhr.responseJSON?.message || "មិនអាចលុបទិន្នន័យបានទេ។";

                    Swal.fire({
                        icon: "error",
                        title: "បរាជ័យ",
                        text: message,
                    });
                });
        }
    });
}
