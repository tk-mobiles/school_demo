const CLASS_LEVEL_API_URL = "/api/class-levels";

// CSRF Headers
function getClassLevelHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    };
}

// Get all class levels
function getClassLevels() {
    return $.ajax({
        url: CLASS_LEVEL_API_URL,
        method: "GET",
        dataType: "json",
        headers: getClassLevelHeaders(),
    });
}

// Get one class level
function getClassLevel(id) {
    return $.ajax({
        url: CLASS_LEVEL_API_URL + "/" + id,
        method: "GET",
        dataType: "json",
        headers: getClassLevelHeaders(),
    });
}

// Create class level
function storeClassLevel(data) {
    return $.ajax({
        url: CLASS_LEVEL_API_URL,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getClassLevelHeaders(),
    });
}

// Update class level
function updateClassLevel(id, data) {
    data.set("_method", "PUT");

    return $.ajax({
        url: CLASS_LEVEL_API_URL + "/" + id,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getClassLevelHeaders(),
    });
}

// Delete class level
function deleteClassLevel(id) {
    return $.ajax({
        url: CLASS_LEVEL_API_URL + "/" + id,
        method: "DELETE",
        dataType: "json",
        headers: getClassLevelHeaders(),
    });
}
