$(document).ready(function () {
    // ==========================================
    // UPDATE STUDENT CLASS
    // ==========================================

    $("#studentClassEditForm").on("submit", function (e) {
        e.preventDefault();

        let form = $(this);
        let id = $("#student_class_id").val();
        let data = new FormData(form[0]);
        let button = $("#btnUpdateStudentClass");
        let originalText = button.html();

        if (!id) {
            Swal.fire({
                icon: "error",
                title: "បរាជ័យ",
                text: "រកមិនឃើញលេខសម្គាល់ការចាត់ថ្នាក់សិស្សទេ។",
            });

            return;
        }

        button.prop("disabled", true).html("កំពុងកែប្រែ...");

        updateStudentClass(id, data)
            .done(function (response) {
                Swal.fire({
                    icon: "success",
                    title: "ជោគជ័យ",
                    text:
                        response.message ||
                        "កែប្រែការចាត់ថ្នាក់សិស្សបានជោគជ័យ។",
                    timer: 1500,
                    showConfirmButton: false,
                }).then(function () {
                    window.location.href = "/student-class";
                });
            })
            .fail(function (xhr) {
                let message =
                    xhr.responseJSON?.message || "មិនអាចកែប្រែទិន្នន័យបានទេ។";

                if (xhr.responseJSON?.errors) {
                    message = Object.values(xhr.responseJSON.errors)
                        .flat()
                        .join("\n");
                }

                Swal.fire({
                    icon: "error",
                    title: "បរាជ័យ",
                    text: message,
                });
            })
            .always(function () {
                button.prop("disabled", false).html(originalText);
            });
    });

    // ==========================================
    // BULK ASSIGN STUDENTS
    // ==========================================

    $("#bulkStudentForm").on("submit", function (e) {
        e.preventDefault();

        let form = $(this);
        let button = $("#btnBulkAssign");

        // GET SELECTED VALUES
        let academicYear = $("#academic_year_id").val();
        let schoolClass = $("#schoolclass_id").val();
        let classType = form.find('input[name="class_type"]').val();

        // GET SELECTED STUDENTS
        let selectedStudents = form.find(
            'input[name="student_ids[]"]:checked:not(:disabled)',
        );

        // ==========================================
        // VALIDATION
        // ==========================================

        if (!classType) {
            Swal.fire({
                icon: "warning",
                title: "មិនទាន់ជ្រើសរើសប្រភេទថ្នាក់",
                text: "សូមត្រឡប់ទៅទំព័រមុន ហើយជ្រើសរើសប្រភេទថ្នាក់។",
            });

            return;
        }

        if (!academicYear || !schoolClass) {
            Swal.fire({
                icon: "warning",
                title: "ទិន្នន័យមិនទាន់ពេញលេញ",
                text: "សូមជ្រើសរើសឆ្នាំសិក្សា និងថ្នាក់រៀន។",
            });

            return;
        }

        if (selectedStudents.length === 0) {
            Swal.fire({
                icon: "warning",
                title: "សូមជ្រើសរើសសិស្ស",
                text: "សូមជ្រើសរើសសិស្សយ៉ាងតិចម្នាក់។",
            });

            return;
        }

        // ==========================================
        // PREPARE FORM DATA
        // ==========================================

        let data = new FormData();

        data.append("class_type", classType);
        data.append("academic_year_id", academicYear);
        data.append("schoolclass_id", schoolClass);

        selectedStudents.each(function () {
            let studentId = $.trim($(this).val());

            if (studentId !== "") {
                data.append("student_ids[]", studentId);
            }
        });

        let studentIds = data.getAll("student_ids[]");

        if (studentIds.length === 0) {
            Swal.fire({
                icon: "warning",
                title: "មិនមានលេខសម្គាល់សិស្ស",
                text: "សូមពិនិត្យលេខសម្គាល់សិស្សម្តងទៀត។",
            });

            return;
        }

        // ==========================================
        // CONFIRM ASSIGNMENT
        // ==========================================

        Swal.fire({
            title: "តើអ្នកប្រាកដទេ?",
            text: `តើអ្នកចង់ចាត់សិស្ស ${studentIds.length} នាក់ចូលថ្នាក់នេះមែនទេ?`,
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "បាទ/ចាស ចាត់ថ្នាក់",
            cancelButtonText: "បោះបង់",
            reverseButtons: true,
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            let originalText = button.html();

            button.prop("disabled", true).html("កំពុងចាត់ថ្នាក់...");

            // ==========================================
            // SEND AJAX REQUEST
            // ==========================================

            storeBulkStudentClass(data)
                .done(function (response) {
                    let created = Number(response.created || 0);
                    let skipped = Number(response.skipped || 0);

                    let message = `បានចាត់ថ្នាក់ជោគជ័យ ${created} នាក់។`;

                    if (skipped > 0) {
                        message += `\nបានរំលង ${skipped} នាក់ ព្រោះបានចាត់ប្រភេទថ្នាក់នេះរួចហើយ។`;
                    }

                    Swal.fire({
                        icon: "success",
                        title: "ជោគជ័យ",
                        text: message,
                        confirmButtonText: "យល់ព្រម",
                    }).then(function () {
                        // RETURN TO INDEX
                        // KEEP SELECTED FILTERS

                        let url = "/student-class";

                        url += "?class_type=" + encodeURIComponent(classType);

                        url +=
                            "&academic_year_id=" +
                            encodeURIComponent(academicYear);

                        url +=
                            "&schoolclass_id=" +
                            encodeURIComponent(schoolClass);

                        window.location.href = url;
                    });
                })
                .fail(function (xhr) {
                    let message =
                        xhr.responseJSON?.message ||
                        "មិនអាចចាត់ថ្នាក់សិស្សបានទេ។";

                    if (xhr.responseJSON?.errors) {
                        message = $.map(
                            xhr.responseJSON.errors,
                            function (errors) {
                                return errors;
                            },
                        ).join("\n");
                    }

                    Swal.fire({
                        icon: "error",
                        title: "បរាជ័យ",
                        text: message,
                    });
                })
                .always(function () {
                    button.prop("disabled", false).html(originalText);
                });
        });
    });
});

// ==========================================
// DELETE STUDENT CLASS
// ==========================================

function removeStudentClass(id) {
    Swal.fire({
        title: "តើអ្នកប្រាកដទេ?",
        text: "តើអ្នកចង់លុបការចាត់ថ្នាក់សិស្សនេះមែនទេ?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "បាទ/ចាស លុប",
        cancelButtonText: "បោះបង់",
        reverseButtons: true,
    }).then(function (result) {
        if (!result.isConfirmed) {
            return;
        }

        deleteStudentClass(id)
            .done(function (response) {
                Swal.fire({
                    icon: "success",
                    title: "ជោគជ័យ",
                    text: response.message || "លុបការចាត់ថ្នាក់សិស្សបានជោគជ័យ។",
                    timer: 1500,
                    showConfirmButton: false,
                }).then(function () {
                    window.location.reload();
                });
            })
            .fail(function (xhr) {
                let message =
                    xhr.responseJSON?.message || "មិនអាចលុបទិន្នន័យបានទេ។";

                if (xhr.responseJSON?.errors) {
                    message = $.map(xhr.responseJSON.errors, function (errors) {
                        return errors;
                    }).join("\n");
                }

                Swal.fire({
                    icon: "error",
                    title: "បរាជ័យ",
                    text: message,
                });
            });
    });
}
