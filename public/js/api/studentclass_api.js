const STUDENTCLASS_API_URL = "/api/student-class";

// ==========================================
// HEADERS
// ==========================================

function getStudentClassHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    };
}

// ==========================================
// GET ALL
// ==========================================

function getStudentClasses(params = {}) {
    return $.ajax({
        url: STUDENTCLASS_API_URL,
        method: "GET",
        data: params,
        dataType: "json",
        headers: getStudentClassHeaders(),
    });
}

// ==========================================
// GET ONE
// ==========================================

function getStudentClass(id) {
    return $.ajax({
        url: STUDENTCLASS_API_URL + "/" + id,
        method: "GET",
        dataType: "json",
        headers: getStudentClassHeaders(),
    });
}

// ==========================================
// CREATE
// ==========================================

function createStudentClass(data) {
    return $.ajax({
        url: STUDENTCLASS_API_URL,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getStudentClassHeaders(),
    });
}

// ==========================================
// UPDATE
// ==========================================

function updateStudentClass(id, data) {
    data.delete("_method");
    data.append("_method", "PUT");

    return $.ajax({
        url: STUDENTCLASS_API_URL + "/" + id,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getStudentClassHeaders(),
    });
}

// ==========================================
// DELETE
// ==========================================

function deleteStudentClass(id) {
    return $.ajax({
        url: STUDENTCLASS_API_URL + "/" + id,
        method: "DELETE",
        dataType: "json",
        headers: getStudentClassHeaders(),
    });
}

// ==========================================
// BULK ASSIGN
// ==========================================

function storeBulkStudentClass(data) {
    return $.ajax({
        url: STUDENTCLASS_API_URL + "/bulk",
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getStudentClassHeaders(),
    });
}
