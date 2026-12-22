$(document).ready(function () {
    /*
    |--------------------------------------------------------------------------
    | COMMON
    |--------------------------------------------------------------------------
    */

    function escapeScoreHtml(value) {
        return $("<div>")
            .text(value ?? "")
            .html();
    }

    function showScoreAlert(selector, message, type = "danger") {
        $(selector).html(`
            <div class="alert alert-${type} alert-dismissible fade show">
                ${escapeScoreHtml(message)}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
    }

    function showScoreError(xhr, selector) {
        const message =
            xhr.responseJSON?.message || "មានបញ្ហាក្នុងការដំណើរការ។";

        showScoreAlert(selector, message);
    }

    function fillScoreSelect(
        selector,
        items,
        valueField,
        textField,
        placeholder,
        selected = "",
    ) {
        const $select = $(selector);

        $select.empty();

        if (placeholder !== "") {
            $select.append(`
                <option value="">
                    ${escapeScoreHtml(placeholder)}
                </option>
            `);
        }

        $.each(items || [], function (_, item) {
            $select.append(`
                <option value="${escapeScoreHtml(item[valueField])}">
                    ${escapeScoreHtml(item[textField])}
                </option>
            `);
        });

        if (selected !== "" && selected !== null && selected !== undefined) {
            $select.val(String(selected));
        }
    }

    function getScoreFilters() {
        return {
            academic_year_id: $("#scoreAcademicYear").val(),
            class_type: selectedScoreClassType,
            classlevel_id: $("#scoreClassLevel").val(),
            schoolclass_id: $("#scoreSchoolClass").val(),
            room_id: $("#scoreRoom").val(),
            score_month: $("#scoreMonth").val(),
        };
    }

    function clearScoreSheet() {
        $("#scoreEntryHead").html(`
            <tr>
                <th>ល.រ</th>
                <th>លេខកូដ</th>
                <th>ឈ្មោះសិស្ស</th>
                <th>សរុប</th>
                <th>មធ្យម</th>
                <th>ចំណាត់ថ្នាក់</th>
            </tr>
        `);

        $("#scoreEntryBody").html(`
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    សូមជ្រើសរើសឆ្នាំសិក្សា ប្រភេទថ្នាក់ កម្រិត ថ្នាក់ និងបន្ទប់
                </td>
            </tr>
        `);

        $("#scoreStudentCount").text("0");
    }

    /*
    |--------------------------------------------------------------------------
    | SCORE ENTRY VARIABLES
    |--------------------------------------------------------------------------
    */

    let scoreDefaultFilters = {};
    let scoreSubjects = [];
    let scoreStudents = [];
    let scoreExisting = [];
    let selectedScoreClassType = "KH";

    function updateScoreClassTypeButtons() {
        $(".btn-score-class-type").each(function () {
            const isActive =
                String($(this).data("code")) === selectedScoreClassType;

            $(this)
                .toggleClass("btn-primary", isActive)
                .toggleClass("btn-outline-primary", !isActive)
                .attr("aria-pressed", isActive ? "true" : "false");
        });
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD INITIAL OPTIONS
    |--------------------------------------------------------------------------
    */

    function loadScoreOptions() {
        selectedScoreClassType = scoreDefaultFilters.class_type || "KH";

        updateScoreClassTypeButtons();

        return getScoreOptions({
            class_type: selectedScoreClassType,
        })
            .done(function (response) {
                if (!response.success) {
                    showScoreAlert(
                        "#scoreEntryAlert",
                        response.message || "មិនអាចទាញយកទិន្នន័យបានទេ។",
                    );
                    return;
                }

                const data = response.data || {};

                fillScoreSelect(
                    "#scoreAcademicYear",
                    data.academic_years,
                    "academic_year_id",
                    "year_name",
                    "ជ្រើសរើសឆ្នាំសិក្សា",
                    scoreDefaultFilters.academic_year_id,
                );

                loadScoreDependentOptions({
                    classlevel_id: scoreDefaultFilters.classlevel_id || "",
                    schoolclass_id: scoreDefaultFilters.schoolclass_id || "",
                    room_id: scoreDefaultFilters.room_id || "",
                    useTypeDefaults: true,
                });
            })
            .fail(function (xhr) {
                showScoreError(xhr, "#scoreEntryAlert");
            });
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD LEVEL / CLASS / ROOM OPTIONS
    |--------------------------------------------------------------------------
    */

    function loadScoreDependentOptions(selected = {}) {
        const classTypeCode = selectedScoreClassType;

        if (!classTypeCode) {
            clearScoreSheet();
            return $.Deferred().resolve().promise();
        }

        const requestedLevel = selected.classlevel_id || "";

        return getScoreOptions({
            class_type: classTypeCode,
            classlevel_id: requestedLevel,
        })
            .then(function (response) {
                if (!response.success) {
                    showScoreAlert(
                        "#scoreEntryAlert",
                        response.message || "មិនអាចទាញយក Options បានទេ។",
                    );

                    return $.Deferred().reject().promise();
                }

                const data = response.data || {};
                const levels = data.levels || [];

                let selectedLevel = "";

                // រកកម្រិតដែលបានជ្រើសពីមុន។
                if (requestedLevel) {
                    const requestedLevelExists = levels.find(function (item) {
                        return (
                            String(item.classlevel_id) ===
                            String(requestedLevel)
                        );
                    });

                    if (requestedLevelExists) {
                        selectedLevel = String(
                            requestedLevelExists.classlevel_id,
                        );
                    }
                }

                // Default កម្រិតថ្នាក់ បឋម។
                if (!selectedLevel) {
                    const primaryLevel = levels.find(function (item) {
                        return String(item.level_name || "").trim() === "បឋម";
                    });

                    if (primaryLevel) {
                        selectedLevel = String(primaryLevel.classlevel_id);
                    }
                }

                // បើមិនមានបឋម ទើបយកកម្រិតដំបូង។
                if (!selectedLevel && levels.length) {
                    selectedLevel = String(levels[0].classlevel_id);
                }

                fillScoreSelect(
                    "#scoreClassLevel",
                    levels,
                    "classlevel_id",
                    "level_name",
                    "",
                    selectedLevel,
                );

                const classes = (data.school_classes || []).filter(
                    function (item) {
                        return (
                            String(item.classlevel_id) === String(selectedLevel)
                        );
                    },
                );

                let selectedClass = classes.find(function (item) {
                    return (
                        selected.schoolclass_id &&
                        String(item.schoolclass_id) ===
                            String(selected.schoolclass_id)
                    );
                });

                if (!selectedClass && classes.length) {
                    selectedClass = classes[0];
                }

                fillScoreSelect(
                    "#scoreSchoolClass",
                    classes,
                    "schoolclass_id",
                    "class_name",
                    "",
                    selectedClass ? selectedClass.schoolclass_id : "",
                );

                if (!selectedClass) {
                    fillScoreSelect(
                        "#scoreRoom",
                        [],
                        "room_id",
                        "room_name",
                        "",
                    );

                    clearScoreSheet();

                    return $.Deferred().resolve().promise();
                }

                // ទាញយកបន្ទប់របស់ថ្នាក់ដែលបានជ្រើស។
                return getScoreOptions({
                    class_type: classTypeCode,
                    classlevel_id: selectedLevel,
                    schoolclass_id: selectedClass.schoolclass_id,
                }).then(function (roomResponse) {
                    if (!roomResponse.success) {
                        showScoreAlert(
                            "#scoreEntryAlert",
                            roomResponse.message || "មិនអាចទាញយកបន្ទប់បានទេ។",
                        );
                        return;
                    }

                    const rooms = roomResponse.data.rooms || [];

                    let selectedRoom = rooms.find(function (item) {
                        return (
                            selected.room_id &&
                            String(item.room_id) === String(selected.room_id)
                        );
                    });

                    // Default បន្ទប់ ក។
                    if (
                        !selectedRoom &&
                        (selected.useTypeDefaults || !selected.room_id)
                    ) {
                        selectedRoom = rooms.find(function (item) {
                            return String(item.room_name || "").trim() === "ក";
                        });
                    }

                    if (!selectedRoom && rooms.length) {
                        selectedRoom = rooms[0];
                    }

                    fillScoreSelect(
                        "#scoreRoom",
                        rooms,
                        "room_id",
                        "room_name",
                        "",
                        selectedRoom ? selectedRoom.room_id : "",
                    );

                    if (
                        $("#scoreAcademicYear").val() &&
                        selectedScoreClassType &&
                        $("#scoreClassLevel").val() &&
                        $("#scoreSchoolClass").val() &&
                        $("#scoreRoom").val() &&
                        $("#scoreMonth").val()
                    ) {
                        loadScoreSheet();
                    } else {
                        clearScoreSheet();
                    }
                });
            })
            .fail(function (xhr) {
                if (xhr && xhr.responseJSON) {
                    showScoreError(xhr, "#scoreEntryAlert");
                }
            });
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD SCORE SHEET
    |--------------------------------------------------------------------------
    */

    function loadScoreSheet() {
        const filters = getScoreFilters();

        if (
            !filters.academic_year_id ||
            !filters.class_type ||
            !filters.classlevel_id ||
            !filters.schoolclass_id ||
            !filters.room_id ||
            !filters.score_month
        ) {
            clearScoreSheet();
            return;
        }

        $("#scoreEntryBody").html(`
            <tr>
                <td colspan="6" class="text-center py-4">
                    កំពុងទាញយកទិន្នន័យ...
                </td>
            </tr>
        `);

        getScoreStudents(filters)
            .done(function (response) {
                if (!response.success) {
                    showScoreAlert(
                        "#scoreEntryAlert",
                        response.message || "មិនអាចទាញយកទិន្នន័យបានទេ។",
                    );
                    return;
                }

                scoreStudents = response.data.students || [];
                scoreSubjects = response.data.subjects || [];
                scoreExisting = response.data.scores || [];

                renderScoreSheet();
            })
            .fail(function (xhr) {
                showScoreError(xhr, "#scoreEntryAlert");
            });
    }

    /*
    |--------------------------------------------------------------------------
    | RANK CALCULATION
    |--------------------------------------------------------------------------
    */

    function calculateScoreRank(rows) {
        const sorted = [...rows].sort(function (a, b) {
            return b.average - a.average;
        });

        const rankMap = {};

        let currentRank = 0;
        let previousAverage = null;

        $.each(sorted, function (index, row) {
            if (
                previousAverage === null ||
                Math.abs(row.average - previousAverage) > 0.000001
            ) {
                currentRank = index + 1;
            }

            rankMap[row.studentId] = currentRank;
            previousAverage = row.average;
        });

        return rankMap;
    }

    /*
    |--------------------------------------------------------------------------
    | RENDER SCORE SHEET
    |--------------------------------------------------------------------------
    */

    function renderScoreSheet() {
        const fixedHead = `
            <th rowspan="2">ល.រ</th>
            <th rowspan="2">លេខកូដ</th>
            <th rowspan="2">ឈ្មោះសិស្ស</th>
        `;

        let subjectHead = "";
        let subSubjectHead = "";
        let subjectCount = 0;

        $.each(scoreSubjects, function (_, subject) {
            const subSubjects = subject.sub_subjects || [];

            if (!subSubjects.length) {
                return;
            }

            subjectCount += subSubjects.length;

            subjectHead += `
                <th colspan="${subSubjects.length}">
                    ${escapeScoreHtml(subject.subject_name)}
                </th>
            `;

            $.each(subSubjects, function (_, sub) {
                subSubjectHead += `
                    <th>${escapeScoreHtml(sub.sub_subject_name)}</th>
                `;
            });
        });

        $("#scoreEntryHead").html(`
            <tr>
                ${fixedHead}
                ${subjectHead}
                <th rowspan="2">សរុប</th>
                <th rowspan="2">មធ្យម</th>
                <th rowspan="2">ចំណាត់ថ្នាក់</th>
            </tr>
            <tr>${subSubjectHead}</tr>
        `);

        $("#scoreStudentCount").text(scoreStudents.length);

        if (!scoreStudents.length) {
            $("#scoreEntryBody").html(`
                <tr>
                    <td colspan="${subjectCount + 6}" class="text-center text-muted py-4">
                        មិនមានសិស្សក្នុងបន្ទប់នេះទេ។
                    </td>
                </tr>
            `);
            return;
        }

        if (!subjectCount) {
            $("#scoreEntryBody").html(`
                <tr>
                    <td colspan="6" class="text-center text-danger py-4">
                        មិនទាន់មានមុខវិជ្ជាកំណត់សម្រាប់ថ្នាក់នេះទេ។
                    </td>
                </tr>
            `);
            return;
        }

        const scoreMap = {};

        $.each(scoreExisting, function (_, item) {
            const key = item.student_class_id + "_" + item.sub_subject_id;

            scoreMap[key] = item.score;
        });

        const rows = [];

        $.each(scoreStudents, function (index, student) {
            let cells = "";
            let total = 0;
            let count = 0;

            $.each(scoreSubjects, function (_, subject) {
                $.each(subject.sub_subjects || [], function (_, sub) {
                    const key =
                        student.student_class_id + "_" + sub.sub_subject_id;

                    const value = scoreMap[key] ?? "";

                    if (value !== "") {
                        total += parseFloat(value) || 0;
                        count++;
                    }

                    cells += `
                        <td>
                            <input
                                type="number"
                                class="form-control form-control-sm text-center score-input"
                                min="0"
                                max="100"
                                step="0.01"
                                data-student="${escapeScoreHtml(student.student_class_id)}"
                                data-subject="${escapeScoreHtml(sub.sub_subject_id)}"
                                value="${escapeScoreHtml(value)}"
                                style="min-width:75px;">
                        </td>
                    `;
                });
            });

            rows.push({
                student: student,
                index: index,
                cells: cells,
                total: total,
                average: count ? total / count : 0,
                count: count,
                studentId: student.student_class_id,
            });
        });

        const rankMap = calculateScoreRank(rows);

        let html = "";

        $.each(rows, function (_, row) {
            html += `
                <tr>
                    <td>${row.index + 1}</td>

                    <td>
                        ${escapeScoreHtml(row.student.student_code)}
                    </td>

                    <td class="text-start">
                        ${escapeScoreHtml(row.student.name_kh)}
                    </td>

                    ${row.cells}

                    <td class="score-total fw-bold">
                        ${row.total.toFixed(2)}
                    </td>

                    <td class="score-average">
                        ${row.average.toFixed(2)}
                    </td>

                    <td class="score-rank">
                        ${rankMap[row.studentId]}
                    </td>
                </tr>
            `;
        });

        $("#scoreEntryBody").html(html);
    }

    /*
    |--------------------------------------------------------------------------
    | RECALCULATE TOTAL / AVERAGE / RANK
    |--------------------------------------------------------------------------
    */

    function recalculateScoreSheet() {
        const rows = [];

        $("#scoreEntryBody tr").each(function () {
            const $row = $(this);

            if (!$row.find(".score-input").length) {
                return;
            }

            let total = 0;
            let count = 0;

            $row.find(".score-input").each(function () {
                const value = $(this).val();

                if (value !== "") {
                    total += parseFloat(value) || 0;
                    count++;
                }
            });

            rows.push({
                element: $row,
                total: total,
                average: count ? total / count : 0,
                count: count,
                studentId: $row.find(".score-input").first().data("student"),
            });
        });

        const rankMap = calculateScoreRank(
            rows.map(function (row) {
                return {
                    studentId: row.studentId,
                    average: row.average,
                };
            }),
        );

        $.each(rows, function (_, row) {
            row.element.find(".score-total").text(row.total.toFixed(2));

            row.element.find(".score-average").text(row.average.toFixed(2));

            row.element.find(".score-rank").text(rankMap[row.studentId]);
        });
    }

    $(document).on("input", "#scoreEntryBody .score-input", function () {
        const value = $(this).val();
        const number = parseFloat(value);

        if (value !== "" && (isNaN(number) || number < 0 || number > 100)) {
            $(this).addClass("is-invalid");
        } else {
            $(this).removeClass("is-invalid");
        }

        recalculateScoreSheet();
    });

    /*
    |--------------------------------------------------------------------------
    | SAVE SCORES
    |--------------------------------------------------------------------------
    */

    $("#btnSaveScores").on("click", function () {
        const filters = getScoreFilters();

        if (
            !filters.academic_year_id ||
            !filters.class_type ||
            !filters.classlevel_id ||
            !filters.schoolclass_id ||
            !filters.room_id ||
            !filters.score_month
        ) {
            showScoreAlert(
                "#scoreEntryAlert",
                "សូមជ្រើសរើស Filter ទាំងអស់ជាមុនសិន។",
            );
            return;
        }

        const formData = new FormData();

        formData.append("academic_year_id", filters.academic_year_id);
        formData.append("class_type", filters.class_type);
        formData.append("classlevel_id", filters.classlevel_id);
        formData.append("schoolclass_id", filters.schoolclass_id);
        formData.append("room_id", filters.room_id);
        formData.append("score_month", filters.score_month);

        let hasError = false;
        let index = 0;

        $("#scoreEntryBody .score-input").each(function () {
            const value = $(this).val();

            if (value === "") {
                return;
            }

            const score = parseFloat(value);

            if (isNaN(score) || score < 0 || score > 100) {
                hasError = true;
                $(this).addClass("is-invalid");
                return;
            }

            $(this).removeClass("is-invalid");

            formData.append(
                `scores[${index}][student_class_id]`,
                $(this).data("student"),
            );

            formData.append(
                `scores[${index}][sub_subject_id]`,
                $(this).data("subject"),
            );

            formData.append(`scores[${index}][score]`, score);

            index++;
        });

        if (hasError) {
            showScoreAlert(
                "#scoreEntryAlert",
                "ពិន្ទុត្រូវមានតម្លៃពី 0 ដល់ 100។",
            );
            return;
        }

        if (index === 0) {
            showScoreAlert("#scoreEntryAlert", "សូមបញ្ចូលពិន្ទុយ៉ាងតិចមួយ។");
            return;
        }

        const $button = $("#btnSaveScores");

        $button.prop("disabled", true).html("កំពុងរក្សាទុក...");

        storeScores(formData)
            .done(function (response) {
                showScoreAlert(
                    "#scoreEntryAlert",
                    response.message || "រក្សាទុកពិន្ទុបានជោគជ័យ។",
                    "success",
                );

                loadScoreSheet();
            })
            .fail(function (xhr) {
                showScoreError(xhr, "#scoreEntryAlert");
            })
            .always(function () {
                $button.prop("disabled", false).html(`
                    <i class="bi bi-save me-1"></i>
                    រក្សាទុកពិន្ទុ
                `);
            });
    });

    /*
    |--------------------------------------------------------------------------
    | FILTER EVENTS
    |--------------------------------------------------------------------------
    */

    $(document).on("click", ".btn-score-class-type", function () {
        const nextClassType = String($(this).data("code") || "");

        if (!nextClassType || nextClassType === selectedScoreClassType) {
            return;
        }

        selectedScoreClassType = nextClassType;

        updateScoreClassTypeButtons();

        loadScoreDependentOptions({
            classlevel_id: "",
            schoolclass_id: "",
            room_id: "",
            useTypeDefaults: true,
        });
    });

    $("#scoreClassLevel").on("change", function () {
        loadScoreDependentOptions({
            classlevel_id: $(this).val(),
            schoolclass_id: "",
            room_id: "",
        });
    });

    $("#scoreSchoolClass").on("change", function () {
        loadScoreDependentOptions({
            classlevel_id: $("#scoreClassLevel").val(),
            schoolclass_id: $(this).val(),
            room_id: "",
        });
    });

    $("#scoreRoom, #scoreAcademicYear, #scoreMonth").on("change", function () {
        loadScoreSheet();
    });

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE SCORE ENTRY
    |--------------------------------------------------------------------------
    */

    if ($("#scoreEntryTable").length) {
        scoreDefaultFilters = {
            academic_year_id: $("#scoreAcademicYear").data("default") || "",

            class_type: "KH",

            classlevel_id: $("#scoreClassLevel").data("default") || "",

            schoolclass_id: $("#scoreSchoolClass").data("default") || "",

            room_id: $("#scoreRoom").data("default") || "",

            score_month: $("#scoreMonth").data("default") || "",
        };

        $("#scoreMonth").val(String(scoreDefaultFilters.score_month));

        updateScoreClassTypeButtons();

        loadScoreOptions();
    }

    /*
    |--------------------------------------------------------------------------
    | SCORE HISTORY LIST
    |--------------------------------------------------------------------------
    */

    function loadScoreList() {
        const filters = {
            score_month: $("#scoreListMonth").val(),
            academic_year_id: $("#scoreListYear").val(),
        };

        $("#scoreListBody").html(`
            <tr>
                <td colspan="9" class="text-center">
                    កំពុងទាញយក...
                </td>
            </tr>
        `);

        getScores(filters)
            .done(function (response) {
                if (!response.success) {
                    showScoreAlert(
                        "#scoreListAlert",
                        response.message || "មិនអាចទាញយកទិន្នន័យបានទេ។",
                    );
                    return;
                }

                const data = response.data || [];

                if (!data.length) {
                    $("#scoreListBody").html(`
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                មិនមានទិន្នន័យ
                            </td>
                        </tr>
                    `);
                    return;
                }

                let html = "";

                $.each(data, function (index, item) {
                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${escapeScoreHtml(item.student_code)}</td>
                            <td>${escapeScoreHtml(item.name_kh)}</td>
                            <td>${escapeScoreHtml(item.class_name)}</td>
                            <td>${escapeScoreHtml(item.subject_name)}</td>
                            <td>${escapeScoreHtml(item.sub_subject_name)}</td>
                            <td>${escapeScoreHtml(item.score_month)}</td>
                            <td class="fw-bold">${escapeScoreHtml(item.score)}</td>
                            <td>
                                <a
                                    href="/scores/${encodeURIComponent(item.score_id)}/edit"
                                    class="btn btn-sm btn-warning"
                                    title="កែប្រែ">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger btn-delete-score"
                                    data-id="${escapeScoreHtml(item.score_id)}"
                                    title="លុប">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });

                $("#scoreListBody").html(html);
            })
            .fail(function (xhr) {
                showScoreError(xhr, "#scoreListAlert");
            });
    }

    function loadScoreListYears() {
        return getScoreOptions().done(function (response) {
            if (!response.success) {
                return;
            }

            fillScoreSelect(
                "#scoreListYear",
                response.data.academic_years,
                "academic_year_id",
                "year_name",
                "គ្រប់ឆ្នាំសិក្សា",
            );
        });
    }

    $("#scoreListMonth, #scoreListYear").on("change", function () {
        loadScoreList();
    });

    /*
    |--------------------------------------------------------------------------
    | DELETE SCORE
    |--------------------------------------------------------------------------
    */

    $(document).on("click", ".btn-delete-score", function () {
        const id = $(this).data("id");

        if (typeof Swal !== "undefined") {
            Swal.fire({
                title: "តើអ្នកចង់លុបពិន្ទុនេះមែនទេ?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "លុប",
                cancelButtonText: "បោះបង់",
            }).then(function (result) {
                if (result.isConfirmed) {
                    removeScore(id);
                }
            });
        } else if (confirm("តើអ្នកចង់លុបពិន្ទុនេះមែនទេ?")) {
            removeScore(id);
        }
    });

    function removeScore(id) {
        deleteScore(id)
            .done(function (response) {
                showScoreAlert(
                    "#scoreListAlert",
                    response.message || "លុបពិន្ទុបានជោគជ័យ។",
                    "success",
                );

                loadScoreList();
            })
            .fail(function (xhr) {
                showScoreError(xhr, "#scoreListAlert");
            });
    }

    if ($("#scoreListBody").length) {
        loadScoreListYears().done(function () {
            loadScoreList();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT SCORE
    |--------------------------------------------------------------------------
    */

    $("#scoreEditForm").on("submit", function (e) {
        e.preventDefault();

        const id = $("#scoreEditId").val();
        const score = $("#scoreEditValue").val();
        const number = parseFloat(score);

        if (score === "" || isNaN(number) || number < 0 || number > 100) {
            showScoreAlert(
                "#scoreEditAlert",
                "ពិន្ទុត្រូវមានតម្លៃពី 0 ដល់ 100។",
            );
            return;
        }

        const formData = new FormData();

        formData.append("score", score);

        const $button = $("#btnUpdateScore");

        $button.prop("disabled", true).text("កំពុងកែប្រែ...");

        updateScore(id, formData)
            .done(function (response) {
                showScoreAlert(
                    "#scoreEditAlert",
                    response.message || "កែប្រែពិន្ទុបានជោគជ័យ។",
                    "success",
                );
            })
            .fail(function (xhr) {
                showScoreError(xhr, "#scoreEditAlert");
            })
            .always(function () {
                $button.prop("disabled", false).html(`
                    <i class="bi bi-save me-1"></i>
                    កែប្រែ
                `);
            });
    });
});
