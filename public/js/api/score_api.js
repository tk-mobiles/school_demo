const SCORE_API_URL = "/api/scores";

function scoreHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    };
}

// =========================
// GET ALL SCORES
// =========================
function getScores(params = {}) {
    return $.ajax({
        url: SCORE_API_URL,
        method: "GET",
        headers: scoreHeaders(),
        data: params,
    });
}

// =========================
// GET ONE SCORE
// =========================
function getScore(id) {
    return $.ajax({
        url: `${SCORE_API_URL}/${id}`,
        method: "GET",
        headers: scoreHeaders(),
    });
}

// =========================
// CREATE SINGLE SCORE
// =========================
function storeScore(data) {
    return $.ajax({
        url: SCORE_API_URL,
        method: "POST",
        headers: scoreHeaders(),
        data: data,
    });
}

// =========================
// UPDATE SINGLE SCORE
// =========================
function updateScore(id, data) {
    return $.ajax({
        url: `${SCORE_API_URL}/${id}`,
        method: "PUT",
        headers: scoreHeaders(),
        data: data,
    });
}

// =========================
// DELETE SCORE
// =========================
function deleteScore(id) {
    return $.ajax({
        url: `${SCORE_API_URL}/${id}`,
        method: "DELETE",
        headers: scoreHeaders(),
    });
}

// =========================
// GET CLASS LEVELS
// =========================
function getScoreClassLevels(classTypeId) {
    return $.ajax({
        url: `/api/score-class-levels/${classTypeId}`,
        method: "GET",
        headers: scoreHeaders(),
    });
}

// =========================
// GET SCHOOL CLASSES
// =========================
function getScoreSchoolClasses(params) {
    return $.ajax({
        url: "/api/score-school-classes",
        method: "GET",
        headers: scoreHeaders(),
        data: params,
    });
}

// =========================
// GET ROOMS
// =========================
function getScoreRooms(params) {
    return $.ajax({
        url: "/api/score-rooms",
        method: "GET",
        headers: scoreHeaders(),
        data: params,
    });
}

// =========================
// GET SUBJECTS
// =========================
function getScoreSubjects(classTypeId) {
    return $.ajax({
        url: `/api/score-subjects/${classTypeId}`,
        method: "GET",
        headers: scoreHeaders(),
    });
}

// =========================
// GET STUDENTS
// =========================
function getScoreStudents(params) {
    return $.ajax({
        url: "/api/score-students",
        method: "GET",
        headers: scoreHeaders(),
        data: params,
    });
}

// =========================
// GET SCORE SHEET
// =========================
function getScoreSheet(params) {
    return $.ajax({
        url: "/api/score-sheet",
        method: "GET",
        headers: scoreHeaders(),
        data: params,
    });
}

// =========================
// BULK SAVE SCORES
// =========================
function bulkStoreScores(data) {
    return $.ajax({
        url: `${SCORE_API_URL}/bulk-store`,
        method: "POST",
        headers: scoreHeaders(),
        data: data,
    });
}
