const ROOM_API_URL = "/api/rooms";

// ==========================================
// HEADERS
// ==========================================
function getRoomHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    };
}

// ==========================================
// GET ALL
// ==========================================
function getRooms(params = {}) {
    return $.ajax({
        url: ROOM_API_URL,
        method: "GET",
        data: params,
        dataType: "json",
        headers: getRoomHeaders(),
    });
}

// ==========================================
// GET ONE
// ==========================================
function getRoom(id) {
    return $.ajax({
        url: ROOM_API_URL + "/" + id,
        method: "GET",
        dataType: "json",
        headers: getRoomHeaders(),
    });
}

// ==========================================
// GET SCHOOL CLASSES
// ==========================================
function getRoomSchoolClasses(params = {}) {
    return $.ajax({
        url: ROOM_API_URL + "/school-classes",
        method: "GET",
        data: {
            class_type_id: params.class_type_id,
            classlevel_id: params.classlevel_id,
        },
        dataType: "json",
        headers: getRoomHeaders(),
    });
}

// ==========================================
// CREATE MULTIPLE ROOMS
// ==========================================
function storeRoom(data) {
    return $.ajax({
        url: ROOM_API_URL,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getRoomHeaders(),
    });
}

// ==========================================
// UPDATE GROUP ROOMS
// ==========================================
function updateRoom(id, data) {
    data.append("_method", "PUT");

    return $.ajax({
        url: ROOM_API_URL + "/" + id,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getRoomHeaders(),
    });
}

// ==========================================
// DELETE
// ==========================================
function deleteRoom(id) {
    return $.ajax({
        url: ROOM_API_URL + "/" + id,
        method: "DELETE",
        dataType: "json",
        headers: getRoomHeaders(),
    });
}
