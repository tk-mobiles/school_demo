const CLASS_SUBJECT_API_URL = "/api/class-subjects";

function getClassSubjectHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
    };
}

function getClassSubjects(filters = {}) {
    return $.ajax({
        url: CLASS_SUBJECT_API_URL,
        type: "GET",
        data: filters,
        headers: getClassSubjectHeaders()
    });
}

function getClassSubject(id) {
    return $.ajax({
        url: `${CLASS_SUBJECT_API_URL}/${id}`,
        type: "GET",
        headers: getClassSubjectHeaders()
    });
}

function storeClassSubject(data) {
    return $.ajax({
        url: CLASS_SUBJECT_API_URL,
        type: "POST",
        data: data,
        processData: false,
        contentType: false,
        headers: getClassSubjectHeaders()
    });
}

function updateClassSubject(id, data) {
    data.append("_method", "PUT");

    return $.ajax({
        url: `${CLASS_SUBJECT_API_URL}/${id}`,
        type: "POST",
        data: data,
        processData: false,
        contentType: false,
        headers: getClassSubjectHeaders()
    });
}

function deleteClassSubject(id) {
    return $.ajax({
        url: `${CLASS_SUBJECT_API_URL}/${id}`,
        type: "DELETE",
        headers: getClassSubjectHeaders()
    });
}