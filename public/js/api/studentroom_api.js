const STUDENTROOM_API_URL = "/api/student-room";

/*
|--------------------------------------------------------------------------
| HEADERS
|--------------------------------------------------------------------------
*/

function getStudentRoomHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    };
}

/*
|--------------------------------------------------------------------------
| GET ALL STUDENT ROOMS
|--------------------------------------------------------------------------
*/

function getStudentRooms(data = {}) {
    return $.ajax({
        url: STUDENTROOM_API_URL,
        method: "GET",
        data: data,
        dataType: "json",
        headers: getStudentRoomHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| GET CLASS TYPES
|--------------------------------------------------------------------------
*/

function getStudentRoomClassTypes() {
    return $.ajax({
        url: STUDENTROOM_API_URL + "/class-types",
        method: "GET",
        dataType: "json",
        headers: getStudentRoomHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| GET DEFAULT FILTERS BY CLASS TYPE
|--------------------------------------------------------------------------
*/

function getStudentRoomDefaults(classType) {
    return $.ajax({
        url: STUDENTROOM_API_URL + "/defaults",
        method: "GET",
        data: {
            class_type: classType,
        },
        dataType: "json",
        headers: getStudentRoomHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| GET SCHOOL CLASSES
|--------------------------------------------------------------------------
*/

function getStudentRoomSchoolClasses(classType, classLevelId = "") {
    return $.ajax({
        url: STUDENTROOM_API_URL + "/school-classes",
        method: "GET",
        data: {
            class_type: classType,
            classlevel_id: classLevelId,
        },
        dataType: "json",
        headers: getStudentRoomHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| GET ROOMS
|--------------------------------------------------------------------------
*/

function getStudentRoomRooms(schoolclassId = "", classType = "") {
    return $.ajax({
        url: STUDENTROOM_API_URL + "/rooms",
        method: "GET",
        data: {
            schoolclass_id: schoolclassId,
            class_type: classType,
        },
        dataType: "json",
        headers: getStudentRoomHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| GET STUDENTS
|--------------------------------------------------------------------------
*/

function getStudentRoomStudents(schoolclassId, academicYearId) {
    return $.ajax({
        url: STUDENTROOM_API_URL + "/students",
        method: "GET",
        data: {
            schoolclass_id: schoolclassId,
            academic_year_id: academicYearId,
        },
        dataType: "json",
        headers: getStudentRoomHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| GET ONE
|--------------------------------------------------------------------------
*/

function getStudentRoom(id) {
    return $.ajax({
        url: STUDENTROOM_API_URL + "/" + id,
        method: "GET",
        dataType: "json",
        headers: getStudentRoomHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| BULK STORE
|--------------------------------------------------------------------------
*/

function storeBulkStudentRoom(data) {
    return $.ajax({
        url: STUDENTROOM_API_URL + "/bulk",
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getStudentRoomHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| UPDATE
|--------------------------------------------------------------------------
*/

function updateStudentRoom(id, data) {
    data.append("_method", "PUT");

    return $.ajax({
        url: STUDENTROOM_API_URL + "/" + id,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getStudentRoomHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| DELETE
|--------------------------------------------------------------------------
*/

function deleteStudentRoom(id) {
    return $.ajax({
        url: STUDENTROOM_API_URL + "/" + id,
        method: "DELETE",
        dataType: "json",
        headers: getStudentRoomHeaders(),
    });
}
