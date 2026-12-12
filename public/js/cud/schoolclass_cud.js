// =========================
// CREATE SCHOOL CLASS
// =========================
$(document).on("submit", "#schoolclassCreateForm", function (e) {
    e.preventDefault();

    const form = this;
    const data = new FormData(form);
    const button = $("#btnSaveSchoolClass");

    button
        .prop("disabled", true)
        .html(
            '<span class="spinner-border spinner-border-sm"></span> កំពុងរក្សាទុក...',
        );

    storeSchoolClass(data)
        .done(function (response) {
            Swal.fire({
                icon: "success",
                title: "ជោគជ័យ",
                text: response.message,
                timer: 1500,
                showConfirmButton: false,
            }).then(function () {
                window.location.href = "/schoolclass";
            });
        })
        .fail(function (xhr) {
            let message = "មានបញ្ហាក្នុងការរក្សាទុកទិន្នន័យ។";

            if (xhr.responseJSON?.errors) {
                message = Object.values(xhr.responseJSON.errors)
                    .flat()
                    .join("\n");
            } else if (xhr.responseJSON?.message) {
                message = xhr.responseJSON.message;
            }

            Swal.fire({
                icon: "error",
                title: "បរាជ័យ",
                text: message,
            });
        })
        .always(function () {
            button.prop("disabled", false).html("រក្សាទុក");
        });
});

// =========================
// UPDATE SCHOOL CLASS
// =========================
$(document).on("submit", "#schoolclassEditForm", function (e) {
    e.preventDefault();

    const id = $("#schoolclass_id").val();
    const data = new FormData(this);
    const button = $("#btnUpdateSchoolClass");

    button
        .prop("disabled", true)
        .html(
            '<span class="spinner-border spinner-border-sm"></span> កំពុងកែប្រែ...',
        );

    updateSchoolClass(id, data)
        .done(function (response) {
            Swal.fire({
                icon: "success",
                title: "ជោគជ័យ",
                text: response.message,
                timer: 1500,
                showConfirmButton: false,
            }).then(function () {
                window.location.href = "/schoolclass";
            });
        })
        .fail(function (xhr) {
            let message = "មានបញ្ហាក្នុងការកែប្រែទិន្នន័យ។";

            if (xhr.responseJSON?.errors) {
                message = Object.values(xhr.responseJSON.errors)
                    .flat()
                    .join("\n");
            } else if (xhr.responseJSON?.message) {
                message = xhr.responseJSON.message;
            }

            Swal.fire({
                icon: "error",
                title: "បរាជ័យ",
                text: message,
            });
        })
        .always(function () {
            button.prop("disabled", false).html("កែប្រែ");
        });
});

// =========================
// DELETE SCHOOL CLASS
// =========================

// jQuery click event
$(document).on("click", ".btn-delete-schoolclass", function () {
    const id = $(this).data("id");
    const name = $(this).data("name");

    removeSchoolClass(id, name);
});

// Delete function
function removeSchoolClass(id, name) {
    Swal.fire({
        title: "តើអ្នកចង់លុបថ្នាក់នេះមែនទេ?",
        text: "ឈ្មោះថ្នាក់៖ " + name,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "បាទ/ចាស លុប",
        cancelButtonText: "បោះបង់",
    }).then(function (result) {
        if (result.isConfirmed) {
            deleteSchoolClass(id)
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
                    const message =
                        xhr.responseJSON?.message || "មិនអាចលុបថ្នាក់នេះបានទេ។";

                    Swal.fire({
                        icon: "error",
                        title: "មិនអាចលុបបាន",
                        text: message,
                    });
                });
        }
    });
}
