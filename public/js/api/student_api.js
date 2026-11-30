
const API_URL = "/api/students";

// CSRF TOKEN
function getCsrfToken() {
    return $('meta[name="csrf-token"]').attr('content');
}

// COMMON AJAX HEADERS
function getHeaders() {
    return {
        "X-CSRF-TOKEN": getCsrfToken()
    };
}

// GET ALL STUDENTS
function getStudents() {
    return $.ajax({
        url: API_URL,
        method: "GET",
        dataType: "json"
    });
}

// GET STUDENT BY ID
function getStudent(id) {
    return $.ajax({
        url: API_URL + "/" + id,
        method: "GET",
        dataType: "json"
    });
}

// CREATE STUDENT + ENROLLMENT
function storeStudent(data) {
    return $.ajax({
        url: API_URL,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getHeaders()
    });
}

// UPDATE STUDENT
function updateStudent(id, data) {

    // Laravel method spoofing for FormData
    data.append("_method", "PUT");

    return $.ajax({
        url: API_URL + "/" + id,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getHeaders()
    });
}

// DELETE STUDENT
function deleteStudent(id) {
    return $.ajax({
        url: API_URL + "/" + id,
        method: "DELETE",
        dataType: "json",
        headers: getHeaders()
    });
}
