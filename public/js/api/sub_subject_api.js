const SUB_SUBJECT_API_URL = "/api/sub-subjects";

function getSubSubjectHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
    };
}

function getSubSubjects(filters = {}) {
    return $.ajax({
        url: SUB_SUBJECT_API_URL,
        type: "GET",
        data: filters,
        headers: getSubSubjectHeaders()
    });
}

function getSubSubject(id) {
    return $.ajax({
        url: `${SUB_SUBJECT_API_URL}/${id}`,
        type: "GET",
        headers: getSubSubjectHeaders()
    });
}

function storeSubSubject(data) {
    return $.ajax({
        url: SUB_SUBJECT_API_URL,
        type: "POST",
        data: data,
        processData: false,
        contentType: false,
        headers: getSubSubjectHeaders()
    });
}

function updateSubSubject(id, data) {
    data.append("_method", "PUT");

    return $.ajax({
        url: `${SUB_SUBJECT_API_URL}/${id}`,
        type: "POST",
        data: data,
        processData: false,
        contentType: false,
        headers: getSubSubjectHeaders()
    });
}

function deleteSubSubject(id) {
    return $.ajax({
        url: `${SUB_SUBJECT_API_URL}/${id}`,
        type: "DELETE",
        headers: getSubSubjectHeaders()
    });
}