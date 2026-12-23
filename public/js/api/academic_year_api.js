const ACADEMIC_YEAR_API_URL = "/api/academic-years";

function getAcademicYearHeaders() {
    return {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") || "",
        "Accept": "application/json",
        "X-Requested-With": "XMLHttpRequest"
    };
}

// GET ALL (optional search query)
function getAcademicYears(search = "") {
    const trimmed = String(search || "").trim();

    return $.ajax({
        url: ACADEMIC_YEAR_API_URL,
        method: "GET",
        data: trimmed !== "" ? { search: trimmed } : {},
        dataType: "json",
        headers: getAcademicYearHeaders()
    });
}

// GET BY ID
function getAcademicYear(id) {
    return $.ajax({
        url: `${ACADEMIC_YEAR_API_URL}/${encodeURIComponent(id)}`,
        method: "GET",
        dataType: "json",
        headers: getAcademicYearHeaders()
    });
}

// CREATE
function storeAcademicYear(data) {
    return $.ajax({
        url: ACADEMIC_YEAR_API_URL,
        method: "POST",
        data: data,
        dataType: "json",
        headers: getAcademicYearHeaders()
    });
}

// UPDATE
function updateAcademicYear(id, data) {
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
        url: `${ACADEMIC_YEAR_API_URL}/${encodeURIComponent(id)}`,
        method: "POST",
        data: payload,
        dataType: "json",
        headers: getAcademicYearHeaders()
    });
}

// DELETE
function deleteAcademicYear(id) {
    return $.ajax({
        url: `${ACADEMIC_YEAR_API_URL}/${encodeURIComponent(id)}`,
        method: "DELETE",
        dataType: "json",
        headers: getAcademicYearHeaders()
    });
}
