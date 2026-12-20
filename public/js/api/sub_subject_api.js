
const SUB_SUBJECT_API_URL = "/api/sub-subjects";

function getSubSubjectHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
    };
}

// GET ALL
function getSubSubjects(params = {}) {
    return $.ajax({
        url: SUB_SUBJECT_API_URL,
        method: "GET",
        data: params,
        dataType: "json",
        headers: getSubSubjectHeaders()
    });
}

// GET ONE
function getSubSubject(id) {
    return $.ajax({
        url: SUB_SUBJECT_API_URL + "/" + id,
        method: "GET",
        dataType: "json",
        headers: getSubSubjectHeaders()
    });
}

// CREATE MULTIPLE
function storeSubSubject(data) {
    return $.ajax({
        url: SUB_SUBJECT_API_URL,
        method: "POST",
        data: data,
        dataType: "json",
        processData: false,
        contentType: false,
        headers: getSubSubjectHeaders()
    });
}

// UPDATE MULTIPLE
function updateSubSubject(id, data) {
    data.append("_method", "PUT");

    return $.ajax({
        url: SUB_SUBJECT_API_URL + "/" + id,
        method: "POST",
        data: data,
        dataType: "json",
        processData: false,
        contentType: false,
        headers: getSubSubjectHeaders()
    });
}

// DELETE ONE
function deleteSubSubject(id) {
    return $.ajax({
        url: SUB_SUBJECT_API_URL + "/" + id,
        method: "DELETE",
        dataType: "json",
        headers: getSubSubjectHeaders()
    });
}
