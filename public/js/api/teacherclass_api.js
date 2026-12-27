
const TEACHERCLASS_API_URL = "/api/teacher-class";

// ==========================================
// COMMON HEADERS
// ==========================================
function getTeacherClassHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    };
}

// ==========================================
// GET ALL
// ==========================================
function getTeacherClasses(params = {}) {
    return $.ajax({
        url: TEACHERCLASS_API_URL,
        method: "GET",
        data: params,
        dataType: "json",
        headers: getTeacherClassHeaders(),
    });
}

// ==========================================
// GET ONE
// ==========================================
function getTeacherClass(id) {
    return $.ajax({
        url: TEACHERCLASS_API_URL + "/" + id,
        method: "GET",
        dataType: "json",
        headers: getTeacherClassHeaders(),
    });
}

// ==========================================
// CREATE
// ==========================================
function createTeacherClass(data) {
    return $.ajax({
        url: TEACHERCLASS_API_URL,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getTeacherClassHeaders(),
    });
}

// ==========================================
// UPDATE
// ==========================================
function updateTeacherClass(id, data) {

    if (!(data instanceof FormData)) {
        return $.Deferred().reject({
            responseJSON: {
                message: "Update data must be FormData."
            }
        }).promise();
    }

    // Laravel Method Spoofing
    data.delete("_method");
    data.append("_method", "PUT");

    return $.ajax({
        url: TEACHERCLASS_API_URL + "/" + id,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getTeacherClassHeaders(),
    });
}

// ==========================================
// DELETE
// ==========================================
function deleteTeacherClass(id) {
    return $.ajax({
        url: TEACHERCLASS_API_URL + "/" + id,
        method: "DELETE",
        dataType: "json",
        headers: getTeacherClassHeaders(),
    });
}

// ==========================================
// BULK ASSIGN
// ==========================================
function storeBulkTeacherClass(data) {
    return $.ajax({
        url: TEACHERCLASS_API_URL + "/bulk",
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getTeacherClassHeaders(),
    });
}
