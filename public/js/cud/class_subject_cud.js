$(document).ready(function () {
    /*
    |--------------------------------------------------------------------------
    | COMMON FUNCTIONS
    |--------------------------------------------------------------------------
    */

    function showClassSubjectAlert(message, type = "success") {
        $("#classSubjectAlert")
            .removeClass("d-none alert-success alert-danger alert-warning")
            .addClass(`alert-${type}`)
            .text(message);
    }

    function showClassSubjectErrors(xhr) {
        let message = xhr.responseJSON?.message || "Something went wrong.";

        if (xhr.responseJSON?.errors) {
            message = Object.values(xhr.responseJSON.errors).flat().join("\n");
        }

        showClassSubjectAlert(message, "danger");
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD CLASS SUBJECTS
    |--------------------------------------------------------------------------
    */

    function loadClassSubjects() {
        if (!$("#classSubjectTableBody").length) return;

        getClassSubjects({
            search: $("#classSubjectSearch").val(),
            schoolclass_id: $("#schoolClassFilter").val(),
            status: $("#classSubjectStatusFilter").val(),
        })
            .done(function (response) {
                let rows = "";

                if (!response.length) {
                    rows = `
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            No class subjects found.
                        </td>
                    </tr>`;
                } else {
                    $.each(response, function (index, item) {
                        const className = item.class_name || "-";

                        const subjectNames =
                            item.subjects && item.subjects.length
                                ? item.subjects
                                      .map(function (subject) {
                                          return $("<div>")
                                              .text(subject.subject_name || "-")
                                              .html();
                                      })
                                      .join(", ")
                                : "-";

                        const classSubjectId = item.class_subject_id;

                        rows += `
                        <tr>
                            <td>${index + 1}</td>

                            <td>
                                ${$("<div>").text(className).html()}
                            </td>

                            <td>
                                ${subjectNames}
                            </td>

                            <td>
                                <a href="/class-subjects/${classSubjectId}/edit"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </td>
                        </tr>`;
                    });
                }

                $("#classSubjectTableBody").html(rows);
            })
            .fail(showClassSubjectErrors);
    }

    /*
    |--------------------------------------------------------------------------
    | FILTERS
    |--------------------------------------------------------------------------
    */

    $("#classSubjectSearch, #schoolClassFilter, #classSubjectStatusFilter").on(
        "keyup change",
        loadClassSubjects,
    );

    $("#resetClassSubjectFilter").on("click", function () {
        $("#classSubjectSearch").val("");
        $("#schoolClassFilter").val("");
        $("#classSubjectStatusFilter").val("");

        loadClassSubjects();
    });

    /*
    |--------------------------------------------------------------------------
    | CREATE CLASS SUBJECT
    |--------------------------------------------------------------------------
    */

    $("#classSubjectCreateForm").on("submit", function (e) {
        e.preventDefault();

        const form = $(this);
        const button = $("#btnSaveClassSubject");

        button.prop("disabled", true);

        storeClassSubject(new FormData(this))
            .done(function (response) {
                Swal.fire({
                    icon: "success",
                    title: "Success",
                    text: response.message,
                }).then(function () {
                    window.location.href = "/class-subjects";
                });
            })
            .fail(showClassSubjectErrors)
            .always(function () {
                button.prop("disabled", false);
            });
    });

    /*
    |--------------------------------------------------------------------------
    | UPDATE CLASS SUBJECT
    |--------------------------------------------------------------------------
    */

    $("#classSubjectEditForm").on("submit", function (e) {
        e.preventDefault();

        const form = $(this);
        const id = form.data("id");
        const button = $("#btnUpdateClassSubject");

        if (!id) {
            showClassSubjectAlert("Class Subject ID not found.", "danger");
            return;
        }

        button.prop("disabled", true);

        updateClassSubject(id, new FormData(this))
            .done(function (response) {
                Swal.fire({
                    icon: "success",
                    title: "Updated",
                    text: response.message,
                }).then(function () {
                    window.location.href = "/class-subjects";
                });
            })
            .fail(showClassSubjectErrors)
            .always(function () {
                button.prop("disabled", false);
            });
    });

    /*
    |--------------------------------------------------------------------------
    | INITIAL LOAD
    |--------------------------------------------------------------------------
    */

    loadClassSubjects();
});

/*
|--------------------------------------------------------------------------
| DELETE CLASS SUBJECT
|--------------------------------------------------------------------------
*/

function removeClassSubject(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "This class subject will be deleted.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, delete it",
        cancelButtonText: "Cancel",
    }).then(function (result) {
        if (!result.isConfirmed) return;

        deleteClassSubject(id)
            .done(function (response) {
                Swal.fire({
                    icon: "success",
                    title: "Deleted",
                    text: response.message,
                });

                $("#classSubjectSearch").trigger("change");
            })
            .fail(function (xhr) {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: xhr.responseJSON?.message || "Delete failed.",
                });
            });
    });
}
