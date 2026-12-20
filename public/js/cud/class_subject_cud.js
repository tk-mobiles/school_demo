$(document).ready(function () {
    let selectedClassType = "KH";
    let searchTimer = null;

    /*
    |--------------------------------------------------------------------------
    | ALERT
    |--------------------------------------------------------------------------
    */

    function showClassSubjectAlert(message, type = "success") {
        $("#classSubjectAlert")
            .removeClass("d-none alert-success alert-danger alert-warning")
            .addClass("alert-" + type)
            .text(message);
    }

    function clearClassSubjectAlert() {
        $("#classSubjectAlert")
            .addClass("d-none")
            .removeClass("alert-success alert-danger alert-warning")
            .text("");
    }

    /*
    |--------------------------------------------------------------------------
    | ESCAPE HTML
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {
        return $("<div>")
            .text(value ?? "")
            .html();
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    function clearValidationErrors(form) {
        form.find(".is-invalid").removeClass("is-invalid");
        form.find("[data-error]").text("");
    }

    function showValidationErrors(form, xhr) {
        clearValidationErrors(form);

        const errors = xhr.responseJSON?.errors || {};

        $.each(errors, function (field, messages) {
            const message = Array.isArray(messages) ? messages[0] : messages;

            const errorField = field.replace(/\.\d+$/, "");

            form.find(`[data-error="${errorField}"]`).text(message);

            if (field === "subject_ids" || field.startsWith("subject_ids.")) {
                form.find('[name="subject_ids[]"]').addClass("is-invalid");
            } else if (field === "statuses" || field.startsWith("statuses.")) {
                form.find('[name="statuses[]"]').addClass("is-invalid");
            } else {
                form.find(`[name="${field}"]`).addClass("is-invalid");
            }
        });

        showClassSubjectAlert(
            xhr.responseJSON?.message ||
                "Please check the submitted information.",
            "danger",
        );
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    if ($("#classSubjectTableBody").length) {
        function updateCreateButton() {
            $("#btnCreateClassSubject").attr(
                "href",
                "/class-subjects/create?class_type=" + selectedClassType,
            );
        }

        function showClassSubjectLoading() {
            $("#classSubjectTableBody").html(`
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <div class="spinner-border spinner-border-sm text-primary"></div>
                        <span class="ms-2">Loading...</span>
                    </td>
                </tr>
            `);
        }

        function renderClassSubjects(groups) {
            if (!Array.isArray(groups) || groups.length === 0) {
                $("#classSubjectTableBody").html(`
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            No class subjects found.
                        </td>
                    </tr>
                `);

                return;
            }

            let html = "";

            $.each(groups, function (index, group) {
                const subjects = Array.isArray(group.subjects)
                    ? group.subjects
                    : [];

                const subjectNames = subjects
                    .map(function (subject) {
                        return escapeHtml(subject.subject_name);
                    })
                    .join(", ");

                const className = escapeHtml(group.class_name ?? "");

                const classSubjectId = group.class_subject_id;

                html += `
                    <tr>
                        <td class="text-center">
                            ${index + 1}
                        </td>

                        <td>
                            ${className}
                        </td>

                        <td>
                            ${subjectNames}
                        </td>

                        <td class="text-center">
                            ${
                                classSubjectId
                                    ? `
                                        <a href="/class-subjects/${encodeURIComponent(classSubjectId)}/edit?class_type=${selectedClassType}"
                                           class="btn btn-sm btn-outline-primary classsubject-action-btn"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                      `
                                    : "-"
                            }
                        </td>
                    </tr>
                `;
            });

            $("#classSubjectTableBody").html(html);
        }

        function loadClassSubjects() {
            showClassSubjectLoading();
            clearClassSubjectAlert();

            const filters = {
                search: $("#classSubjectSearch").val(),
                status: $("#classSubjectStatusFilter").val(),
                class_type: selectedClassType,
            };

            // Use function from class_subject_api.js
            getClassSubjects(filters)
                .done(function (response) {
                    const groups = Array.isArray(response.data)
                        ? response.data
                        : [];

                    renderClassSubjects(groups);
                })

                .fail(function (xhr) {
                    console.error("CLASS SUBJECT API ERROR:", xhr);

                    const message =
                        xhr.responseJSON?.message ||
                        "Unable to load class subjects.";

                    $("#classSubjectTableBody").html(`
                        <tr>
                            <td colspan="4" class="text-center py-5 text-danger">
                                ${escapeHtml(message)}
                            </td>
                        </tr>
                    `);

                    showClassSubjectAlert(message, "danger");
                });
        }

        /*
        |--------------------------------------------------------------------------
        | CLASS TYPE
        |--------------------------------------------------------------------------
        */

        $(".classsubject-type-btn").removeClass("active");
        $('.classsubject-type-btn[data-type="KH"]').addClass("active");

        updateCreateButton();

        $(".classsubject-type-btn").on("click", function () {
            const type = String($(this).data("type") || "").toUpperCase();

            if (!["KH", "AR"].includes(type)) {
                return;
            }

            if (selectedClassType === type) {
                return;
            }

            selectedClassType = type;

            $(".classsubject-type-btn").removeClass("active");
            $(this).addClass("active");

            updateCreateButton();
            loadClassSubjects();
        });

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        $("#classSubjectSearch").on("input", function () {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(function () {
                loadClassSubjects();
            }, 350);
        });

        /*
        |--------------------------------------------------------------------------
        | STATUS FILTER
        |--------------------------------------------------------------------------
        */

        $("#classSubjectStatusFilter").on("change", function () {
            loadClassSubjects();
        });

        /*
        |--------------------------------------------------------------------------
        | RESET
        |--------------------------------------------------------------------------
        */

        $("#resetClassSubjectFilter").on("click", function () {
            $("#classSubjectSearch").val("");
            $("#classSubjectStatusFilter").val("");

            loadClassSubjects();
        });

        loadClassSubjects();
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    $("#classSubjectCreateForm").on("submit", function (e) {
        e.preventDefault();

        const form = $(this);
        const button = $("#btnSaveClassSubject");

        clearClassSubjectAlert();
        clearValidationErrors(form);

        const originalButton = button.html();

        button.prop("disabled", true).html(`
            <span class="spinner-border spinner-border-sm me-1"></span>
            Saving...
        `);

        const formData = new FormData(this);

        // Use function from class_subject_api.js
        storeClassSubject(formData)
            .done(function (response) {
                window.location.href =
                    "/class-subjects?class_type=" +
                    (form.find('[name="class_type"]').val() || "KH");
            })

            .fail(function (xhr) {
                console.error("CREATE CLASS SUBJECT ERROR:", xhr);

                if (xhr.status === 422) {
                    showValidationErrors(form, xhr);
                    return;
                }

                showClassSubjectAlert(
                    xhr.responseJSON?.message ||
                        "Unable to create class subjects.",
                    "danger",
                );
            })

            .always(function () {
                button.prop("disabled", false).html(originalButton);
            });
    });

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    $("#classSubjectEditForm").on("submit", function (e) {
        e.preventDefault();

        const form = $(this);
        const button = $("#btnUpdateClassSubject");
        const id = form.data("id");

        if (!id) {
            showClassSubjectAlert("Class Subject ID not found.", "danger");
            return;
        }

        clearClassSubjectAlert();
        clearValidationErrors(form);

        const originalButton = button.html();

        button.prop("disabled", true).html(`
            <span class="spinner-border spinner-border-sm me-1"></span>
            Updating...
        `);

        const formData = new FormData(this);

        // Use function from class_subject_api.js
        updateClassSubject(id, formData)
            .done(function (response) {
                window.location.href =
                    "/class-subjects?class_type=" +
                    (form.find('[name="class_type"]').val() || "KH");
            })

            .fail(function (xhr) {
                console.error("UPDATE CLASS SUBJECT ERROR:", xhr);

                if (xhr.status === 422) {
                    showValidationErrors(form, xhr);
                    return;
                }

                showClassSubjectAlert(
                    xhr.responseJSON?.message ||
                        "Unable to update class subjects.",
                    "danger",
                );
            })

            .always(function () {
                button.prop("disabled", false).html(originalButton);
            });
    });
});
