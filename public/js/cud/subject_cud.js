$(document).ready(function () {
    // ==========================================
    // COMMON ERROR HANDLING
    // ==========================================

    function showSubjectErrors(form, errors) {
        $.each(errors, function (field, messages) {
            form.find(`[name="${field}"]`).addClass("is-invalid");

            form.find(`[data-error="${field}"]`).text(messages[0]);
        });
    }

    function clearSubjectErrors(form, alertBox) {
        form.find(".is-invalid").removeClass("is-invalid");

        form.find("[data-error]").text("");

        alertBox
            .addClass("d-none")
            .removeClass("alert-success alert-danger")
            .text("");
    }

    function showSubjectAlert(alertBox, type, message) {
        alertBox
            .removeClass("d-none alert-success alert-danger")
            .addClass(type === "success" ? "alert-success" : "alert-danger")
            .text(message);
    }

    // ==========================================
    // CREATE SUBJECT
    // ==========================================

    const createForm = $("#subjectCreateForm");

    if (createForm.length) {
        const saveButton = $("#btnSaveSubject");
        const alertBox = $("#subjectAlert");

        createForm.on("input change", "input, select", function () {
            const field = $(this).attr("name");

            $(this).removeClass("is-invalid");

            createForm.find(`[data-error="${field}"]`).text("");
        });

        createForm.on("reset", function () {
            setTimeout(function () {
                clearSubjectErrors(createForm, alertBox);
            }, 0);
        });

        createForm.on("submit", function (e) {
            e.preventDefault();

            if (saveButton.prop("disabled")) {
                return;
            }

            clearSubjectErrors(createForm, alertBox);

            const formData = new FormData(this);

            saveButton
                .prop("disabled", true)
                .html(
                    '<span class="spinner-border spinner-border-sm me-1"></span> កំពុងរក្សាទុក...',
                );

            storeSubject(formData)
                .done(function (response) {
                    showSubjectAlert(
                        alertBox,
                        "success",
                        response.message || "រក្សាទុកមុខវិជ្ជាបានជោគជ័យ។",
                    );

                    createForm[0].reset();

                    setTimeout(function () {
                        window.location.href = "/subjects";
                    }, 1000);
                })

                .fail(function (xhr) {
                    if (xhr.status === 422) {
                        showSubjectErrors(
                            createForm,
                            xhr.responseJSON?.errors || {},
                        );

                        showSubjectAlert(
                            alertBox,
                            "danger",
                            xhr.responseJSON?.message ||
                                "សូមពិនិត្យព័ត៌មានដែលបានបញ្ចូល។",
                        );

                        return;
                    }

                    showSubjectAlert(
                        alertBox,
                        "danger",
                        xhr.responseJSON?.message ||
                            "មានបញ្ហាក្នុងការរក្សាទុកមុខវិជ្ជា។",
                    );
                })

                .always(function () {
                    saveButton
                        .prop("disabled", false)
                        .html('<i class="bi bi-save"></i> រក្សាទុក');
                });
        });
    }

    // ==========================================
    // EDIT SUBJECT
    // ==========================================

    const editForm = $("#subjectEditForm");

    if (editForm.length) {
        const saveButton = $("#btnUpdateSubject");
        const alertBox = $("#subjectAlert");

        editForm.on("input change", "input, select", function () {
            const field = $(this).attr("name");

            $(this).removeClass("is-invalid");

            editForm.find(`[data-error="${field}"]`).text("");
        });

        editForm.on("submit", function (e) {
            e.preventDefault();

            if (saveButton.prop("disabled")) {
                return;
            }

            clearSubjectErrors(editForm, alertBox);

            const id = $("#subject_id").val();

            if (!id) {
                showSubjectAlert(alertBox, "danger", "រកមិនឃើញ Subject ID។");

                return;
            }

            const formData = new FormData(this);

            saveButton
                .prop("disabled", true)
                .html(
                    '<span class="spinner-border spinner-border-sm me-1"></span> កំពុងកែប្រែ...',
                );

            updateSubject(id, formData)
                .done(function (response) {
                    showSubjectAlert(
                        alertBox,
                        "success",
                        response.message || "កែប្រែមុខវិជ្ជាបានជោគជ័យ។",
                    );

                    setTimeout(function () {
                        window.location.href = "/subjects";
                    }, 1000);
                })

                .fail(function (xhr) {
                    if (xhr.status === 422) {
                        showSubjectErrors(
                            editForm,
                            xhr.responseJSON?.errors || {},
                        );

                        showSubjectAlert(
                            alertBox,
                            "danger",
                            xhr.responseJSON?.message ||
                                "សូមពិនិត្យព័ត៌មានដែលបានបញ្ចូល។",
                        );

                        return;
                    }

                    showSubjectAlert(
                        alertBox,
                        "danger",
                        xhr.responseJSON?.message ||
                            "កែប្រែមុខវិជ្ជាមិនបានជោគជ័យ។",
                    );
                })

                .always(function () {
                    saveButton
                        .prop("disabled", false)
                        .html('<i class="bi bi-save"></i> កែប្រែ');
                });
        });
    }
});

// ==========================================
// DELETE SUBJECT
// ==========================================

function removeSubject(id) {
    if (!id) {
        return;
    }

    // ==========================================
    // DELETE REQUEST
    // ==========================================

    function executeDelete() {
        return deleteSubject(id);
    }

    // ==========================================
    // FALLBACK CONFIRM
    // ==========================================

    if (typeof Swal === "undefined") {
        if (!confirm("តើអ្នកពិតជាចង់លុបមុខវិជ្ជានេះមែនទេ?")) {
            return;
        }

        executeDelete()
            .done(function (response) {
                alert(response.message || "លុបមុខវិជ្ជាបានជោគជ័យ។");

                window.location.reload();
            })

            .fail(function (xhr) {
                alert(xhr.responseJSON?.message || "លុបមុខវិជ្ជាមិនបានជោគជ័យ។");
            });

        return;
    }

    // ==========================================
    // SWEETALERT2 CONFIRM
    // ==========================================

    Swal.fire({
        title: "តើអ្នកចង់លុបមែនទេ?",

        text: "មុខវិជ្ជានេះនឹងត្រូវលុប។",

        icon: "warning",

        showCancelButton: true,

        confirmButtonText: "យល់ព្រម",

        cancelButtonText: "បោះបង់",

        confirmButtonColor: "#dc3545",

        cancelButtonColor: "#6c757d",
    }).then(function (result) {
        if (!result.isConfirmed) {
            return;
        }

        executeDelete()
            .done(function (response) {
                Swal.fire({
                    icon: "success",

                    title: "ជោគជ័យ",

                    text: response.message || "លុបមុខវិជ្ជាបានជោគជ័យ។",

                    timer: 1500,

                    showConfirmButton: false,
                }).then(function () {
                    window.location.reload();
                });
            })

            .fail(function (xhr) {
                Swal.fire({
                    icon: "error",

                    title: "មិនអាចលុបបាន",

                    text:
                        xhr.responseJSON?.message ||
                        "មានបញ្ហាក្នុងការលុបមុខវិជ្ជា។",
                });
            });
    });
}
