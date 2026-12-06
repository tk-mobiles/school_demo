
const FEE_API_URL = "/api/fees";

// CSRF Headers
function getFeeHeaders() {
    return {
        "Accept": "application/json",
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
    };
}

// Get all fees
function getFees() {
    return $.ajax({
        url: FEE_API_URL,
        method: "GET",
        dataType: "json",
        headers: getFeeHeaders()
    });
}

// Get one fee
function getFee(id) {
    return $.ajax({
        url: FEE_API_URL + "/" + id,
        method: "GET",
        dataType: "json",
        headers: getFeeHeaders()
    });
}

// Create fee
function storeFee(data) {
    return $.ajax({
        url: FEE_API_URL,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getFeeHeaders()
    });
}

// Update fee
function updateFee(id, data) {
    data.append("_method", "PUT");

    return $.ajax({
        url: FEE_API_URL + "/" + id,
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        dataType: "json",
        headers: getFeeHeaders()
    });
}

// Delete fee
function deleteFee(id) {
    return $.ajax({
        url: FEE_API_URL + "/" + id,
        method: "DELETE",
        dataType: "json",
        headers: getFeeHeaders()
    });
}
