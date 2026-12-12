const API_URL = "/api/students";

// =========================
// CSRF TOKEN
// =========================

function getCsrfToken() {
    return $('meta[name="csrf-token"]').attr("content");
}

// =========================
// COMMON AJAX HEADERS
// =========================

function getHeaders() {
    return {
        "X-CSRF-TOKEN": getCsrfToken(),
        Accept: "application/json",
    };
}

// =========================
// GET ALL STUDENTS
// =========================

function getStudents() {
    return $.ajax({
        url: API_URL,
        method: "GET",
        dataType: "json",
        headers: getHeaders(),
    });
}

// =========================
// GET STUDENT BY ID
// =========================

function getStudent(id) {
    return $.ajax({
        url: API_URL + "/" + id,
        method: "GET",
        dataType: "json",
        headers: getHeaders(),
    });
}

// =========================
// CREATE STUDENT
// =========================

function storeStudent(data) {
    return $.ajax({
        url: API_URL,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getHeaders(),
    });
}

// =========================
// UPDATE STUDENT
// =========================

function updateStudent(id, data) {
    // Remove previous method spoofing if exists
    data.delete("_method");

    // Laravel Method Spoofing
    data.append("_method", "PUT");

    return $.ajax({
        url: API_URL + "/" + id,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getHeaders(),
    });
}

// =========================
// DELETE STUDENT
// =========================

function deleteStudent(id) {
    return $.ajax({
        url: API_URL + "/" + id,
        method: "DELETE",
        dataType: "json",
        headers: getHeaders(),
    });
}
