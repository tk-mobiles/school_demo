$(document).ready(function () {
    // ==========================================
    // CREATE FEE
    // ==========================================

    const createForm = $("#feeCreateForm");

    if (createForm.length) {
        const saveButton = $("#btnSaveFee");
        const alertBox = $("#feeAlert");

        // Clear validation errors
        function clearFeeErrors() {
            createForm.find(".is-invalid").removeClass("is-invalid");
            createForm.find("[data-error]").text("");

            alertBox
                .addClass("d-none")
                .removeClass("alert-success alert-danger")
                .text("");
        }

        // Show validation errors
        function showFeeErrors(errors) {
            $.each(errors, function (field, messages) {
                const input = createForm.find(`[name="${field}"]`);

                input.addClass("is-invalid");

                createForm.find(`[data-error="${field}"]`).text(messages[0]);
            });
        }

        // Clear error when typing or changing
        createForm.on("input change", "input, select", function () {
            const field = $(this).attr("name");

            $(this).removeClass("is-invalid");

            createForm.find(`[data-error="${field}"]`).text("");
        });

        // Reset form
        createForm.on("reset", function () {
            setTimeout(function () {
                clearFeeErrors();
            }, 0);
        });

        // Submit create form
        createForm.on("submit", function (e) {
            e.preventDefault();

            clearFeeErrors();

            const formData = new FormData(this);

            saveButton
                .prop("disabled", true)
                .html(
                    '<span class="spinner-border spinner-border-sm me-1"></span> កំពុងរក្សាទុក...',
                );

            storeFee(formData)
                .done(function (response) {
                    alertBox
                        .removeClass("d-none alert-danger")
                        .addClass("alert-success")
                        .text(response.message || "រក្សាទុកបានជោគជ័យ។");

                    createForm[0].reset();

                    setTimeout(function () {
                        window.location.href = "/fees";
                    }, 1000);
                })

                .fail(function (xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON?.errors || {};

                        showFeeErrors(errors);

                        alertBox
                            .removeClass("d-none alert-success")
                            .addClass("alert-danger")
                            .text(
                                xhr.responseJSON?.message ||
                                    "សូមពិនិត្យព័ត៌មានដែលបានបញ្ចូល។",
                            );

                        return;
                    }

                    alertBox
                        .removeClass("d-none alert-success")
                        .addClass("alert-danger")
                        .text(
                            xhr.responseJSON?.message ||
                                "មានបញ្ហាក្នុងការរក្សាទុកទិន្នន័យ។",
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
    // EDIT FEE
    // ==========================================

    const editForm = $("#feeEditForm");

    if (editForm.length) {
        const saveButton = $("#btnUpdateFee");
        const alertBox = $("#feeAlert");

        // Clear validation errors
        function clearEditErrors() {
            editForm.find(".is-invalid").removeClass("is-invalid");
            editForm.find("[data-error]").text("");

            alertBox
                .addClass("d-none")
                .removeClass("alert-success alert-danger")
                .text("");
        }

        // Clear error when typing or changing
        editForm.on("input change", "input, select", function () {
            const field = $(this).attr("name");

            $(this).removeClass("is-invalid");

            editForm.find(`[data-error="${field}"]`).text("");
        });

        // Submit edit form
        editForm.on("submit", function (e) {
            e.preventDefault();

            clearEditErrors();

            const id = $("#fee_id").val();

            if (!id) {
                alertBox
                    .removeClass("d-none alert-success")
                    .addClass("alert-danger")
                    .text("រកមិនឃើញ Fee ID។");

                return;
            }

            const formData = new FormData(this);

            saveButton
                .prop("disabled", true)
                .html(
                    '<span class="spinner-border spinner-border-sm me-1"></span> កំពុងកែប្រែ...',
                );

            updateFee(id, formData)
                .done(function (response) {
                    alertBox
                        .removeClass("d-none alert-danger")
                        .addClass("alert-success")
                        .text(response.message || "កែប្រែបានជោគជ័យ។");

                    setTimeout(function () {
                        window.location.href = "/fees";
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
                            },
                        );

                        alertBox
                            .removeClass("d-none alert-success")
                            .addClass("alert-danger")
                            .text(
                                xhr.responseJSON?.message ||
                                    "សូមពិនិត្យព័ត៌មានដែលបានបញ្ចូល។",
                            );

                        return;
                    }

                    alertBox
                        .removeClass("d-none alert-success")
                        .addClass("alert-danger")
                        .text(
                            xhr.responseJSON?.message || "កែប្រែមិនបានជោគជ័យ។",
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
// DELETE FEE
// ==========================================

function removeFee(id) {
    if (!id) {
        return;
    }

    // If SweetAlert2 is unavailable
    if (typeof Swal === "undefined") {
        if (!confirm("តើអ្នកពិតជាចង់លុបថ្លៃសិក្សានេះមែនទេ?")) {
            return;
        }

        deleteFee(id)
            .done(function (response) {
                alert(response.message || "លុបទិន្នន័យបានជោគជ័យ។");

                window.location.reload();
            })

            .fail(function (xhr) {
                alert(xhr.responseJSON?.message || "លុបមិនបានជោគជ័យ។");
            });

        return;
    }

    // SweetAlert2 confirmation
    Swal.fire({
        title: "តើអ្នកចង់លុបមែនទេ?",

        text: "ទិន្នន័យថ្លៃសិក្សានេះនឹងត្រូវលុប។",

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

        deleteFee(id)
            .done(function (response) {
                Swal.fire({
                    icon: "success",

                    title: "ជោគជ័យ",

                    text: response.message || "លុបទិន្នន័យបានជោគជ័យ។",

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
                        "មានបញ្ហាក្នុងការលុបទិន្នន័យ។",
                });
            });
    });
}
