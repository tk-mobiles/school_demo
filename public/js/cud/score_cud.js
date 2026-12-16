$(document).ready(function () {
    // ==========================================
    // COMMON FUNCTIONS
    // ==========================================

    function escapeHtml(value) {
        return $("<div>")
            .text(value ?? "")
            .html();
    }

    function showSuccess(message) {
        Swal.fire({
            icon: "success",
            title: "Success",
            text: message,
            timer: 1800,
            showConfirmButton: false,
        });
    }

    function showError(message) {
        Swal.fire({
            icon: "error",
            title: "Error",
            text: message,
        });
    }

    function getErrorMessage(xhr) {
        if (xhr.responseJSON?.errors) {
            return Object.values(xhr.responseJSON.errors).flat().join("\n");
        }

        return xhr.responseJSON?.message || "Something went wrong.";
    }

    function normalizeList(response, keys = []) {
        if (Array.isArray(response)) {
            return response;
        }

        for (const key of keys) {
            if (Array.isArray(response?.[key])) {
                return response[key];
            }
        }

        if (Array.isArray(response?.data)) {
            return response.data;
        }

        return [];
    }

    // ==========================================
    // CREATE PAGE
    // ==========================================

    let loadedSubjects = [];
    let loadedStudents = [];

    function resetSelect(selector, placeholder) {
        $(selector)
            .html(`<option value="">${placeholder}</option>`)
            .prop("disabled", true);
    }

    function resetScoreSheet() {
        $("#scoreSheetCard").hide();

        $("#scoreTableHeader").html(`
            <th>No.</th>
            <th>Student Code</th>
            <th>Student Name</th>
            <th>Total</th>
        `);

        $("#scoreTableBody").html(`
            <tr>
                <td colspan="4" class="text-center text-muted py-4">
                    No students loaded.
                </td>
            </tr>
        `);

        $("#scoreTableFooter").html(`
            <th colspan="3" class="text-end">Total Students</th>
            <th id="totalStudents">0</th>
        `);

        $("#totalStudentsSummary").text(0);
        $("#totalSubjects").text(0);

        loadedSubjects = [];
        loadedStudents = [];
    }

    // CLASS TYPE CHANGE
    $("#class_type_id").on("change", function () {
        const classTypeId = $(this).val();

        resetSelect("#classlevel_id", "Select Class Level");
        resetSelect("#schoolclass_id", "Select School Class");
        resetSelect("#room_id", "Select Room");
        resetScoreSheet();

        if (!classTypeId) {
            return;
        }

        $("#classlevel_id").prop("disabled", true);

        getScoreClassLevels(classTypeId)
            .done(function (response) {
                const levels = normalizeList(response, [
                    "classLevels",
                    "class_levels",
                    "levels",
                ]);

                let options = '<option value="">Select Class Level</option>';

                levels.forEach(function (level) {
                    options += `
                        <option value="${level.classlevel_id}">
                            ${escapeHtml(level.level_name)}
                        </option>
                    `;
                });

                $("#classlevel_id").html(options).prop("disabled", false);
            })
            .fail(function (xhr) {
                showError(getErrorMessage(xhr));
            });
    });

    // CLASS LEVEL CHANGE
    $("#classlevel_id").on("change", function () {
        const classLevelId = $(this).val();
        const classTypeId = $("#class_type_id").val();

        resetSelect("#schoolclass_id", "Select School Class");
        resetSelect("#room_id", "Select Room");
        resetScoreSheet();

        if (!classLevelId || !classTypeId) {
            return;
        }

        getScoreSchoolClasses({
            class_type_id: classTypeId,
            classlevel_id: classLevelId,
        })
            .done(function (response) {
                const classes = normalizeList(response, [
                    "schoolClasses",
                    "school_classes",
                    "classes",
                ]);

                let options = '<option value="">Select School Class</option>';

                classes.forEach(function (schoolClass) {
                    options += `
                        <option value="${schoolClass.schoolclass_id}">
                            ${escapeHtml(schoolClass.class_name)}
                        </option>
                    `;
                });

                $("#schoolclass_id").html(options).prop("disabled", false);
            })
            .fail(function (xhr) {
                showError(getErrorMessage(xhr));
            });
    });

    // SCHOOL CLASS CHANGE
    $("#schoolclass_id").on("change", function () {
        const schoolClassId = $(this).val();

        resetSelect("#room_id", "Select Room");
        resetScoreSheet();

        if (!schoolClassId) {
            return;
        }

        getScoreRooms({
            schoolclass_id: schoolClassId,
        })
            .done(function (response) {
                const rooms = normalizeList(response, ["rooms"]);

                let options = '<option value="">Select Room</option>';

                rooms.forEach(function (room) {
                    options += `
                        <option value="${room.room_id}">
                            ${escapeHtml(room.room_name)}
                        </option>
                    `;
                });

                $("#room_id").html(options).prop("disabled", false);
            })
            .fail(function (xhr) {
                showError(getErrorMessage(xhr));
            });
    });

    // LOAD SCORE SHEET
    $("#loadScoreSheetBtn").on("click", function () {
        const academicYearId = $("#academic_year_id").val();
        const classTypeId = $("#class_type_id").val();
        const classLevelId = $("#classlevel_id").val();
        const schoolClassId = $("#schoolclass_id").val();
        const roomId = $("#room_id").val();

        if (
            !academicYearId ||
            !classTypeId ||
            !classLevelId ||
            !schoolClassId ||
            !roomId
        ) {
            showError("Please select all class information.");
            return;
        }

        const button = $(this);

        button
            .prop("disabled", true)
            .html(
                '<span class="spinner-border spinner-border-sm"></span> Loading...',
            );

        resetScoreSheet();

        getScoreSheet({
            academic_year_id: academicYearId,
            class_type_id: classTypeId,
            classlevel_id: classLevelId,
            schoolclass_id: schoolClassId,
            room_id: roomId,
        })
            .done(function (response) {
                loadedSubjects = normalizeList(response, ["subjects"]);

                loadedStudents = normalizeList(response, ["students"]);

                renderScoreSheet();
            })
            .fail(function (xhr) {
                showError(getErrorMessage(xhr));
            })
            .always(function () {
                button
                    .prop("disabled", false)
                    .html('<i class="bi bi-search"></i> Load Students');
            });
    });

    // RENDER SCORE SHEET
    function renderScoreSheet() {
        if (loadedStudents.length === 0) {
            resetScoreSheet();

            $("#scoreSheetCard").show();

            $("#scoreTableBody").html(`
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        No students found in this room.
                    </td>
                </tr>
            `);

            return;
        }

        let header = `
            <th>No.</th>
            <th>Student Code</th>
            <th>Student Name</th>
        `;

        loadedSubjects.forEach(function (subject) {
            header += `
                <th class="text-center" style="min-width:130px;">
                    ${escapeHtml(subject.subject_name)}
                    <br>
                    <small class="text-muted">0 - 100</small>
                </th>
            `;
        });

        header += `
            <th class="text-center" style="min-width:100px;">
                Total
            </th>
        `;

        $("#scoreTableHeader").html(header);

        let body = "";

        loadedStudents.forEach(function (student, index) {
            const studentScores = student.scores || {};

            body += `
                <tr data-student-id="${student.id}">

                    <td>${index + 1}</td>

                    <td>
                        ${escapeHtml(student.student_code)}
                    </td>

                    <td>
                        ${escapeHtml(student.name_kh)}
                    </td>
            `;

            loadedSubjects.forEach(function (subject) {
                const subjectId = subject.subject_id;

                const savedScore = studentScores[subjectId] ?? "";

                body += `
                    <td>
                        <input
                            type="number"
                            class="form-control form-control-sm text-center score-input"
                            data-student-id="${student.id}"
                            data-subject-id="${subjectId}"
                            min="0"
                            max="100"
                            step="0.01"
                            value="${escapeHtml(savedScore)}"
                            placeholder="Score"
                        >
                    </td>
                `;
            });

            body += `
                    <td class="text-center fw-bold row-total">
                        0.00
                    </td>
                </tr>
            `;
        });

        $("#scoreTableBody").html(body);

        $("#scoreTableFooter").html(`
            <th colspan="${3 + loadedSubjects.length}" class="text-end">
                Total Students
            </th>
            <th id="totalStudents">${loadedStudents.length}</th>
        `);

        $("#totalStudentsSummary").text(loadedStudents.length);
        $("#totalSubjects").text(loadedSubjects.length);

        $("#scoreSheetInfo").html(`
            <i class="bi bi-info-circle"></i>
            Please enter scores from 0 to 100 for each subject.
        `);

        $("#scoreSheetCard").show();

        calculateAllTotals();
    }

    // CALCULATE ONE STUDENT TOTAL
    function calculateRowTotal(row) {
        let total = 0;

        row.find(".score-input").each(function () {
            const value = $(this).val();

            if (value !== "") {
                total += Number(value) || 0;
            }
        });

        row.find(".row-total").text(total.toFixed(2));
    }

    // CALCULATE ALL TOTALS
    function calculateAllTotals() {
        $("#scoreTableBody tr[data-student-id]").each(function () {
            calculateRowTotal($(this));
        });
    }

    // SCORE INPUT CHANGE
    $(document).on("input", ".score-input", function () {
        const value = $(this).val();

        if (value !== "" && (Number(value) < 0 || Number(value) > 100)) {
            $(this).addClass("is-invalid");
        } else {
            $(this).removeClass("is-invalid");
        }

        calculateRowTotal($(this).closest("tr"));
    });

    // SAVE ALL SCORES
    $("#saveAllScoresBtn").on("click", function () {
        if (loadedStudents.length === 0) {
            showError("No students to save.");
            return;
        }

        let invalid = false;
        let scoreRows = [];

        $("#scoreTableBody tr[data-student-id]").each(function () {
            const row = $(this);
            const studentId = row.data("student-id");

            let subjects = {};

            row.find(".score-input").each(function () {
                const input = $(this);
                const subjectId = input.data("subject-id");
                const value = input.val();

                if (
                    value !== "" &&
                    (!Number.isFinite(Number(value)) ||
                        Number(value) < 0 ||
                        Number(value) > 100)
                ) {
                    invalid = true;
                    input.addClass("is-invalid");
                }

                subjects[subjectId] = value === "" ? null : value;
            });

            scoreRows.push({
                student_id: studentId,
                subjects: subjects,
            });
        });

        if (invalid) {
            showError(
                "Please correct scores. Each score must be between 0 and 100.",
            );
            return;
        }

        const data = {
            academic_year_id: $("#academic_year_id").val(),
            class_type_id: $("#class_type_id").val(),
            schoolclass_id: $("#schoolclass_id").val(),
            room_id: $("#room_id").val(),
            scores: scoreRows,
        };

        Swal.fire({
            title: "Save all scores?",
            text: "Are you sure you want to save all student scores?",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes, Save",
            cancelButtonText: "Cancel",
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            const button = $("#saveAllScoresBtn");

            button
                .prop("disabled", true)
                .html(
                    '<span class="spinner-border spinner-border-sm"></span> Saving...',
                );

            bulkStoreScores(data)
                .done(function (response) {
                    showSuccess(
                        response.message || "All scores saved successfully.",
                    );

                    // Reload sheet to show saved values
                    $("#loadScoreSheetBtn").trigger("click");
                })
                .fail(function (xhr) {
                    showError(getErrorMessage(xhr));
                })
                .always(function () {
                    button
                        .prop("disabled", false)
                        .html('<i class="bi bi-save"></i> Save All Scores');
                });
        });
    });

    // ==========================================
    // INDEX PAGE
    // ==========================================

    $("#filterScoresBtn").on("click", function () {
        const params = {
            academic_year_id: $("#filterAcademicYear").val(),
            subject_id: $("#filterSubject").val(),
        };

        getScores(params)
            .done(function (response) {
                const scores = normalizeList(response, ["scores"]);

                let rows = "";

                if (scores.length === 0) {
                    rows = `
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No score records found.
                            </td>
                        </tr>
                    `;
                } else {
                    scores.forEach(function (score, index) {
                        rows += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${escapeHtml(score.student?.student_code)}</td>
                                <td>${escapeHtml(score.student?.name_kh)}</td>
                                <td>${escapeHtml(score.subject?.subject_name)}</td>
                                <td>${escapeHtml(score.academic_year?.year_name || score.academicYear?.year_name)}</td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        ${Number(score.score).toFixed(2)}
                                    </span>
                                </td>
                                <td>
                                    <a href="/scores/${score.score_id}/edit"
                                        class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <button type="button"
                                        class="btn btn-sm btn-danger deleteScoreBtn"
                                        data-id="${score.score_id}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                }

                $("#scoreIndexTableBody").html(rows);
            })
            .fail(function (xhr) {
                showError(getErrorMessage(xhr));
            });
    });

    // DELETE SCORE
    $(document).on("click", ".deleteScoreBtn", function () {
        const id = $(this).data("id");

        Swal.fire({
            title: "Delete score?",
            text: "This score record will be deleted.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, Delete",
            cancelButtonText: "Cancel",
            confirmButtonColor: "#dc3545",
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            deleteScore(id)
                .done(function (response) {
                    showSuccess(
                        response.message || "Score deleted successfully.",
                    );

                    setTimeout(function () {
                        location.reload();
                    }, 1200);
                })
                .fail(function (xhr) {
                    showError(getErrorMessage(xhr));
                });
        });
    });

    // ==========================================
    // EDIT PAGE
    // ==========================================

    $("#scoreEditForm").on("submit", function (e) {
        e.preventDefault();

        const id = $("#score_id").val();
        const score = $("#score").val();

        if (
            score === "" ||
            !Number.isFinite(Number(score)) ||
            Number(score) < 0 ||
            Number(score) > 100
        ) {
            showError("Score must be between 0 and 100.");
            return;
        }

        const button = $(this).find('button[type="submit"]');

        button
            .prop("disabled", true)
            .html(
                '<span class="spinner-border spinner-border-sm"></span> Updating...',
            );

        updateScore(id, {
            score: score,
        })
            .done(function (response) {
                showSuccess(response.message || "Score updated successfully.");

                setTimeout(function () {
                    window.location.href = "/scores";
                }, 1200);
            })
            .fail(function (xhr) {
                showError(getErrorMessage(xhr));
            })
            .always(function () {
                button
                    .prop("disabled", false)
                    .html('<i class="bi bi-save"></i> Update Score');
            });
    });
});
