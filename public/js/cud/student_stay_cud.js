(function ($) {
    "use strict";

    /*
    |--------------------------------------------------------------------------
    | STUDENT STAY CRUD
    |--------------------------------------------------------------------------
    */

    function initStudentStayPage() {
        if (!$(".student-stay-page").length && !$("#studentStayForm").length) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | CREATE / UPDATE
        |--------------------------------------------------------------------------
        */

        $("#studentStayForm")
            .off("submit.studentStay")
            .on("submit.studentStay", function (e) {
                e.preventDefault();

                let form = $(this);
                let mode = form.data("mode");
                let id = $("#student_stay_id").val();
                let data = form.serialize();
                let button = $("#btnSaveStudentStay");

                if (button.prop("disabled")) {
                    return;
                }

                button.prop("disabled", true);

                button.html(
                    '<span class="spinner-border spinner-border-sm me-1"></span> កំពុងរក្សាទុក...',
                );

                $("#studentStayErrors").addClass("d-none").text("");

                let request =
                    mode === "edit"
                        ? updateStudentStay(id, data)
                        : storeStudentStay(data);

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

                        window.location.href = "/student-stays";
                    })
                    .fail(function (xhr) {
                        showStudentStayErrors(xhr);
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
            .off("click.studentStayDisabled", ".student-stay-delete-wrapper")
            .on(
                "click.studentStayDisabled",
                ".student-stay-delete-wrapper",
                function () {
                    let name = $(this).attr("data-name");

                    let count = Number(
                        $(this).attr("data-students-count") || 0,
                    );

                    Swal.fire({
                        title: "មិនអាចលុបបានទេ",

                        html: `
                            ប្រភេទស្នាក់នៅ
                            <strong>${escapeStudentStayText(name)}</strong>
                            កំពុងត្រូវបានប្រើប្រាស់ដោយសិស្សចំនួន
                            <strong>${count}</strong> នាក់។
                            <br><br>
                            សូមផ្ទេរសិស្សទៅប្រភេទស្នាក់នៅផ្សេងជាមុនសិន។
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
            .off("click.studentStay", ".btn-delete-student-stay")
            .on("click.studentStay", ".btn-delete-student-stay", function () {
                let button = $(this);

                let id = button.data("id");

                let name = button.attr("data-name");

                if (button.prop("disabled")) {
                    return;
                }

                Swal.fire({
                    title: "តើអ្នកប្រាកដទេ?",

                    text: "តើអ្នកចង់លុបប្រភេទស្នាក់នៅ៖ " + name + " មែនទេ?",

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

                    deleteStudentStay(id)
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

    function showStudentStayErrors(xhr) {
        let message = "មានបញ្ហាកើតឡើង។";

        if (xhr.status === 422 && xhr.responseJSON?.errors) {
            message = Object.values(xhr.responseJSON.errors).flat().join("\n");
        } else if (xhr.responseJSON?.message) {
            message = xhr.responseJSON.message;
        }

        $("#studentStayErrors").removeClass("d-none").text(message);
    }

    /*
    |--------------------------------------------------------------------------
    | ESCAPE HTML TEXT
    |--------------------------------------------------------------------------
    */

    function escapeStudentStayText(value) {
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
        .off("turbo:load.studentStay")
        .on("turbo:load.studentStay", function () {
            initStudentStayPage();
        });
})(jQuery);
