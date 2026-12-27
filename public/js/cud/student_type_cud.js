/*
|--------------------------------------------------------------------------
| STUDENT TYPE CRUD
|--------------------------------------------------------------------------
*/

function initStudentTypePage() {
    // =====================
    // LOAD STUDENT TYPES
    // =====================

    function loadStudentTypes() {
        if ($("#studentTypeTable").length === 0) {
            return;
        }

        getStudentTypes()
            .done(function (data) {
                let rows = "";

                if (!data || data.length === 0) {
                    rows = `
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                មិនមានទិន្នន័យប្រភេទសិស្សទេ
                            </td>
                        </tr>
                    `;
                } else {
                    data.forEach(function (item, index) {
                        let studentsCount = Number(item.students_count || 0);

                        let deleteButton = "";

                        // STUDENT TYPE IS IN USE
                        if (studentsCount > 0) {
                            deleteButton = `
                                <span class="student-type-delete-wrapper"
                                      title="មិនអាចលុបបានទេ ព្រោះមានសិស្សកំពុងប្រើប្រាស់ប្រភេទនេះ">

                                    <button type="button"
                                            class="btn student-type-delete-disabled"
                                            disabled
                                            aria-label="មិនអាចលុបបាន">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </span>
                            `;
                        } else {
                            // STUDENT TYPE IS NOT IN USE
                            deleteButton = `
                                <button type="button"
                                        class="btn student-type-delete-active btn-delete-student-type"
                                        data-id="${item.student_type_id}"
                                        data-name="${escapeStudentTypeAttribute(item.name)}"
                                        title="លុប">

                                    <i class="bi bi-trash"></i>

                                </button>
                            `;
                        }

                        rows += `
                            <tr>

                                <td class="text-center">
                                    ${index + 1}
                                </td>

                                <td>
                                    ${escapeStudentTypeText(item.name)}
                                </td>

                                <td class="student-type-actions">

                                    <a href="/student-types/${item.student_type_id}/edit"
                                       class="btn btn-warning"
                                       title="កែប្រែ">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    ${deleteButton}

                                </td>

                            </tr>
                        `;
                    });
                }

                $("#studentTypeTable").html(rows);
            })
            .fail(function () {
                $("#studentTypeTable").html(`
                    <tr>
                        <td colspan="3" class="text-center text-danger">
                            មិនអាចទាញយកទិន្នន័យបានទេ
                        </td>
                    </tr>
                `);
            });
    }

    // =====================
    // CREATE / UPDATE
    // =====================

    $("#studentTypeForm")
        .off("submit.studentType")
        .on("submit.studentType", function (e) {
            e.preventDefault();

            let form = $(this);
            let mode = form.data("mode");
            let id = $("#student_type_id").val();
            let data = form.serialize();
            let button = $("#btnSaveStudentType");

            button.prop("disabled", true);

            button.html(
                '<span class="spinner-border spinner-border-sm me-1"></span> កំពុងរក្សាទុក...',
            );

            $("#studentTypeErrors").addClass("d-none").text("");

            let request =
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

    // =====================
    // SEARCH
    // =====================

    $("#searchStudentType")
        .off("keyup.studentType")
        .on("keyup.studentType", function () {
            let value = $(this).val().toLowerCase();

            $("#studentTypeTable tr").filter(function () {
                $(this).toggle(
                    $(this).text().toLowerCase().indexOf(value) > -1,
                );
            });
        });

    // =====================
    // DELETE
    // =====================

    $(document)
        .off("click.studentType", ".btn-delete-student-type")
        .on("click.studentType", ".btn-delete-student-type", function () {
            let id = $(this).data("id");
            let name = $(this).attr("data-name");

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
                if (result.isConfirmed) {
                    deleteStudentType(id)
                        .done(function (response) {
                            Swal.fire({
                                toast: true,
                                position: "top-end",
                                icon: "success",
                                title: response.message || "លុបបានជោគជ័យ",
                                timer: 1500,
                                showConfirmButton: false,
                            });

                            loadStudentTypes();
                        })
                        .fail(function (xhr) {
                            Swal.fire({
                                title: "មានបញ្ហា",
                                text:
                                    xhr.responseJSON?.message ||
                                    "មិនអាចលុបទិន្នន័យបានទេ",
                                icon: "error",
                            });

                            // Reload to get the latest student count
                            loadStudentTypes();
                        });
                }
            });
        });

    // =====================
    // SHOW VALIDATION ERRORS
    // =====================

    function showStudentTypeErrors(xhr) {
        let message = "មានបញ្ហាកើតឡើង។";

        if (xhr.status === 422 && xhr.responseJSON?.errors) {
            message = Object.values(xhr.responseJSON.errors).flat().join("\n");
        } else if (xhr.responseJSON?.message) {
            message = xhr.responseJSON.message;
        }

        $("#studentTypeErrors").removeClass("d-none").text(message);
    }

    // =====================
    // ESCAPE HTML TEXT
    // =====================

    function escapeStudentTypeText(value) {
        return $("<div>")
            .text(value ?? "")
            .html();
    }

    // =====================
    // ESCAPE HTML ATTRIBUTE
    // =====================

    function escapeStudentTypeAttribute(value) {
        return $("<div>")
            .text(value ?? "")
            .html()
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#39;");
    }

    // =====================
    // INITIAL LOAD
    // =====================

    loadStudentTypes();
}

// =====================
// DOCUMENT READY
// =====================

$(document).ready(function () {
    initStudentTypePage();
});

// =====================
// TURBO DRIVE SUPPORT
// =====================

$(document)
    .off("turbo:load.studentType")
    .on("turbo:load.studentType", function () {
        initStudentTypePage();
    });
