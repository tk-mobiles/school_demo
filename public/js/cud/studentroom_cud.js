const StudentRoomCUD = {
    // =========================
    // BULK FORM
    // =========================
    initBulkForm: function () {
        const form = document.getElementById("studentRoomBulkForm");

        if (!form) return;

        const classType = document.getElementById("classTypeSelect");
        const academicYear = document.getElementById("academicYearSelect");
        const schoolClass = document.getElementById("schoolClassSelect");
        const room = document.getElementById("roomSelect");
        const studentList = document.getElementById("studentList");
        const studentSearch = document.getElementById("studentSearch");
        const selectedCount = document.getElementById("selectedCount");
        const message = document.getElementById("studentListMessage");
        const saveButton = document.getElementById("saveStudentRoomBtn");

        let students = [];

        const escapeHtml = function (value) {
            return String(value ?? "").replace(/[&<>"']/g, function (char) {
                return {
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#039;",
                }[char];
            });
        };

        const updateCount = function () {
            const count = studentList.querySelectorAll(
                ".student-room-checkbox:checked",
            ).length;

            selectedCount.textContent = count;
        };

        const resetStudentList = function (text) {
            students = [];

            studentList.innerHTML = `
                <div class="text-center text-muted py-5">
                    <i class="bi bi-info-circle fs-3"></i>
                    <p class="mt-2 mb-0">${escapeHtml(text)}</p>
                </div>
            `;

            selectedCount.textContent = "0";
            message.textContent = "";
        };

        const renderStudents = function () {
            const keyword = studentSearch.value.trim().toLowerCase();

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

            if (!filtered.length) {
                studentList.innerHTML = `
                    <div class="text-center text-muted py-5">
                        មិនមានសិស្សត្រូវនឹងការស្វែងរកទេ
                    </div>
                `;

                updateCount();
                return;
            }

            studentList.innerHTML = filtered
                .map(function (item) {
                    const student = item.student || {};
                    const assigned = item.student_room;

                    if (assigned) return "";

                    return `
                    <label class="student-item d-flex align-items-center gap-3">
                        <input
                            type="checkbox"
                            class="form-check-input student-room-checkbox"
                            name="student_class_ids[]"
                            value="${item.student_class_id}"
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
                })
                .join("");

            updateCount();
        };

        const loadSchoolClasses = function () {
            const type = classType.value;

            schoolClass.innerHTML =
                '<option value="">កំពុងទាញទិន្នន័យ...</option>';
            room.innerHTML = '<option value="">ជ្រើសថ្នាក់រៀនជាមុន</option>';
            room.disabled = true;

            resetStudentList("សូមជ្រើសថ្នាក់រៀន និងឆ្នាំសិក្សា");

            if (!type) {
                schoolClass.innerHTML =
                    '<option value="">ជ្រើសថ្នាក់រៀន</option>';
                return;
            }

            getStudentRoomSchoolClasses(type)
                .done(function (data) {
                    schoolClass.innerHTML =
                        '<option value="">ជ្រើសថ្នាក់រៀន</option>';

                    data.forEach(function (item) {
                        schoolClass.insertAdjacentHTML(
                            "beforeend",
                            `
                            <option value="${item.schoolclass_id}">
                                ${escapeHtml(item.class_name)}
                            </option>
                        `,
                        );
                    });
                })
                .fail(function () {
                    schoolClass.innerHTML =
                        '<option value="">មិនអាចទាញថ្នាក់បាន</option>';
                });
        };

        const loadRooms = function () {
            const classId = schoolClass.value;

            room.innerHTML = '<option value="">កំពុងទាញបន្ទប់...</option>';
            room.disabled = true;

            if (!classId) {
                room.innerHTML =
                    '<option value="">ជ្រើសថ្នាក់រៀនជាមុន</option>';
                return;
            }

            getStudentRoomRooms(classId)
                .done(function (data) {
                    room.innerHTML = '<option value="">ជ្រើសបន្ទប់</option>';

                    data.forEach(function (item) {
                        room.insertAdjacentHTML(
                            "beforeend",
                            `
                            <option value="${item.room_id}">
                                ${escapeHtml(item.room_name)}
                            </option>
                        `,
                        );
                    });

                    room.disabled = false;
                })
                .fail(function () {
                    room.innerHTML =
                        '<option value="">មិនអាចទាញបន្ទប់បាន</option>';
                });
        };

        const loadStudents = function () {
            const classId = schoolClass.value;
            const yearId = academicYear.value;

            if (!classId || !yearId) {
                resetStudentList("សូមជ្រើសឆ្នាំសិក្សា និងថ្នាក់រៀនជាមុន");
                return;
            }

            resetStudentList("កំពុងទាញបញ្ជីសិស្ស...");

            getStudentRoomStudents(classId, yearId)
                .done(function (data) {
                    students = data;

                    const available = students.filter(function (item) {
                        return !item.student_room;
                    });

                    if (!available.length) {
                        resetStudentList(
                            "សិស្សទាំងអស់ក្នុងថ្នាក់នេះបានចាត់បន្ទប់រួចហើយ",
                        );
                        return;
                    }

                    renderStudents();

                    message.textContent = `សិស្សសរុប ${students.length} នាក់ | មិនទាន់ចាត់បន្ទប់ ${available.length} នាក់`;
                })
                .fail(function (xhr) {
                    resetStudentList(
                        xhr.responseJSON?.message || "មិនអាចទាញបញ្ជីសិស្សបានទេ",
                    );
                });
        };

        classType.addEventListener("change", function () {
            loadSchoolClasses();
        });

        academicYear.addEventListener("change", function () {
            loadStudents();
        });

        schoolClass.addEventListener("change", function () {
            loadRooms();
            loadStudents();
        });

        studentSearch.addEventListener("input", renderStudents);

        studentList.addEventListener("change", function (event) {
            if (event.target.classList.contains("student-room-checkbox")) {
                updateCount();
            }
        });

        document
            .getElementById("selectAllStudents")
            .addEventListener("click", function () {
                studentList
                    .querySelectorAll(".student-room-checkbox")
                    .forEach(function (checkbox) {
                        checkbox.checked = true;
                    });

                updateCount();
            });

        document
            .getElementById("clearAllStudents")
            .addEventListener("click", function () {
                studentList
                    .querySelectorAll(".student-room-checkbox")
                    .forEach(function (checkbox) {
                        checkbox.checked = false;
                    });

                updateCount();
            });

        form.addEventListener("submit", function (event) {
            event.preventDefault();

            const classId = schoolClass.value;
            const yearId = academicYear.value;
            const roomId = room.value;

            const checked = studentList.querySelectorAll(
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

            if (!checked.length) {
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

            checked.forEach(function (checkbox) {
                data.append("student_class_ids[]", checkbox.value);
            });

            Swal.fire({
                title: "បញ្ជាក់ការចាត់បន្ទប់",
                text: `តើអ្នកចង់ចាត់សិស្ស ${checked.length} នាក់ចូលបន្ទប់នេះមែនទេ?`,
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "យល់ព្រម",
                cancelButtonText: "បោះបង់",
                reverseButtons: true,
            }).then(function (result) {
                if (!result.isConfirmed) return;

                saveButton.disabled = true;
                saveButton.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span>កំពុងរក្សាទុក...';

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
                                encodeURIComponent(classType.value) +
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

                        saveButton.disabled = false;
                        saveButton.innerHTML =
                            '<i class="bi bi-save me-1"></i> រក្សាទុកការចាត់បន្ទប់';
                    });
            });
        });

        // Initial load
        loadSchoolClasses();
    },

    // =========================
    // EDIT FORM
    // =========================
    initEditForm: function () {
        const form = document.getElementById("studentRoomEditForm");

        if (!form) return;

        form.addEventListener("submit", function (event) {
            event.preventDefault();

            const id = window.STUDENT_ROOM_CONFIG.studentRoomId;
            const data = new FormData(form);
            const button = document.getElementById("updateStudentRoomBtn");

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

                button.disabled = true;
                button.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span>កំពុងរក្សាទុក...';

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

                        button.disabled = false;
                        button.innerHTML =
                            '<i class="bi bi-save me-1"></i> រក្សាទុកការកែប្រែ';
                    });
            });
        });
    },
};

// =========================
// DELETE
// =========================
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
