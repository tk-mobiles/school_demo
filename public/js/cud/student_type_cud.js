(function ($) {
    "use strict";

    /*
    |--------------------------------------------------------------------------
    | STUDENT TYPE CRUD
    |--------------------------------------------------------------------------
    */

    function initStudentTypePage() {
        if (!$(".student-type-page").length && !$("#studentTypeForm").length) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | CREATE / UPDATE
        |--------------------------------------------------------------------------
        */

        $("#studentTypeForm")
            .off("submit.studentType")
            .on("submit.studentType", function (e) {
                e.preventDefault();

                const form = $(this);
                const mode = form.data("mode");
                const id = $("#student_type_id").val();
                const data = form.serialize();
                const button = $("#btnSaveStudentType");

                if (button.prop("disabled")) {
                    return;
                }

                button.prop("disabled", true);

                button.html(
                    '<span class="spinner-border spinner-border-sm me-1"></span> កំពុងរក្សាទុក...',
                );

                $("#studentTypeErrors").addClass("d-none").text("");

                const request =
                    mode === "edit"
                        ? updateStudentType(id, data)
                        : storeStudentType(data);

                request
                    .done(function (response) {
                        Swal.fire({
                            toast: true,
                            position: "top-end",
                            icon: "success",
                            title: response.message || "រក្សាទុកបានជោគជ័យ",
                            timer: 1500,
                            showConfirmButton: false,
                        });

                        window.location.href = "/student-types";
                    })
                    .fail(function (xhr) {
                        showStudentTypeErrors(xhr);
                    })
                    .always(function () {
                        button.prop("disabled", false);

                        button.html(
                            mode === "edit"
                                ? '<i class="bi bi-save me-1"></i> កែប្រែ'
                                : '<i class="bi bi-save me-1"></i> រក្សាទុក',
                        );
                    });
            });

        /*
        |--------------------------------------------------------------------------
        | DISABLED DELETE WARNING
        |--------------------------------------------------------------------------
        */

        $(document)
            .off("click.studentTypeDisabled", ".student-type-delete-wrapper")
            .on(
                "click.studentTypeDisabled",
                ".student-type-delete-wrapper",
                function () {
                    const name = $(this).attr("data-name");

                    const count = Number(
                        $(this).attr("data-students-count") || 0,
                    );

                    Swal.fire({
                        title: "មិនអាចលុបបានទេ",

                        html: `
                            ប្រភេទសិស្ស
                            <strong>${escapeStudentTypeText(name)}</strong>
                            កំពុងត្រូវបានប្រើប្រាស់ដោយសិស្សចំនួន
                            <strong>${count}</strong> នាក់។
                            <br><br>
                            សូមផ្ទេរសិស្សទៅប្រភេទផ្សេងជាមុនសិន។
                        `,

                        icon: "warning",

                        confirmButtonText: "យល់ព្រម",
                    });
                },
            );

        /*
        |--------------------------------------------------------------------------
        | DELETE
        |--------------------------------------------------------------------------
        */

        $(document)
            .off("click.studentType", ".btn-delete-student-type")
            .on("click.studentType", ".btn-delete-student-type", function () {
                const button = $(this);
                const id = button.data("id");
                const name = button.attr("data-name");

                if (button.prop("disabled")) {
                    return;
                }

                Swal.fire({
                    title: "តើអ្នកប្រាកដទេ?",

                    text: "តើអ្នកចង់លុបប្រភេទសិស្ស៖ " + name + " មែនទេ?",

                    icon: "warning",

                    showCancelButton: true,

                    confirmButtonColor: "#d33",

                    cancelButtonColor: "#6c757d",

                    confirmButtonText: "បាទ/ចាស លុប",

                    cancelButtonText: "បោះបង់",
                }).then(function (result) {
                    if (!result.isConfirmed) {
                        return;
                    }

                    button.prop("disabled", true);

                    deleteStudentType(id)
                        .done(function (response) {
                            Swal.fire({
                                toast: true,

                                position: "top-end",

                                icon: "success",

                                title: response.message || "លុបបានជោគជ័យ",

                                timer: 1500,

                                showConfirmButton: false,
                            }).then(function () {
                                window.location.reload();
                            });
                        })
                        .fail(function (xhr) {
                            Swal.fire({
                                title: "មានបញ្ហា",

                                text:
                                    xhr.responseJSON?.message ||
                                    "មិនអាចលុបទិន្នន័យបានទេ",

                                icon: "error",
                            });

                            button.prop("disabled", false);
                        });
                });
            });
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION ERRORS
    |--------------------------------------------------------------------------
    */

    function showStudentTypeErrors(xhr) {
        let message = "មានបញ្ហាកើតឡើង។";

        if (xhr.status === 422 && xhr.responseJSON?.errors) {
            message = Object.values(xhr.responseJSON.errors).flat().join("\n");
        } else if (xhr.responseJSON?.message) {
            message = xhr.responseJSON.message;
        }

        $("#studentTypeErrors").removeClass("d-none").text(message);
    }

    /*
    |--------------------------------------------------------------------------
    | ESCAPE HTML TEXT
    |--------------------------------------------------------------------------
    */

    function escapeStudentTypeText(value) {
        return $("<div>")
            .text(value ?? "")
            .html();
    }

    /*
    |--------------------------------------------------------------------------
    | TURBO DRIVE
    |--------------------------------------------------------------------------
    */

    $(document)
        .off("turbo:load.studentType")
        .on("turbo:load.studentType", function () {
            initStudentTypePage();
        });
})(jQuery);
