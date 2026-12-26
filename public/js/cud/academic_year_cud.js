(function ($) {
    "use strict";

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    function initializeAcademicYear() {
        const page = $(".academic-year-page");

        if (!page.length) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        $("#searchAcademicYear")
            .off("input.academicYear")
            .on("input.academicYear", function () {
                const value = String($(this).val() || "")
                    .toLowerCase()
                    .trim();

                $("#academicYearTable tr").each(function () {
                    const rowText = $(this).text().toLowerCase();

                    $(this).toggle(rowText.indexOf(value) !== -1);
                });
            });

        /*
        |--------------------------------------------------------------------------
        | DELETE CONFIRMATION
        |--------------------------------------------------------------------------
        */

        $(document)
            .off("submit.academicYear", ".academic-delete-form")
            .on("submit.academicYear", ".academic-delete-form", function (e) {
                e.preventDefault();

                const form = this;

                if ($(form).data("confirmed") === true) {
                    return;
                }

                Swal.fire({
                    title: "តើអ្នកប្រាកដទេ?",
                    text: "តើអ្នកចង់លុបឆ្នាំសិក្សានេះមែនទេ?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#dc2626",
                    cancelButtonColor: "#64748b",
                    confirmButtonText: "បាទ/ចាស លុប",
                    cancelButtonText: "បោះបង់",
                    reverseButtons: true,
                }).then(function (result) {
                    if (result.isConfirmed) {
                        $(form).data("confirmed", true);

                        /*
                        | Trigger native form submission.
                        | Turbo handles the form submission.
                        */

                        form.requestSubmit();
                    }
                });
            });

        /*
        |--------------------------------------------------------------------------
        | DISABLED DELETE WARNING
        |--------------------------------------------------------------------------
        */

        $(document)
            .off("click.academicYear", ".academic-delete-wrapper")
            .on("click.academicYear", ".academic-delete-wrapper", function () {
                Swal.fire({
                    title: "មិនអាចលុបបានទេ!",
                    text: "ឆ្នាំសិក្សានេះមាន StudentClass ភ្ជាប់រួចហើយ។ សូមដោះស្រាយការភ្ជាប់ StudentClass ជាមុនសិន។",
                    icon: "warning",
                    confirmButtonText: "យល់ព្រម",
                    confirmButtonColor: "#0d6efd",
                });
            });

        /*
        |--------------------------------------------------------------------------
        | FLASH MESSAGE
        |--------------------------------------------------------------------------
        */

        const flash = $("#academicYearFlash");

        if (flash.length) {
            const successMessage = flash.attr("data-success");
            const errorMessage = flash.attr("data-error");

            if (successMessage) {
                flash.attr("data-success", "");

                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "success",
                    title: successMessage,
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                });
            } else if (errorMessage) {
                flash.attr("data-error", "");

                Swal.fire({
                    title: "មានបញ្ហា!",
                    text: errorMessage,
                    icon: "error",
                    confirmButtonText: "យល់ព្រម",
                    confirmButtonColor: "#dc2626",
                });
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DOCUMENT READY
    |--------------------------------------------------------------------------
    */

    $(document).ready(function () {
        initializeAcademicYear();
    });

    /*
    |--------------------------------------------------------------------------
    | TURBO NAVIGATION
    |--------------------------------------------------------------------------
    */

    $(document)
        .off("turbo:load.academicYear")
        .on("turbo:load.academicYear", function () {
            initializeAcademicYear();
        });
})(jQuery);
