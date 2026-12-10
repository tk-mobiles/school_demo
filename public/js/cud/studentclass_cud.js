$(document).ready(function () {
    // ==========================================
    // CREATE STUDENT CLASS
    // ==========================================
    $("#studentClassCreateForm").on("submit", function (e) {
        e.preventDefault();

        let form = this;
        let data = new FormData(form);
        let button = $("#btnSaveStudentClass");

        button.prop("disabled", true).html("កំពុងរក្សាទុក...");

        storeStudentClass(data)
            .done(function (response) {
                Swal.fire({
                    icon: "success",
                    title: "ជោគជ័យ",
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false,
                }).then(function () {
                    window.location.href = "/student-class";
                });
            })
            .fail(function (xhr) {
                let message =
                    xhr.responseJSON?.message || "មិនអាចរក្សាទុកទិន្នន័យបានទេ។";

                Swal.fire({
                    icon: "error",
                    title: "បរាជ័យ",
                    text: message,
                });

                button.prop("disabled", false).html("រក្សាទុក");
            });
    });

    // ==========================================
    // UPDATE STUDENT CLASS
    // ==========================================
    $("#studentClassEditForm").on("submit", function (e) {
        e.preventDefault();

        let form = this;
        let id = $("#student_class_id").val();
        let data = new FormData(form);
        let button = $("#btnUpdateStudentClass");

        button.prop("disabled", true).html("កំពុងកែប្រែ...");

        updateStudentClass(id, data)
            .done(function (response) {
                Swal.fire({
                    icon: "success",
                    title: "ជោគជ័យ",
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false,
                }).then(function () {
                    window.location.href = "/student-class";
                });
            })
            .fail(function (xhr) {
                let message =
                    xhr.responseJSON?.message || "មិនអាចកែប្រែទិន្នន័យបានទេ។";

                Swal.fire({
                    icon: "error",
                    title: "បរាជ័យ",
                    text: message,
                });

                button.prop("disabled", false).html("កែប្រែ");
            });
    });

    // ==========================================
    // BULK ASSIGN STUDENTS
    // ==========================================
    $("#bulkStudentForm").on("submit", function (e) {
        e.preventDefault();

        let form = this;
        let button = $("#saveAllBtn");

        let academicYear = $("#academicYear").val();
        let schoolClass = $("#schoolClass").val();
        let classType = form.querySelector('input[name="class_type"]')?.value;

        // GET CHECKED STUDENT IDS
        let selectedStudents = form.querySelectorAll(
            'input[name="student_ids[]"]:checked',
        );

        if (selectedStudents.length === 0) {
            Swal.fire({
                icon: "warning",
                title: "សូមជ្រើសរើសសិស្ស",
                text: "សូមជ្រើសរើសសិស្សយ៉ាងតិចម្នាក់។",
            });
            return;
        }

        if (!academicYear || !schoolClass || !classType) {
            Swal.fire({
                icon: "warning",
                title: "ទិន្នន័យមិនទាន់ពេញលេញ",
                text: "សូមជ្រើសរើសឆ្នាំសិក្សា និងថ្នាក់រៀន។",
            });
            return;
        }

        // BUILD NEW FORMDATA
        let data = new FormData();

        data.append("class_type", classType);
        data.append("academic_year_id", academicYear);
        data.append("schoolclass_id", schoolClass);

        // APPEND ONLY CHECKED STUDENTS
        selectedStudents.forEach(function (checkbox) {
            let studentId = checkbox.value.trim();

            if (studentId !== "") {
                data.append("student_ids[]", studentId);
            }
        });

        // CHECK FINAL STUDENT IDS
        let studentIds = data.getAll("student_ids[]");

        if (studentIds.length === 0) {
            Swal.fire({
                icon: "warning",
                title: "មិនមានលេខសម្គាល់សិស្ស",
                text: "សូមពិនិត្យលេខសម្គាល់សិស្សម្តងទៀត។",
            });
            return;
        }

        // CONFIRM BULK ASSIGN
        Swal.fire({
            title: "តើអ្នកប្រាកដទេ?",
            text: `តើអ្នកចង់ចាត់សិស្ស ${studentIds.length} នាក់ចូលថ្នាក់នេះមែនទេ?`,
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "បាទ/ចាស ចាត់ថ្នាក់",
            cancelButtonText: "បោះបង់",
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            button.prop("disabled", true).html("កំពុងចាត់ថ្នាក់...");

            storeBulkStudentClass(data)
                .done(function (response) {
                    Swal.fire({
                        icon: "success",
                        title: "ជោគជ័យ",
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false,
                    }).then(function () {
                        window.location.href =
                            "/student-class?class_type=" +
                            encodeURIComponent(classType) +
                            "&academic_year_id=" +
                            encodeURIComponent(academicYear);
                    });
                })
                .fail(function (xhr) {
                    let message =
                        xhr.responseJSON?.message ||
                        "មិនអាចចាត់ថ្នាក់សិស្សបានទេ។";

                    // SHOW VALIDATION ERRORS
                    if (xhr.responseJSON?.errors) {
                        let errors = Object.values(
                            xhr.responseJSON.errors,
                        ).flat();

                        message = errors.join("\n");
                    }

                    Swal.fire({
                        icon: "error",
                        title: "បរាជ័យ",
                        text: message,
                    });

                    button
                        .prop("disabled", false)
                        .html(
                            '<i class="bi bi-save me-1"></i> រក្សាទុកការចាត់ថ្នាក់',
                        );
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
    }).then(function (result) {
        if (result.isConfirmed) {
            deleteStudentClass(id)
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
                    let message =
                        xhr.responseJSON?.message || "មិនអាចលុបទិន្នន័យបានទេ។";

                    Swal.fire({
                        icon: "error",
                        title: "បរាជ័យ",
                        text: message,
                    });
                });
        }
    });
}
