const SCORE_API_URL = "/api/scores";

/*
|--------------------------------------------------------------------------
| HEADERS
|--------------------------------------------------------------------------
*/

function getScoreHeaders() {
    return {
        Accept: "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    };
}

/*
|--------------------------------------------------------------------------
| GET SCORE OPTIONS
|--------------------------------------------------------------------------
*/

function getScoreOptions(filters = {}) {
    return $.ajax({
        url: `${SCORE_API_URL}/options`,
        method: "GET",
        data: filters,
        dataType: "json",
        headers: getScoreHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| GET STUDENTS AND SCORE SHEET
|--------------------------------------------------------------------------
*/

function getScoreStudents(filters = {}) {
    return $.ajax({
        url: `${SCORE_API_URL}/students`,
        method: "GET",
        data: filters,
        dataType: "json",
        headers: getScoreHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| GET SCORE LIST
|--------------------------------------------------------------------------
*/

function getScores(filters = {}) {
    return $.ajax({
        url: SCORE_API_URL,
        method: "GET",
        data: filters,
        dataType: "json",
        headers: getScoreHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| GET SINGLE SCORE
|--------------------------------------------------------------------------
*/

function getScore(id) {
    return $.ajax({
        url: `${SCORE_API_URL}/${encodeURIComponent(id)}`,
        method: "GET",
        dataType: "json",
        headers: getScoreHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| STORE SCORES
|--------------------------------------------------------------------------
*/

function storeScores(formData) {
    return $.ajax({
        url: `${SCORE_API_URL}/save`,
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getScoreHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| UPDATE SCORE
|--------------------------------------------------------------------------
*/

function updateScore(id, formData) {
    formData.append("_method", "PUT");

    return $.ajax({
        url: `${SCORE_API_URL}/${encodeURIComponent(id)}`,
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getScoreHeaders(),
    });
}

/*
|--------------------------------------------------------------------------
| DELETE SCORE
|--------------------------------------------------------------------------
*/

function deleteScore(id) {
    return $.ajax({
        url: `${SCORE_API_URL}/${encodeURIComponent(id)}`,
        method: "DELETE",
        dataType: "json",
        headers: getScoreHeaders(),
    });
}
