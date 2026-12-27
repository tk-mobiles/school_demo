"use strict";

const STUDENT_TYPE_API_URL = "/api/student-types";

function getStudentTypeHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    };
}

// GET ALL
function getStudentTypes() {
    return $.ajax({
        url: STUDENT_TYPE_API_URL,
        method: "GET",
        dataType: "json",
        headers: getStudentTypeHeaders(),
    });
}

// GET BY ID
function getStudentType(id) {
    return $.ajax({
        url: STUDENT_TYPE_API_URL + "/" + id,
        method: "GET",
        dataType: "json",
        headers: getStudentTypeHeaders(),
    });
}

// CREATE
function storeStudentType(data) {
    return $.ajax({
        url: STUDENT_TYPE_API_URL,
        method: "POST",
        data: data,
        dataType: "json",
        headers: getStudentTypeHeaders(),
    });
}

// UPDATE
function updateStudentType(id, data) {
    return $.ajax({
        url: STUDENT_TYPE_API_URL + "/" + id,
        method: "POST",
        data: data + "&_method=PUT",
        dataType: "json",
        headers: getStudentTypeHeaders(),
    });
}

// DELETE
function deleteStudentType(id) {
    return $.ajax({
        url: STUDENT_TYPE_API_URL + "/" + id,
        method: "DELETE",
        dataType: "json",
        headers: getStudentTypeHeaders(),
    });
}
