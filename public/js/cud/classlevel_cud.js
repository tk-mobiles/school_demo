
$(document).ready(function () {

    // =====================================
    // CREATE CLASS LEVEL
    // =====================================

    const createForm = $("#classLevelCreateForm");

    if (createForm.length) {

        const saveButton = $("#btnSaveClassLevel");
        const alertBox = $("#classLevelAlert");

        function clearCreateErrors() {

            createForm.find(".is-invalid").removeClass("is-invalid");
            createForm.find("[data-error]").text("");

            alertBox
                .addClass("d-none")
                .removeClass("alert-success alert-danger")
                .text("");
        }

        function showCreateErrors(errors) {

            $.each(errors, function (field, messages) {

                createForm
                    .find(`[name="${field}"]`)
                    .addClass("is-invalid");

                createForm
                    .find(`[data-error="${field}"]`)
                    .text(messages[0]);

            });
        }

        createForm.on("input change", "input, select", function () {

            const field = $(this).attr("name");

            $(this).removeClass("is-invalid");

            createForm
                .find(`[data-error="${field}"]`)
                .text("");

        });

        createForm.on("reset", function () {

            setTimeout(clearCreateErrors, 0);

        });

        createForm.on("submit", function (e) {

            e.preventDefault();

            clearCreateErrors();

            const formData = new FormData(this);

            saveButton
                .prop("disabled", true)
                .html(
                    '<span class="spinner-border spinner-border-sm me-1"></span> កំពុងរក្សាទុក...'
                );

            storeClassLevel(formData)

                .done(function (response) {

                    alertBox
                        .removeClass("d-none alert-danger")
                        .addClass("alert-success")
                        .text(
                            response.message || "បន្ថែមបានជោគជ័យ។"
                        );

                    createForm[0].reset();

                    setTimeout(function () {
                        window.location.href = "/class-levels";
                    }, 1000);

                })

                .fail(function (xhr) {

                    if (xhr.status === 422) {

                        showCreateErrors(
                            xhr.responseJSON?.errors || {}
                        );

                        alertBox
                            .removeClass("d-none alert-success")
                            .addClass("alert-danger")
                            .text(
                                xhr.responseJSON?.message ||
                                "សូមពិនិត្យព័ត៌មានដែលបានបញ្ចូល។"
                            );

                        return;
                    }

                    alertBox
                        .removeClass("d-none alert-success")
                        .addClass("alert-danger")
                        .text(
                            xhr.responseJSON?.message ||
                            "មានបញ្ហាក្នុងការរក្សាទុកទិន្នន័យ។"
                        );

                })

                .always(function () {

                    saveButton
                        .prop("disabled", false)
                        .html(
                            '<i class="bi bi-save me-1"></i> រក្សាទុក'
                        );

                });

        });
    }


    // =====================================
    // EDIT CLASS LEVEL
    // =====================================

    const editForm = $("#classLevelEditForm");

    if (editForm.length) {

        const saveButton = $("#btnUpdateClassLevel");
        const alertBox = $("#classLevelAlert");

        function clearEditErrors() {

            editForm.find(".is-invalid").removeClass("is-invalid");
            editForm.find("[data-error]").text("");

            alertBox
                .addClass("d-none")
                .removeClass("alert-success alert-danger")
                .text("");
        }

        editForm.on("input change", "input, select", function () {

            const field = $(this).attr("name");

            $(this).removeClass("is-invalid");

            editForm
                .find(`[data-error="${field}"]`)
                .text("");

        });

        editForm.on("submit", function (e) {

            e.preventDefault();

            clearEditErrors();

            const id = $("#classlevel_id").val();

            if (!id) {

                alertBox
                    .removeClass("d-none alert-success")
                    .addClass("alert-danger")
                    .text("រកមិនឃើញ Class Level ID។");

                return;
            }

            const formData = new FormData(this);

            saveButton
                .prop("disabled", true)
                .html(
                    '<span class="spinner-border spinner-border-sm me-1"></span> កំពុងកែប្រែ...'
                );

            updateClassLevel(id, formData)

                .done(function (response) {

                    alertBox
                        .removeClass("d-none alert-danger")
                        .addClass("alert-success")
                        .text(
                            response.message || "កែប្រែបានជោគជ័យ។"
                        );

                    setTimeout(function () {
                        window.location.href = "/class-levels";
                    }, 1000);

                })

                .fail(function (xhr) {

                    if (xhr.status === 422) {

                        $.each(
                            xhr.responseJSON?.errors || {},
                            function (field, messages) {

                                editForm
                                    .find(`[name="${field}"]`)
                                    .addClass("is-invalid");

                                editForm
                                    .find(`[data-error="${field}"]`)
                                    .text(messages[0]);

                            }
                        );

                        alertBox
                            .removeClass("d-none alert-success")
                            .addClass("alert-danger")
                            .text(
                                xhr.responseJSON?.message ||
                                "សូមពិនិត្យព័ត៌មានដែលបានបញ្ចូល។"
                            );

                        return;
                    }

                    alertBox
                        .removeClass("d-none alert-success")
                        .addClass("alert-danger")
                        .text(
                            xhr.responseJSON?.message ||
                            "កែប្រែមិនបានជោគជ័យ។"
                        );

                })

                .always(function () {

                    saveButton
                        .prop("disabled", false)
                        .html(
                            '<i class="bi bi-save me-1"></i> កែប្រែ'
                        );

                });

        });
    }

});


// =====================================
// DELETE CLASS LEVEL
// =====================================

function removeClassLevel(id) {

    if (!id) {
        return;
    }

    if (typeof Swal === "undefined") {

        if (!confirm("តើអ្នកពិតជាចង់លុបកម្រិតថ្នាក់នេះមែនទេ?")) {
            return;
        }

        deleteClassLevel(id)

            .done(function () {
                window.location.reload();
            })

            .fail(function (xhr) {

                alert(
                    xhr.responseJSON?.message ||
                    "លុបមិនបានជោគជ័យ។"
                );

            });

        return;
    }

    Swal.fire({

        title: "តើអ្នកចង់លុបមែនទេ?",

        text: "ទិន្នន័យកម្រិតថ្នាក់នេះនឹងត្រូវលុប។",

        icon: "warning",

        showCancelButton: true,

        confirmButtonText: "យល់ព្រម",

        cancelButtonText: "បោះបង់",

        confirmButtonColor: "#dc3545",

        cancelButtonColor: "#6c757d"

    }).then(function (result) {

        if (!result.isConfirmed) {
            return;
        }

        deleteClassLevel(id)

            .done(function (response) {

                Swal.fire({
                    icon: "success",
                    title: "ជោគជ័យ",
                    text: response.message || "លុបបានជោគជ័យ។",
                    timer: 1500,
                    showConfirmButton: false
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
                        "មានបញ្ហាក្នុងការលុបទិន្នន័យ។"
                });

            });

    });
}
