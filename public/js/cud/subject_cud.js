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
    // LOAD SUBJECTS
    // ==========================================

    function loadSubjects() {
        const filters = {
            search: $("#subjectSearch").val() || "",
            class_type_id: $("#classTypeFilter").val() || "",
            status: $("#subjectStatusFilter").val() || "",
        };

        const tbody = $("#subjectTableBody");

        tbody.html(`
            <tr>
                <td colspan="5" class="text-center py-4">
                    <div class="spinner-border spinner-border-sm text-primary me-2"></div>
                    Loading subjects...
                </td>
            </tr>
        `);

        getSubjects(filters)
            .done(function (response) {
                if (response.success) {
                    displaySubjects(response.data || []);
                } else {
                    showSubjectTableMessage("Unable to load subjects.");
                }
            })

            .fail(function (xhr) {
                console.error("Subject Load Error:", xhr.responseText);

                showSubjectTableMessage(
                    xhr.responseJSON?.message || "Failed to load subjects.",
                );
            });
    }

    // ==========================================
    // DISPLAY SUBJECTS
    // ==========================================

    function displaySubjects(subjects) {
        const tbody = $("#subjectTableBody");

        tbody.empty();

        if (!subjects || subjects.length === 0) {
            showSubjectTableMessage("No subjects found.");

            $("#subjectTotal").text("0 Subjects");

            return;
        }

        $("#subjectTotal").text(subjects.length + " Subjects");

        $.each(subjects, function (index, subject) {
            const row = $("<tr>");

            // NO.
            $("<td>")
                .addClass("text-center")
                .text(index + 1)
                .appendTo(row);

            // SUBJECT NAME
            $("<td>")
                .text(subject.subject_name || "")
                .appendTo(row);

            // CLASS TYPE
            $("<td>")
                .text(subject.class_type?.name || "N/A")
                .appendTo(row);

            // STATUS
            const isActive =
                subject.status === true ||
                subject.status === 1 ||
                subject.status === "1";

            const statusBadge = isActive
                ? '<span class="badge bg-success">Active</span>'
                : '<span class="badge bg-secondary">Inactive</span>';

            $("<td>").addClass("text-center").html(statusBadge).appendTo(row);

            // ACTION
            const actionCell = $("<td>").addClass("text-center");

            const editButton = $("<a>")
                .attr(
                    "href",
                    "/subjects/" +
                        encodeURIComponent(subject.subject_id) +
                        "/edit",
                )
                .addClass("btn btn-sm btn-warning me-1")
                .attr("title", "Edit")
                .html('<i class="bi bi-pencil-square"></i>');

            const deleteButton = $("<button>")
                .attr("type", "button")
                .addClass("btn btn-sm btn-danger")
                .attr("title", "Delete")
                .html('<i class="bi bi-trash"></i>')
                .on("click", function () {
                    removeSubject(subject.subject_id);
                });

            actionCell.append(editButton, deleteButton);

            row.append(actionCell);

            tbody.append(row);
        });
    }

    // ==========================================
    // TABLE MESSAGE
    // ==========================================

    function showSubjectTableMessage(message) {
        $("#subjectTableBody").html("");

        const row = $("<tr>");

        $("<td>")
            .attr("colspan", 5)
            .addClass("text-center text-muted py-4")
            .text(message)
            .appendTo(row);

        $("#subjectTableBody").append(row);
    }

    // ==========================================
    // SEARCH SUBJECT
    // ==========================================

    $("#subjectSearch").on("input", function () {
        loadSubjects();
    });

    // ==========================================
    // FILTER CLASS TYPE
    // ==========================================

    $("#classTypeFilter").on("change", function () {
        loadSubjects();
    });

    // ==========================================
    // FILTER STATUS
    // ==========================================

    $("#subjectStatusFilter").on("change", function () {
        loadSubjects();
    });

    // ==========================================
    // RESET FILTER
    // ==========================================

    $("#resetSubjectFilter").on("click", function () {
        $("#subjectSearch").val("");
        $("#classTypeFilter").val("");
        $("#subjectStatusFilter").val("");

        loadSubjects();
    });

    // ==========================================
    // INITIAL LOAD
    // ==========================================

    if ($("#subjectTableBody").length) {
        loadSubjects();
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

    // DELETE REQUEST
    function executeDelete() {
        return deleteSubject(id);
    }

    // FALLBACK CONFIRM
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

    // SWEETALERT2 CONFIRM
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
