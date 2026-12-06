const SCHOOLCLASS_API_URL = "/api/schoolclass";

// =========================
// CSRF HEADERS
// =========================
function getSchoolClassHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    };
}

// =========================
// GET ALL SCHOOL CLASSES
// =========================
function getSchoolClasses() {
    return $.ajax({
        url: SCHOOLCLASS_API_URL,
        method: "GET",
        dataType: "json",
        headers: getSchoolClassHeaders(),
    });
}

// =========================
// GET ONE SCHOOL CLASS
// =========================
function getSchoolClass(id) {
    return $.ajax({
        url: SCHOOLCLASS_API_URL + "/" + id,
        method: "GET",
        dataType: "json",
        headers: getSchoolClassHeaders(),
    });
}

// =========================
// CREATE SCHOOL CLASS
// =========================
function storeSchoolClass(data) {
    return $.ajax({
        url: SCHOOLCLASS_API_URL,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getSchoolClassHeaders(),
    });
}

// =========================
// UPDATE SCHOOL CLASS
// =========================
function updateSchoolClass(id, data) {
    data.append("_method", "PUT");

    return $.ajax({
        url: SCHOOLCLASS_API_URL + "/" + id,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getSchoolClassHeaders(),
    });
}

// =========================
// DELETE SCHOOL CLASS
// =========================
function deleteSchoolClass(id) {
    return $.ajax({
        url: SCHOOLCLASS_API_URL + "/" + id,
        method: "DELETE",
        dataType: "json",
        headers: getSchoolClassHeaders(),
    });
}
