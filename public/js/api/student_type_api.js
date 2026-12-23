const STUDENT_TYPE_API_URL = "/api/student-types";

function getStudentTypeHeaders(isJson = false) {
    const headers = {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") || "",
        "Accept": "application/json",
        "X-Requested-With": "XMLHttpRequest"
    };

    if (isJson) {
        headers["Content-Type"] = "application/json";
    }

    return headers;
}

// GET ALL (optional search query)
function getStudentTypes(search = "") {
    const trimmed = String(search || "").trim();

    return $.ajax({
        url: STUDENT_TYPE_API_URL,
        method: "GET",
        data: trimmed !== "" ? { search: trimmed } : {},
        dataType: "json",
        headers: {
            "Accept": "application/json",
            "X-Requested-With": "XMLHttpRequest"
        }
    });
}

// GET BY ID
function getStudentType(id) {
    return $.ajax({
        url: `${STUDENT_TYPE_API_URL}/${encodeURIComponent(id)}`,
        method: "GET",
        dataType: "json",
        headers: {
            "Accept": "application/json",
            "X-Requested-With": "XMLHttpRequest"
        }
    });
}

// CREATE
function storeStudentType(data) {
    const isFormData = data instanceof FormData;

    return $.ajax({
        url: STUDENT_TYPE_API_URL,
        method: "POST",
        data: data,
        dataType: "json",
        processData: !isFormData,
        contentType: isFormData ? false : "application/x-www-form-urlencoded; charset=UTF-8",
        headers: getStudentTypeHeaders(false)
    });
}

// UPDATE (supports FormData, URLSearchParams, serialized strings, and plain objects)
function updateStudentType(id, data) {
    const url = `${STUDENT_TYPE_API_URL}/${encodeURIComponent(id)}`;

    if (data instanceof FormData) {
        if (!data.has("_method")) {
            data.append("_method", "PUT");
        }

        return $.ajax({
            url: url,
            method: "POST",
            data: data,
            dataType: "json",
            processData: false,
            contentType: false,
            headers: getStudentTypeHeaders(false)
        });
    }

    if (data instanceof URLSearchParams) {
        if (!data.has("_method")) {
            data.set("_method", "PUT");
        }

        return $.ajax({
            url: url,
            method: "POST",
            data: data.toString(),
            dataType: "json",
            headers: getStudentTypeHeaders(false)
        });
    }

    let payload;
    if (typeof data === "string") {
        const cleaned = data.replace(/^\?/, "");
        payload = /(?:^|&)_method=/.test(cleaned)
            ? cleaned
            : (cleaned ? `${cleaned}&_method=PUT` : "_method=PUT");
    } else {
        payload = { ...(data || {}), _method: "PUT" };
    }

    return $.ajax({
        url: url,
        method: "POST",
        data: payload,
        dataType: "json",
        headers: getStudentTypeHeaders(false)
    });
}

// DELETE
function deleteStudentType(id) {
    return $.ajax({
        url: `${STUDENT_TYPE_API_URL}/${encodeURIComponent(id)}`,
        method: "DELETE",
        dataType: "json",
        headers: getStudentTypeHeaders(false)
    });
}
