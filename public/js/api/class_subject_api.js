const CLASS_SUBJECT_API_URL = "/api/class-subjects";

/*
|--------------------------------------------------------------------------
| HEADERS
|--------------------------------------------------------------------------
*/

function getClassSubjectHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    };
}

/*
|--------------------------------------------------------------------------
| GET ALL CLASS SUBJECTS
|--------------------------------------------------------------------------
*/

function getClassSubjects(filters = {}) {
    return $.ajax({
        url: CLASS_SUBJECT_API_URL,
        type: "GET",
        data: filters,
        dataType: "json",
        headers: getClassSubjectHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| GET ONE CLASS SUBJECT
|--------------------------------------------------------------------------
*/

function getClassSubject(id) {
    return $.ajax({
        url: `${CLASS_SUBJECT_API_URL}/${id}`,
        type: "GET",
        dataType: "json",
        headers: getClassSubjectHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| STORE CLASS SUBJECT
|--------------------------------------------------------------------------
*/

function storeClassSubject(data) {
    return $.ajax({
        url: CLASS_SUBJECT_API_URL,
        type: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getClassSubjectHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| UPDATE CLASS SUBJECT
|--------------------------------------------------------------------------
*/

function updateClassSubject(id, data) {
    if (!(data instanceof FormData)) {
        return $.Deferred()
            .reject({
                responseJSON: {
                    message: "Invalid FormData.",
                },
            })
            .promise();
    }

    data.append("_method", "PUT");

    return $.ajax({
        url: `${CLASS_SUBJECT_API_URL}/${id}`,
        type: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getClassSubjectHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| DELETE CLASS SUBJECT
|--------------------------------------------------------------------------
*/

function deleteClassSubject(id) {
    return $.ajax({
        url: `${CLASS_SUBJECT_API_URL}/${id}`,
        type: "DELETE",
        dataType: "json",
        headers: getClassSubjectHeaders(),
    });
}
