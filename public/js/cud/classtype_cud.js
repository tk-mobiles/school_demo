
// Show error message
function showClassTypeError(xhr) {
    let message = "មានបញ្ហាក្នុងការរក្សាទុកទិន្នន័យ។";

    if (xhr.responseJSON) {
        if (xhr.responseJSON.errors) {
            message = Object.values(xhr.responseJSON.errors)
                .flat()
                .join("<br>");
        } else if (xhr.responseJSON.message) {
            message = xhr.responseJSON.message;
        }
    }

    $("#classTypeAlert").html(`
        <div class="alert alert-danger alert-dismissible fade show">
            ${message}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    `);
}

// CREATE
$(document).on("submit", "#classTypeCreateForm", function (e) {
    e.preventDefault();

    const form = this;
    const button = $("#btnSaveClassType");

    button.prop("disabled", true)
        .html('<span class="spinner-border spinner-border-sm me-1"></span> កំពុងរក្សាទុក...');

    const formData = new FormData(form);

    storeClassType(formData)
        .done(function (response) {
            Swal.fire({
                icon: "success",
                title: "ជោគជ័យ",
                text: response.message,
                timer: 1500,
                showConfirmButton: false
            }).then(function () {
                window.location.href = "/class-types";
            });
        })
        .fail(function (xhr) {
            showClassTypeError(xhr);

            button.prop("disabled", false)
                .html('<i class="bi bi-save me-1"></i> រក្សាទុក');
        });
});

// UPDATE
$(document).on("submit", "#classTypeEditForm", function (e) {
    e.preventDefault();

    const form = this;
    const button = $("#btnUpdateClassType");

    const id = $(form).find('[name="class_type_id"]').val();

    button.prop("disabled", true)
        .html('<span class="spinner-border spinner-border-sm me-1"></span> កំពុងកែប្រែ...');

    const formData = new FormData(form);

    updateClassType(id, formData)
        .done(function (response) {
            Swal.fire({
                icon: "success",
                title: "ជោគជ័យ",
                text: response.message,
                timer: 1500,
                showConfirmButton: false
            }).then(function () {
                window.location.href = "/class-types";
            });
        })
        .fail(function (xhr) {
            showClassTypeError(xhr);

            button.prop("disabled", false)
                .html('<i class="bi bi-save me-1"></i> កែប្រែ');
        });
});

// DELETE
function removeClassType(id) {
    Swal.fire({
        title: "តើអ្នកចង់លុបទិន្នន័យនេះមែនទេ?",
        text: "ទិន្នន័យដែលបានលុបមិនអាចត្រឡប់មកវិញបានទេ!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "បាទ/ចាស លុប",
        cancelButtonText: "បោះបង់"
    }).then(function (result) {

        if (!result.isConfirmed) {
            return;
        }

        deleteClassType(id)
            .done(function (response) {
                Swal.fire({
                    icon: "success",
                    title: "ជោគជ័យ",
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(function () {
                    location.reload();
                });
            })
            .fail(function (xhr) {
                let message = "មិនអាចលុបទិន្នន័យនេះបានទេ។";

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }

                Swal.fire({
                    icon: "error",
                    title: "មិនអាចលុបបាន",
                    text: message
                });
            });
    });
}
