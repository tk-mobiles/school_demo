$(document).ready(function () {
    /*
    |--------------------------------------------------------------------------
    | BULK FORM
    |--------------------------------------------------------------------------
    */

    StudentRoomCUD.initBulkForm();

    /*
    |--------------------------------------------------------------------------
    | EDIT FORM
    |--------------------------------------------------------------------------
    */

    StudentRoomCUD.initEditForm();
});

const StudentRoomCUD = {
    /*
    |--------------------------------------------------------------------------
    | BULK FORM
    |--------------------------------------------------------------------------
    */

    initBulkForm: function () {
        const $form = $("#studentRoomBulkForm");

        if (!$form.length) return;

        const $classType = $("#classTypeSelect");
        const $academicYear = $("#academicYearSelect");
        const $schoolClass = $("#schoolClassSelect");
        const $room = $("#roomSelect");
        const $studentList = $("#studentList");
        const $studentSearch = $("#studentSearch");
        const $selectedCount = $("#selectedCount");
        const $message = $("#studentListMessage");
        const $saveButton = $("#saveStudentRoomBtn");

        let students = [];

        let classRequest = null;
        let roomRequest = null;
        let studentRequest = null;

        let classRequestId = 0;
        let roomRequestId = 0;
        let studentRequestId = 0;

        /*
        |--------------------------------------------------------------------------
        | ESCAPE HTML
        |--------------------------------------------------------------------------
        */

        function escapeHtml(value) {
            return String(value ?? "").replace(/[&<>"']/g, function (char) {
                return {
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#039;",
                }[char];
            });
        }

        /*
        |--------------------------------------------------------------------------
        | SELECT OPTIONS
        |--------------------------------------------------------------------------
        */

        function setOptions($select, placeholder, data, valueKey, textKey) {
            let html = `<option value="">${escapeHtml(placeholder)}</option>`;

            $.each(data, function (_, item) {
                html += `
                    <option value="${escapeHtml(item[valueKey])}">
                        ${escapeHtml(item[textKey])}
                    </option>
                `;
            });

            $select.html(html);
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE SELECTED COUNT
        |--------------------------------------------------------------------------
        */

        function updateCount() {
            const count = $studentList.find(
                ".student-room-checkbox:checked",
            ).length;

            $selectedCount.text(count);
        }

        /*
        |--------------------------------------------------------------------------
        | RESET STUDENT LIST
        |--------------------------------------------------------------------------
        */

        function resetStudentList(text) {
            students = [];

            $studentList.html(`
                <div class="text-center text-muted py-5">
                    <i class="bi bi-info-circle fs-3"></i>
                    <p class="mt-2 mb-0">${escapeHtml(text)}</p>
                </div>
            `);

            $selectedCount.text("0");

            $message.text("");
        }

        /*
        |--------------------------------------------------------------------------
        | RENDER STUDENTS
        |--------------------------------------------------------------------------
        */

        function renderStudents() {
            const keyword = $.trim($studentSearch.val()).toLowerCase();

            const filtered = students.filter(function (item) {
                const student = item.student || {};

                const code = String(student.student_code || "").toLowerCase();
                const nameKh = String(student.name_kh || "").toLowerCase();
                const nameAr = String(student.name_arab || "").toLowerCase();

                return (
                    code.includes(keyword) ||
                    nameKh.includes(keyword) ||
                    nameAr.includes(keyword)
                );
            });

            const available = filtered.filter(function (item) {
                return !item.student_room;
            });

            if (!available.length) {
                $studentList.html(`
                    <div class="text-center text-muted py-5">
                        មិនមានសិស្សត្រូវនឹងការស្វែងរកទេ
                    </div>
                `);

                updateCount();

                return;
            }

            let html = "";

            $.each(available, function (_, item) {
                const student = item.student || {};

                html += `
                    <label class="student-item d-flex align-items-center gap-3">

                        <input
                            type="checkbox"
                            class="form-check-input student-room-checkbox"
                            name="student_class_ids[]"
                            value="${escapeHtml(item.student_class_id)}"
                        >

                        <div class="flex-grow-1">

                            <div class="fw-semibold">
                                ${escapeHtml(student.name_kh || "-")}
                            </div>

                            <div class="student-code">
                                ${escapeHtml(student.student_code || "-")}
                            </div>

                        </div>

                        <span class="badge bg-success-subtle text-success">
                            មិនទាន់ចាត់បន្ទប់
                        </span>

                    </label>
                `;
            });

            $studentList.html(html);

            updateCount();
        }

        /*
        |--------------------------------------------------------------------------
        | LOAD SCHOOL CLASSES
        |--------------------------------------------------------------------------
        */

        function loadSchoolClasses() {
            const type = $classType.val();

            classRequestId++;

            const requestId = classRequestId;

            if (classRequest) {
                classRequest.abort();

                classRequest = null;
            }

            if (roomRequest) {
                roomRequest.abort();

                roomRequest = null;
            }

            if (studentRequest) {
                studentRequest.abort();

                studentRequest = null;
            }

            $schoolClass.html('<option value="">ជ្រើសថ្នាក់រៀន</option>');

            $room.html('<option value="">ជ្រើសថ្នាក់រៀនជាមុន</option>');

            $room.prop("disabled", true);

            resetStudentList("សូមជ្រើសថ្នាក់រៀន និងឆ្នាំសិក្សា");

            if (!type) return;

            classRequest = getStudentRoomSchoolClasses(type);

            classRequest
                .done(function (data) {
                    if (requestId !== classRequestId) return;

                    setOptions(
                        $schoolClass,
                        "ជ្រើសថ្នាក់រៀន",
                        data,
                        "schoolclass_id",
                        "class_name",
                    );
                })
                .fail(function (xhr, status) {
                    if (status === "abort") return;

                    if (requestId !== classRequestId) return;

                    $schoolClass.html(
                        '<option value="">មិនអាចទាញថ្នាក់បាន</option>',
                    );
                });
        }

        /*
        |--------------------------------------------------------------------------
        | LOAD ROOMS
        |--------------------------------------------------------------------------
        */

        function loadRooms() {
            const classId = $schoolClass.val();

            roomRequestId++;

            const requestId = roomRequestId;

            if (roomRequest) {
                roomRequest.abort();

                roomRequest = null;
            }

            $room.html('<option value="">ជ្រើសបន្ទប់</option>');

            $room.prop("disabled", true);

            if (!classId) {
                $room.html('<option value="">ជ្រើសថ្នាក់រៀនជាមុន</option>');

                return;
            }

            roomRequest = getStudentRoomRooms(classId);

            roomRequest
                .done(function (data) {
                    if (requestId !== roomRequestId) return;

                    setOptions(
                        $room,
                        "ជ្រើសបន្ទប់",
                        data,
                        "room_id",
                        "room_name",
                    );

                    $room.prop("disabled", false);
                })
                .fail(function (xhr, status) {
                    if (status === "abort") return;

                    if (requestId !== roomRequestId) return;

                    $room.html('<option value="">មិនអាចទាញបន្ទប់បាន</option>');
                });
        }

        /*
        |--------------------------------------------------------------------------
        | LOAD STUDENTS
        |--------------------------------------------------------------------------
        */

        function loadStudents() {
            const classId = $schoolClass.val();

            const yearId = $academicYear.val();

            studentRequestId++;

            const requestId = studentRequestId;

            if (studentRequest) {
                studentRequest.abort();

                studentRequest = null;
            }

            if (!classId || !yearId) {
                resetStudentList("សូមជ្រើសឆ្នាំសិក្សា និងថ្នាក់រៀនជាមុន");

                return;
            }

            resetStudentList("កំពុងទាញបញ្ជីសិស្ស...");

            studentRequest = getStudentRoomStudents(classId, yearId);

            studentRequest
                .done(function (data) {
                    if (requestId !== studentRequestId) return;

                    students = data;

                    const available = students.filter(function (item) {
                        return !item.student_room;
                    });

                    if (!available.length) {
                        resetStudentList(
                            "សិស្សទាំងអស់ក្នុងថ្នាក់នេះបានចាត់បន្ទប់រួចហើយ",
                        );

                        $message.text(
                            `សិស្សសរុប ${students.length} នាក់ | មិនទាន់ចាត់បន្ទប់ 0 នាក់`,
                        );

                        return;
                    }

                    renderStudents();

                    $message.text(
                        `សិស្សសរុប ${students.length} នាក់ | មិនទាន់ចាត់បន្ទប់ ${available.length} នាក់`,
                    );
                })
                .fail(function (xhr, status) {
                    if (status === "abort") return;

                    if (requestId !== studentRequestId) return;

                    resetStudentList(
                        xhr.responseJSON?.message || "មិនអាចទាញបញ្ជីសិស្សបានទេ",
                    );
                });
        }

        /*
        |--------------------------------------------------------------------------
        | CLASS TYPE CHANGE
        |--------------------------------------------------------------------------
        */

        $classType.on("change", function () {
            loadSchoolClasses();
        });

        /*
        |--------------------------------------------------------------------------
        | ACADEMIC YEAR CHANGE
        |--------------------------------------------------------------------------
        */

        $academicYear.on("change", function () {
            loadStudents();
        });

        /*
        |--------------------------------------------------------------------------
        | SCHOOL CLASS CHANGE
        |--------------------------------------------------------------------------
        */

        $schoolClass.on("change", function () {
            loadRooms();

            loadStudents();
        });

        /*
        |--------------------------------------------------------------------------
        | STUDENT SEARCH - IMMEDIATE
        |--------------------------------------------------------------------------
        */

        $studentSearch.on("input", function () {
            renderStudents();
        });

        /*
        |--------------------------------------------------------------------------
        | CHECKBOX CHANGE
        |--------------------------------------------------------------------------
        */

        $studentList.on("change", ".student-room-checkbox", function () {
            updateCount();
        });

        /*
        |--------------------------------------------------------------------------
        | SELECT ALL
        |--------------------------------------------------------------------------
        */

        $("#selectAllStudents").on("click", function () {
            $studentList.find(".student-room-checkbox").prop("checked", true);

            updateCount();
        });

        /*
        |--------------------------------------------------------------------------
        | CLEAR ALL
        |--------------------------------------------------------------------------
        */

        $("#clearAllStudents").on("click", function () {
            $studentList.find(".student-room-checkbox").prop("checked", false);

            updateCount();
        });

        /*
        |--------------------------------------------------------------------------
        | BULK SAVE
        |--------------------------------------------------------------------------
        */

        $form.on("submit", function (event) {
            event.preventDefault();

            const classId = $schoolClass.val();

            const yearId = $academicYear.val();

            const roomId = $room.val();

            const $checked = $studentList.find(
                ".student-room-checkbox:checked",
            );

            if (!yearId || !classId || !roomId) {
                Swal.fire(
                    "សូមពិនិត្យព័ត៌មាន",
                    "សូមជ្រើសឆ្នាំសិក្សា ថ្នាក់រៀន និងបន្ទប់។",
                    "warning",
                );

                return;
            }

            if (!$checked.length) {
                Swal.fire(
                    "សូមជ្រើសសិស្ស",
                    "សូមជ្រើសសិស្សយ៉ាងហោចណាស់ម្នាក់។",
                    "warning",
                );

                return;
            }

            const data = new FormData();

            data.append("schoolclass_id", classId);

            data.append("academic_year_id", yearId);

            data.append("room_id", roomId);

            $checked.each(function () {
                data.append("student_class_ids[]", $(this).val());
            });

            Swal.fire({
                title: "បញ្ជាក់ការចាត់បន្ទប់",

                text: `តើអ្នកចង់ចាត់សិស្ស ${$checked.length} នាក់ចូលបន្ទប់នេះមែនទេ?`,

                icon: "question",

                showCancelButton: true,

                confirmButtonText: "យល់ព្រម",

                cancelButtonText: "បោះបង់",

                reverseButtons: true,
            }).then(function (result) {
                if (!result.isConfirmed) return;

                $saveButton.prop("disabled", true);

                $saveButton.html(
                    '<span class="spinner-border spinner-border-sm me-2"></span>កំពុងរក្សាទុក...',
                );

                storeBulkStudentRoom(data)
                    .done(function (response) {
                        Swal.fire({
                            icon: "success",

                            title: "ជោគជ័យ",

                            text: response.message,

                            confirmButtonText: "យល់ព្រម",
                        }).then(function () {
                            window.location.href =
                                window.STUDENT_ROOM_CONFIG.indexUrl +
                                "?class_type=" +
                                encodeURIComponent($classType.val()) +
                                "&academic_year_id=" +
                                encodeURIComponent(yearId);
                        });
                    })

                    .fail(function (xhr) {
                        let errorMessage =
                            xhr.responseJSON?.message ||
                            "មានបញ្ហាក្នុងការរក្សាទុកទិន្នន័យ។";

                        if (xhr.responseJSON?.errors) {
                            errorMessage = Object.values(
                                xhr.responseJSON.errors,
                            )
                                .flat()
                                .join("\n");
                        }

                        Swal.fire("មិនអាចរក្សាទុកបានទេ", errorMessage, "error");

                        $saveButton.prop("disabled", false);

                        $saveButton.html(
                            '<i class="bi bi-save me-1"></i> រក្សាទុកការចាត់បន្ទប់',
                        );
                    });
            });
        });

        /*
        |--------------------------------------------------------------------------
        | INITIAL LOAD
        |--------------------------------------------------------------------------
        */

        loadSchoolClasses();
    },

    /*
    |--------------------------------------------------------------------------
    | EDIT FORM
    |--------------------------------------------------------------------------
    */

    initEditForm: function () {
        const $form = $("#studentRoomEditForm");

        if (!$form.length) return;

        $form.on("submit", function (event) {
            event.preventDefault();

            const id = window.STUDENT_ROOM_CONFIG.studentRoomId;

            const data = new FormData(this);

            const $button = $("#updateStudentRoomBtn");

            if (!data.get("room_id")) {
                Swal.fire(
                    "សូមជ្រើសបន្ទប់",
                    "សូមជ្រើសបន្ទប់ដែលត្រូវកែប្រែ។",
                    "warning",
                );

                return;
            }

            Swal.fire({
                title: "បញ្ជាក់ការកែប្រែ",

                text: "តើអ្នកចង់កែប្រែបន្ទប់សិស្សនេះមែនទេ?",

                icon: "question",

                showCancelButton: true,

                confirmButtonText: "យល់ព្រម",

                cancelButtonText: "បោះបង់",

                reverseButtons: true,
            }).then(function (result) {
                if (!result.isConfirmed) return;

                $button.prop("disabled", true);

                $button.html(
                    '<span class="spinner-border spinner-border-sm me-2"></span>កំពុងរក្សាទុក...',
                );

                updateStudentRoom(id, data)
                    .done(function (response) {
                        Swal.fire("ជោគជ័យ", response.message, "success").then(
                            function () {
                                window.location.href =
                                    window.STUDENT_ROOM_CONFIG.indexUrl +
                                    "?class_type=" +
                                    encodeURIComponent(
                                        window.STUDENT_ROOM_CONFIG.classType,
                                    ) +
                                    "&academic_year_id=" +
                                    encodeURIComponent(
                                        window.STUDENT_ROOM_CONFIG
                                            .academicYearId,
                                    );
                            },
                        );
                    })

                    .fail(function (xhr) {
                        const errorMessage =
                            xhr.responseJSON?.message ||
                            "មិនអាចកែប្រែទិន្នន័យបានទេ។";

                        Swal.fire("បរាជ័យ", errorMessage, "error");

                        $button.prop("disabled", false);

                        $button.html(
                            '<i class="bi bi-save me-1"></i> រក្សាទុកការកែប្រែ',
                        );
                    });
            });
        });
    },
};

/*
|--------------------------------------------------------------------------
| DELETE STUDENT ROOM
|--------------------------------------------------------------------------
*/

function removeStudentRoom(id) {
    Swal.fire({
        title: "តើអ្នកចង់លុបទេ?",

        text: "ការចាត់បន្ទប់របស់សិស្សនេះនឹងត្រូវលុប។",

        icon: "warning",

        showCancelButton: true,

        confirmButtonText: "លុប",

        cancelButtonText: "បោះបង់",

        confirmButtonColor: "#d33",

        reverseButtons: true,
    }).then(function (result) {
        if (!result.isConfirmed) return;

        deleteStudentRoom(id)
            .done(function (response) {
                Swal.fire("ជោគជ័យ", response.message, "success").then(
                    function () {
                        window.location.reload();
                    },
                );
            })

            .fail(function (xhr) {
                Swal.fire(
                    "បរាជ័យ",
                    xhr.responseJSON?.message || "មិនអាចលុបទិន្នន័យបានទេ។",
                    "error",
                );
            });
    });
}
