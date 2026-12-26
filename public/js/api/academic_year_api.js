"use strict";

/*
|--------------------------------------------------------------------------
| ACADEMIC YEAR API URL
|--------------------------------------------------------------------------
*/

const ACADEMIC_YEAR_API_URL = "/api/academic-years";

/*
|--------------------------------------------------------------------------
| HEADERS
|--------------------------------------------------------------------------
*/

function getAcademicYearHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    };
}

/*
|--------------------------------------------------------------------------
| GET ALL
|--------------------------------------------------------------------------
*/

function getAcademicYears() {
    return $.ajax({
        url: ACADEMIC_YEAR_API_URL,
        method: "GET",
        dataType: "json",
        headers: getAcademicYearHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| GET BY ID
|--------------------------------------------------------------------------
*/

function getAcademicYear(id) {
    return $.ajax({
        url: ACADEMIC_YEAR_API_URL + "/" + id,
        method: "GET",
        dataType: "json",
        headers: getAcademicYearHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| CREATE
|--------------------------------------------------------------------------
*/

function storeAcademicYear(data) {
    return $.ajax({
        url: ACADEMIC_YEAR_API_URL,
        method: "POST",
        data: data,
        dataType: "json",
        headers: getAcademicYearHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| UPDATE
|--------------------------------------------------------------------------
*/

function updateAcademicYear(id, data) {
    return $.ajax({
        url: ACADEMIC_YEAR_API_URL + "/" + id,
        method: "POST",
        data: data + "&_method=PUT",
        dataType: "json",
        headers: getAcademicYearHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| DELETE
|--------------------------------------------------------------------------
*/

function deleteAcademicYear(id) {
    return $.ajax({
        url: ACADEMIC_YEAR_API_URL + "/" + id,
        method: "DELETE",
        dataType: "json",
        headers: getAcademicYearHeaders(),
    });
}
