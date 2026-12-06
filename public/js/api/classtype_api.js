
const CLASS_TYPE_API_URL = "/api/class-types";

// CSRF Headers
function getClassTypeHeaders() {
    return {
        "Accept": "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
    };
}

// Get all class types
function getClassTypes() {
    return $.ajax({
        url: CLASS_TYPE_API_URL,
        method: "GET",
        dataType: "json",
        headers: getClassTypeHeaders()
    });
}

// Get one class type
function getClassType(id) {
    return $.ajax({
        url: CLASS_TYPE_API_URL + "/" + id,
        method: "GET",
        dataType: "json",
        headers: getClassTypeHeaders()
    });
}

// Create class type
function storeClassType(data) {
    return $.ajax({
        url: CLASS_TYPE_API_URL,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getClassTypeHeaders()
    });
}

// Update class type
function updateClassType(id, data) {
    data.set("_method", "PUT");

    return $.ajax({
        url: CLASS_TYPE_API_URL + "/" + id,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getClassTypeHeaders()
    });
}

// Delete class type
function deleteClassType(id) {
    return $.ajax({
        url: CLASS_TYPE_API_URL + "/" + id,
        method: "DELETE",
        dataType: "json",
        headers: getClassTypeHeaders()
    });
}
