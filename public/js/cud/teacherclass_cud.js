
$(document).ready(function () {

    // ==========================================
    // UPDATE TEACHER CLASS
    // ==========================================

    $("#teacherClassEditForm").on("submit", function (e) {
        e.preventDefault();

        let form = $(this);
        let id = $("#teacher_class_id").val();
        let data = new FormData(form[0]);
        let button = $("#btnUpdateTeacherClass");
        let originalText = button.html();

        if (!id) {
            Swal.fire({
                icon: "error",
                title: "បរាជ័យ",
                text: "រកមិនឃើញលេខសម្គាល់ការចាត់ថ្នាក់គ្រូបង្រៀនទេ។",
            });
            return;
        }

        button.prop("disabled", true).html("កំពុងកែប្រែ...");

        updateTeacherClass(id, data)
            .done(function (response) {
                Swal.fire({
                    icon: "success",
                    title: "ជោគជ័យ",
                    text: response.message ||
                        "កែប្រែការចាត់ថ្នាក់គ្រូបង្រៀនបានជោគជ័យ។",
                    timer: 1500,
                    showConfirmButton: false,
                }).then(function () {
                    window.location.href = "/teacher-class";
                });
            })
            .fail(function (xhr) {
                let message =
                    xhr.responseJSON?.message ||
                    "មិនអាចកែប្រែទិន្នន័យបានទេ។";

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
    // BULK ASSIGN TEACHERS
    // ==========================================

    $("#bulkTeacherForm").on("submit", function (e) {
        e.preventDefault();

        let form = $(this);
        let button = $("#btnBulkAssign");

        let academicYear = $("#academic_year_id").val();
        let schoolClass = $("#schoolclass_id").val();
        let classType = form.find('input[name="class_type"]').val();

        let selectedTeachers = form.find(
            'input[name="teacher_ids[]"]:checked:not(:disabled)'
        );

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

        if (selectedTeachers.length === 0) {
            Swal.fire({
                icon: "warning",
                title: "សូមជ្រើសរើសគ្រូ",
                text: "សូមជ្រើសរើសគ្រូបង្រៀនយ៉ាងតិចម្នាក់។",
            });
            return;
        }

        let data = new FormData();

        data.append("class_type", classType);
        data.append("academic_year_id", academicYear);
        data.append("schoolclass_id", schoolClass);

        selectedTeachers.each(function () {
            let teacherId = $.trim($(this).val());

            if (teacherId !== "") {
                data.append("teacher_ids[]", teacherId);
            }
        });

        let teacherIds = data.getAll("teacher_ids[]");

        if (teacherIds.length === 0) {
            Swal.fire({
                icon: "warning",
                title: "មិនមានលេខសម្គាល់គ្រូបង្រៀន",
                text: "សូមពិនិត្យលេខសម្គាល់គ្រូបង្រៀនម្តងទៀត។",
            });
            return;
        }

        Swal.fire({
            title: "តើអ្នកប្រាកដទេ?",
            text: `តើអ្នកចង់ចាត់គ្រូបង្រៀន ${teacherIds.length} នាក់ចូលថ្នាក់នេះមែនទេ?`,
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "បាទ/ចាស ចាត់ថ្នាក់",
            cancelButtonText: "បោះបង់",
            reverseButtons: true,
        }).then(function (result) {

            if (!result.isConfirmed) return;

            let originalText = button.html();

            button.prop("disabled", true).html("កំពុងចាត់ថ្នាក់...");

            storeBulkTeacherClass(data)
                .done(function (response) {

                    let created = Number(response.created || 0);
                    let skipped = Number(response.skipped || 0);

                    let message =
                        `បានចាត់គ្រូបង្រៀនជោគជ័យ ${created} នាក់។`;

                    if (skipped > 0) {
                        message +=
                            `\nបានរំលង ${skipped} នាក់ ព្រោះបានចាត់ថ្នាក់នេះរួចហើយ។`;
                    }

                    Swal.fire({
                        icon: "success",
                        title: "ជោគជ័យ",
                        text: message,
                        confirmButtonText: "យល់ព្រម",
                    }).then(function () {

                        let url = "/teacher-class";

                        url += "?class_type=" +
                            encodeURIComponent(classType);

                        url += "&academic_year_id=" +
                            encodeURIComponent(academicYear);

                        url += "&schoolclass_id=" +
                            encodeURIComponent(schoolClass);

                        window.location.href = url;
                    });
                })
                .fail(function (xhr) {

                    let message =
                        xhr.responseJSON?.message ||
                        "មិនអាចចាត់ថ្នាក់គ្រូបង្រៀនបានទេ។";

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
    });

});


// ==========================================
// DELETE TEACHER CLASS
// ==========================================

function removeTeacherClass(id) {

    Swal.fire({
        title: "តើអ្នកប្រាកដទេ?",
        text: "តើអ្នកចង់លុបការចាត់ថ្នាក់គ្រូបង្រៀននេះមែនទេ?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "បាទ/ចាស លុប",
        cancelButtonText: "បោះបង់",
        reverseButtons: true,
    }).then(function (result) {

        if (!result.isConfirmed) return;

        deleteTeacherClass(id)
            .done(function (response) {

                Swal.fire({
                    icon: "success",
                    title: "ជោគជ័យ",
                    text: response.message ||
                        "លុបការចាត់ថ្នាក់គ្រូបង្រៀនបានជោគជ័យ។",
                    timer: 1500,
                    showConfirmButton: false,
                }).then(function () {
                    window.location.reload();
                });
            })
            .fail(function (xhr) {

                let message =
                    xhr.responseJSON?.message ||
                    "មិនអាចលុបទិន្នន័យបានទេ។";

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
            });
    });
}
