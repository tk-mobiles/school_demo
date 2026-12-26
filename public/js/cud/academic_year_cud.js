
(function ($) {
    "use strict";

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    function initializeAcademicYear() {
        const page = $("#academicYearForm");

        if (!page.length) {
            return;
        }

        if (page.data("initialized")) {
            return;
        }

        page.data("initialized", true);

        loadAcademicYears();

        /*
        |--------------------------------------------------------------------------
        | FORMAT DATE
        |--------------------------------------------------------------------------
        */

        function formatAcademicYearDate(date) {
            if (!date) {
                return "";
            }

            return String(date).substring(0, 10);
        }

        /*
        |--------------------------------------------------------------------------
        | SYNC FLATPICKR DATE
        |--------------------------------------------------------------------------
        */

        function setAcademicYearDate(selector, date) {
            const input = $(selector)[0];

            if (!input) {
                return;
            }

            if (input._flatpickr) {
                input._flatpickr.setDate(date || "", false, "Y-m-d");
            } else {
                $(input).val(date || "");
            }
        }

        /*
        |--------------------------------------------------------------------------
        | CLEAR FLATPICKR DATE
        |--------------------------------------------------------------------------
        */

        function clearAcademicYearDates() {
            ["#start_date", "#end_date"].forEach(function (selector) {
                const input = $(selector)[0];

                if (!input) {
                    return;
                }

                if (input._flatpickr) {
                    input._flatpickr.clear();
                } else {
                    $(input).val("");
                }
            });
        }

        /*
        |--------------------------------------------------------------------------
        | SUCCESS ALERT
        |--------------------------------------------------------------------------
        */

        function showAcademicYearSuccess(message) {
            Swal.fire({
                toast: true,
                position: "top-end",
                icon: "success",
                title: message || "រក្សាទុកបានជោគជ័យ",
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        }

        /*
        |--------------------------------------------------------------------------
        | ERROR ALERT
        |--------------------------------------------------------------------------
        */

        function showAcademicYearError(message) {
            Swal.fire({
                title: "មានបញ្ហា!",
                text: message || "មានបញ្ហាក្នុងការរក្សាទុកទិន្នន័យ។",
                icon: "error",
                confirmButtonText: "យល់ព្រម",
                confirmButtonColor: "#dc2626"
            });
        }

        /*
        |--------------------------------------------------------------------------
        | CLOSE MODAL
        |--------------------------------------------------------------------------
        */

        function closeAcademicYearModal(callback) {
            const modalElement = document.getElementById("academicYearModal");

            if (!modalElement) {
                if (typeof callback === "function") {
                    callback();
                }

                return;
            }

            const modalInstance = bootstrap.Modal.getInstance(modalElement);

            if (!modalInstance || !modalElement.classList.contains("show")) {
                if (typeof callback === "function") {
                    callback();
                }

                return;
            }

            $(modalElement)
                .off("hidden.bs.modal.academicYearSuccess")
                .one("hidden.bs.modal.academicYearSuccess", function () {
                    if (typeof callback === "function") {
                        callback();
                    }
                });

            modalInstance.hide();
        }

        /*
        |--------------------------------------------------------------------------
        | DELETE WARNING
        |--------------------------------------------------------------------------
        */

        window.showAcademicYearDeleteWarning = function () {
            Swal.fire({
                title: "មិនអាចលុបបានទេ!",
                text: "ឆ្នាំសិក្សានេះមាន StudentClass ភ្ជាប់រួចហើយ។ សូមដោះស្រាយការភ្ជាប់ StudentClass ជាមុនសិន។",
                icon: "warning",
                confirmButtonText: "យល់ព្រម",
                confirmButtonColor: "#0d6efd"
            });
        };

        /*
        |--------------------------------------------------------------------------
        | LOAD ACADEMIC YEARS
        |--------------------------------------------------------------------------
        */

        function loadAcademicYears() {
            getAcademicYears()
                .done(function (data) {
                    let rows = "";

                    if (!data || data.length === 0) {
                        $("#academicYearTable").empty();
                        return;
                    }

                    data.forEach(function (item, index) {
                        const yearName = JSON.stringify(
                            item.year_name ?? ""
                        ).replace(/</g, "\\u003c");

                        const id = Number(item.academic_year_id);

                        const studentClassCount = Number(
                            item.student_classes_count || 0
                        );

                        const deleteButton =
                            studentClassCount > 0
                                ? `
                                    <span
                                        class="academic-delete-wrapper"
                                        onclick="showAcademicYearDeleteWarning()"
                                        title="មិនអាចលុបបាន ព្រោះមាន StudentClass ភ្ជាប់"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-danger academic-delete-disabled"
                                            disabled
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </span>

                                    <i
                                        class="bi bi-exclamation-triangle-fill text-warning ms-1"
                                        title="មាន StudentClass ភ្ជាប់"
                                    ></i>
                                `
                                : `
                                    <button
                                        type="button"
                                        class="btn btn-danger academic-delete-active"
                                        onclick='removeAcademicYear(${id}, ${yearName})'
                                        title="លុបឆ្នាំសិក្សា"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                `;

                        rows += `
                            <tr>
                                <td class="text-center">
                                    ${index + 1}
                                </td>

                                <td>
                                    <strong>
                                        ${escapeAcademicYearText(item.year_name)}
                                    </strong>
                                </td>

                                <td>
                                    ${formatAcademicYearDate(item.start_date) || "-"}
                                </td>

                                <td>
                                    ${formatAcademicYearDate(item.end_date) || "-"}
                                </td>

                                <td class="text-center">

                                    <button
                                        type="button"
                                        class="btn btn-warning"
                                        onclick="editAcademicYear(${id})"
                                        title="កែប្រែ"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    ${deleteButton}

                                </td>
                            </tr>
                        `;
                    });

                    $("#academicYearTable").html(rows);

                    /*
                    |--------------------------------------------------------------------------
                    | KEEP CURRENT SEARCH
                    |--------------------------------------------------------------------------
                    */

                    const searchValue = String(
                        $("#searchAcademicYear").val() || ""
                    ).toLowerCase();

                    if (searchValue) {
                        $("#academicYearTable tr").filter(function () {
                            $(this).toggle(
                                $(this)
                                    .text()
                                    .toLowerCase()
                                    .indexOf(searchValue) > -1
                            );
                        });
                    }
                })
                .fail(function (xhr) {
                    console.error(
                        "Failed to load academic years:",
                        xhr.responseJSON || xhr.responseText
                    );

                    $("#academicYearTable").empty();
                });
        }

        /*
        |--------------------------------------------------------------------------
        | RESET FORM
        |--------------------------------------------------------------------------
        */

        window.resetAcademicYearForm = function () {
            const form = $("#academicYearForm")[0];

            if (form) {
                form.reset();
            }

            $("#academic_year_id").val("");

            clearAcademicYearDates();

            $("#academicYearModalTitle").text("បន្ថែមឆ្នាំសិក្សា");

            $("#academicYearErrors").addClass("d-none").empty();
        };

        /*
        |--------------------------------------------------------------------------
        | CREATE / UPDATE
        |--------------------------------------------------------------------------
        */

        page.off("submit.academicYear").on("submit.academicYear", function (e) {
            e.preventDefault();

            const id = $("#academic_year_id").val();
            const data = $(this).serialize();
            const button = $("#btnSaveAcademicYear");

            button.prop("disabled", true);

            button.html(
                '<span class="spinner-border spinner-border-sm me-2"></span>កំពុងរក្សាទុក...'
            );

            $("#academicYearErrors").addClass("d-none").empty();

            const request = id
                ? updateAcademicYear(id, data)
                : storeAcademicYear(data);

            request
                .done(function (response) {
                    const successMessage =
                        response.message || "រក្សាទុកបានជោគជ័យ";

                    closeAcademicYearModal(function () {
                        showAcademicYearSuccess(successMessage);
                    });

                    loadAcademicYears();
                })
                .fail(function (xhr) {
                    showAcademicYearErrors(xhr);
                })
                .always(function () {
                    button.prop("disabled", false);

                    button.html(
                        '<i class="bi bi-save me-1"></i>រក្សាទុក'
                    );
                });
        });

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        $("#searchAcademicYear")
            .off("input.academicYear")
            .on("input.academicYear", function () {
                const value = String($(this).val() || "").toLowerCase();

                $("#academicYearTable tr").filter(function () {
                    $(this).toggle(
                        $(this)
                            .text()
                            .toLowerCase()
                            .indexOf(value) > -1
                    );
                });
            });

        /*
        |--------------------------------------------------------------------------
        | EDIT
        |--------------------------------------------------------------------------
        */

        window.editAcademicYear = function (id) {
            getAcademicYear(id)
                .done(function (item) {
                    resetAcademicYearForm();

                    $("#academic_year_id").val(item.academic_year_id);

                    $("#year_name").val(item.year_name);

                    setAcademicYearDate(
                        "#start_date",
                        formatAcademicYearDate(item.start_date)
                    );

                    setAcademicYearDate(
                        "#end_date",
                        formatAcademicYearDate(item.end_date)
                    );

                    $("#academicYearModalTitle").text("កែប្រែឆ្នាំសិក្សា");

                    bootstrap.Modal.getOrCreateInstance(
                        document.getElementById("academicYearModal")
                    ).show();
                })
                .fail(function (xhr) {
                    showAcademicYearError(
                        xhr.responseJSON?.message ||
                        "មិនអាចទាញយកព័ត៌មានឆ្នាំសិក្សាបានទេ។"
                    );
                });
        };

        /*
        |--------------------------------------------------------------------------
        | DELETE
        |--------------------------------------------------------------------------
        */

        window.removeAcademicYear = function (id, name) {
            Swal.fire({
                title: "តើអ្នកប្រាកដទេ?",
                text: "តើអ្នកចង់លុបឆ្នាំសិក្សា " + name + " មែនទេ?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#dc2626",
                cancelButtonColor: "#64748b",
                confirmButtonText: "បាទ/ចាស លុប",
                cancelButtonText: "បោះបង់",
                reverseButtons: true
            }).then(function (result) {
                if (!result.isConfirmed) {
                    return;
                }

                deleteAcademicYear(id)
                    .done(function (response) {
                        showAcademicYearSuccess(
                            response.message || "លុបបានជោគជ័យ"
                        );

                        loadAcademicYears();
                    })
                    .fail(function (xhr) {
                        if (xhr.status === 422) {
                            Swal.fire({
                                title: "មិនអាចលុបបានទេ!",
                                text:
                                    xhr.responseJSON?.message ||
                                    "ឆ្នាំសិក្សានេះមាន StudentClass ភ្ជាប់រួចហើយ។",
                                icon: "warning",
                                confirmButtonText: "យល់ព្រម"
                            });

                            loadAcademicYears();

                            return;
                        }

                        showAcademicYearError(
                            xhr.responseJSON?.message ||
                            "មិនអាចលុបឆ្នាំសិក្សាបានទេ។"
                        );
                    });
            });
        };

        /*
        |--------------------------------------------------------------------------
        | SHOW VALIDATION ERRORS
        |--------------------------------------------------------------------------
        */

        function showAcademicYearErrors(xhr) {
            let errors = [];

            if (xhr.status === 422 && xhr.responseJSON?.errors) {
                errors = Object.values(xhr.responseJSON.errors).flat();
            } else if (xhr.responseJSON?.message) {
                errors = [xhr.responseJSON.message];
            } else {
                errors = ["មានបញ្ហាក្នុងការរក្សាទុកទិន្នន័យ។"];
            }

            const errorList = $("<ul>");

            errors.forEach(function (message) {
                $("<li>").text(message).appendTo(errorList);
            });

            $("#academicYearErrors")
                .removeClass("d-none")
                .empty()
                .append(errorList);

            Swal.fire({
                title: xhr.status === 422 ? "សូមពិនិត្យទិន្នន័យ!" : "មានបញ្ហា!",
                html: errorList.clone(),
                icon: xhr.status === 422 ? "warning" : "error",
                confirmButtonText: "យល់ព្រម",
                confirmButtonColor: "#dc2626"
            });
        }

        /*
        |--------------------------------------------------------------------------
        | ESCAPE HTML
        |--------------------------------------------------------------------------
        */

        function escapeAcademicYearText(value) {
            return $("<div>")
                .text(value ?? "")
                .html();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | INITIAL PAGE LOAD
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
