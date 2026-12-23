const STUDENT_STAY_API_URL = "/api/student-stays";

function getStudentStayHeaders() {
    return {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") || "",
        "Accept": "application/json",
        "X-Requested-With": "XMLHttpRequest"
    };
}

// GET ALL (optional search query)
function getStudentStays(search = "") {
    const trimmed = String(search || "").trim();

    return $.ajax({
        url: STUDENT_STAY_API_URL,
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
function getStudentStay(id) {
    return $.ajax({
        url: `${STUDENT_STAY_API_URL}/${encodeURIComponent(id)}`,
        method: "GET",
        dataType: "json",
        headers: {
            "Accept": "application/json",
            "X-Requested-With": "XMLHttpRequest"
        }
    });
}

// CREATE
function storeStudentStay(data) {
    return $.ajax({
        url: STUDENT_STAY_API_URL,
        method: "POST",
        data: data,
        dataType: "json",
        headers: getStudentStayHeaders()
    });
}

// UPDATE
function updateStudentStay(id, data) {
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
        url: `${STUDENT_STAY_API_URL}/${encodeURIComponent(id)}`,
        method: "POST",
        data: payload,
        dataType: "json",
        headers: getStudentStayHeaders()
    });
}

// DELETE
function deleteStudentStay(id) {
    return $.ajax({
        url: `${STUDENT_STAY_API_URL}/${encodeURIComponent(id)}`,
        method: "DELETE",
        dataType: "json",
        headers: getStudentStayHeaders()
    });
}
