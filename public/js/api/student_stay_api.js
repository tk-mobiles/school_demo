const STUDENT_STAY_API_URL = "/api/student-stays";

// =====================
// HEADERS
// =====================

function getStudentStayHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    };
}

// =====================
// GET ALL
// =====================

function getStudentStays() {
    return $.ajax({
        url: STUDENT_STAY_API_URL,
        method: "GET",
        dataType: "json",
        headers: getStudentStayHeaders(),
    });
}

// =====================
// GET BY ID
// =====================

function getStudentStay(id) {
    return $.ajax({
        url: STUDENT_STAY_API_URL + "/" + id,
        method: "GET",
        dataType: "json",
        headers: getStudentStayHeaders(),
    });
}

// =====================
// CREATE
// =====================

function storeStudentStay(data) {
    return $.ajax({
        url: STUDENT_STAY_API_URL,
        method: "POST",
        data: data,
        dataType: "json",
        headers: getStudentStayHeaders(),
    });
}

// =====================
// UPDATE
// =====================

function updateStudentStay(id, data) {
    return $.ajax({
        url: STUDENT_STAY_API_URL + "/" + id,
        method: "POST",
        data: data + "&_method=PUT",
        dataType: "json",
        headers: getStudentStayHeaders(),
    });
}

// =====================
// DELETE
// =====================

function deleteStudentStay(id) {
    return $.ajax({
        url: STUDENT_STAY_API_URL + "/" + id,
        method: "DELETE",
        dataType: "json",
        headers: getStudentStayHeaders(),
    });
}
