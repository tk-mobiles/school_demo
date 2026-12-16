const SUBJECT_API_URL = "/api/subjects";

// CSRF Headers
function getSubjectHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    };
}

// Get all subjects
function getSubjects() {
    return $.ajax({
        url: SUBJECT_API_URL,
        method: "GET",
        dataType: "json",
        headers: getSubjectHeaders(),
    });
}

// Get one subject
function getSubject(id) {
    return $.ajax({
        url: SUBJECT_API_URL + "/" + id,
        method: "GET",
        dataType: "json",
        headers: getSubjectHeaders(),
    });
}

// Create subject
function storeSubject(data) {
    return $.ajax({
        url: SUBJECT_API_URL,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getSubjectHeaders(),
    });
}

// Update subject
function updateSubject(id, data) {
    data.append("_method", "PUT");

    return $.ajax({
        url: SUBJECT_API_URL + "/" + id,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getSubjectHeaders(),
    });
}

// Delete subject
function deleteSubject(id) {
    return $.ajax({
        url: SUBJECT_API_URL + "/" + id,
        method: "DELETE",
        dataType: "json",
        headers: getSubjectHeaders(),
    });
}
