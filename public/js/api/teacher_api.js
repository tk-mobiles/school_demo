const TEACHER_API_URL = "/api/teachers";

// =====================
// HEADERS
// =====================
function teacherHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    };
}

// =====================
// GET ALL
// =====================
function getTeachers() {
    return $.ajax({
        url: TEACHER_API_URL,
        method: "GET",
        headers: teacherHeaders(),
    });
}

// =====================
// GET ONE
// =====================
function getTeacher(id) {
    return $.ajax({
        url: TEACHER_API_URL + "/" + id,
        method: "GET",
        headers: teacherHeaders(),
    });
}

// =====================
// CREATE
// =====================
function storeTeacher(data) {
    return $.ajax({
        url: TEACHER_API_URL,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        headers: teacherHeaders(),
    });
}

// =====================
// UPDATE
// =====================
function updateTeacher(id, data) {
    data.set("_method", "PUT");

    return $.ajax({
        url: TEACHER_API_URL + "/" + id,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        headers: teacherHeaders(),
    });
}

// =====================
// DELETE
// =====================
function deleteTeacher(id) {
    return $.ajax({
        url: TEACHER_API_URL + "/" + id,
        method: "DELETE",
        headers: teacherHeaders(),
    });
}
