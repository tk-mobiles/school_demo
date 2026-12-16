$(document).ready(function () {

    function showClassSubjectAlert(message, type = "success") {
        $("#classSubjectAlert")
            .removeClass("d-none alert-success alert-danger alert-warning")
            .addClass(`alert-${type}`)
            .text(message);
    }

    function showClassSubjectErrors(xhr) {
        let message = xhr.responseJSON?.message || "Something went wrong.";

        if (xhr.responseJSON?.errors) {
            message = Object.values(xhr.responseJSON.errors)
                .flat()
                .join("\n");
        }

        showClassSubjectAlert(message, "danger");
    }

    function loadClassSubjects() {
        if (!$("#classSubjectTableBody").length) return;

        getClassSubjects({
            search: $("#classSubjectSearch").val(),
            schoolclass_id: $("#schoolClassFilter").val(),
            subject_id: $("#classSubjectFilter").val(),
            status: $("#classSubjectStatusFilter").val()
        }).done(function (response) {
            let rows = "";

            if (!response.length) {
                rows = `
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            No class subjects found.
                        </td>
                    </tr>`;
            } else {
                $.each(response, function (index, item) {
                    const className = item.school_class
                        ? item.school_class.class_name
                        : "-";

                    const subjectName = item.subject
                        ? item.subject.subject_name
                        : "-";

                    rows += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${$("<div>").text(className).html()}</td>
                            <td>${$("<div>").text(subjectName).html()}</td>
                            <td>
                                <span class="badge ${item.status ? "bg-success" : "bg-secondary"}">
                                    ${item.status ? "Active" : "Inactive"}
                                </span>
                            </td>
                            <td>
                                <a href="/class-subjects/${item.class_subject_id}/edit"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button type="button"
                                    class="btn btn-sm btn-danger"
                                    onclick="removeClassSubject(${item.class_subject_id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                });
            }

            $("#classSubjectTableBody").html(rows);
        }).fail(showClassSubjectErrors);
    }

    $("#classSubjectSearch, #schoolClassFilter, #classSubjectFilter, #classSubjectStatusFilter")
        .on("keyup change", loadClassSubjects);

    $("#resetClassSubjectFilter").on("click", function () {
        $("#classSubjectSearch").val("");
        $("#schoolClassFilter").val("");
        $("#classSubjectFilter").val("");
        $("#classSubjectStatusFilter").val("");
        loadClassSubjects();
    });

    $("#classSubjectCreateForm").on("submit", function (e) {
        e.preventDefault();

        const button = $("#btnSaveClassSubject");
        button.prop("disabled", true);

        storeClassSubject(new FormData(this))
            .done(function (response) {
                alert(response.message);
                window.location.href = "/class-subjects";
            })
            .fail(showClassSubjectErrors)
            .always(function () {
                button.prop("disabled", false);
            });
    });

    $("#classSubjectEditForm").on("submit", function (e) {
        e.preventDefault();

        const id = $("#class_subject_id").val();
        const button = $("#btnUpdateClassSubject");

        button.prop("disabled", true);

        updateClassSubject(id, new FormData(this))
            .done(function (response) {
                alert(response.message);
                window.location.href = "/class-subjects";
            })
            .fail(showClassSubjectErrors)
            .always(function () {
                button.prop("disabled", false);
            });
    });

    loadClassSubjects();
});

function removeClassSubject(id) {
    if (!confirm("Are you sure you want to delete this class subject?")) {
        return;
    }

    deleteClassSubject(id)
        .done(function (response) {
            alert(response.message);
            $("#classSubjectSearch").trigger("change");
        })
        .fail(function (xhr) {
            alert(xhr.responseJSON?.message || "Delete failed.");
        });
}