$(document).ready(function () {
    function showSubSubjectAlert(message, type = "success") {
        $("#subSubjectAlert")
            .removeClass("d-none alert-success alert-danger alert-warning")
            .addClass(`alert-${type}`)
            .text(message);
    }

    function showSubSubjectErrors(xhr) {
        let message = xhr.responseJSON?.message || "Something went wrong.";

        if (xhr.responseJSON?.errors) {
            message = Object.values(xhr.responseJSON.errors).flat().join("\n");
        }

        showSubSubjectAlert(message, "danger");
    }

    function loadSubSubjects() {
        if (!$("#subSubjectTableBody").length) return;

        getSubSubjects({
            search: $("#subSubjectSearch").val(),
            subject_id: $("#subjectFilter").val(),
            status: $("#subSubjectStatusFilter").val(),
        })
            .done(function (response) {
                let rows = "";

                if (!response.length) {
                    rows = `
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            No sub subjects found.
                        </td>
                    </tr>`;
                } else {
                    $.each(response, function (index, item) {
                        const subjectName = item.subject
                            ? item.subject.subject_name
                            : "-";

                        rows += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${$("<div>").text(subjectName).html()}</td>
                            <td>${$("<div>").text(item.sub_subject_name).html()}</td>
                            <td>
                                <span class="badge ${item.status ? "bg-success" : "bg-secondary"}">
                                    ${item.status ? "Active" : "Inactive"}
                                </span>
                            </td>
                            <td>
                                <a href="/sub-subjects/${item.sub_subject_id}/edit"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button type="button"
                                    class="btn btn-sm btn-danger"
                                    onclick="removeSubSubject(${item.sub_subject_id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                    });
                }

                $("#subSubjectTableBody").html(rows);
            })
            .fail(showSubSubjectErrors);
    }

    $("#subSubjectSearch, #subjectFilter, #subSubjectStatusFilter").on(
        "keyup change",
        loadSubSubjects,
    );

    $("#resetSubSubjectFilter").on("click", function () {
        $("#subSubjectSearch").val("");
        $("#subjectFilter").val("");
        $("#subSubjectStatusFilter").val("");
        loadSubSubjects();
    });

    $("#subSubjectCreateForm").on("submit", function (e) {
        e.preventDefault();

        const button = $("#btnSaveSubSubject");
        button.prop("disabled", true);

        storeSubSubject(new FormData(this))
            .done(function (response) {
                alert(response.message);
                window.location.href = "/sub-subjects";
            })
            .fail(showSubSubjectErrors)
            .always(function () {
                button.prop("disabled", false);
            });
    });

    $("#subSubjectEditForm").on("submit", function (e) {
        e.preventDefault();

        const id = $("#sub_subject_id").val();
        const button = $("#btnUpdateSubSubject");

        button.prop("disabled", true);

        updateSubSubject(id, new FormData(this))
            .done(function (response) {
                alert(response.message);
                window.location.href = "/sub-subjects";
            })
            .fail(showSubSubjectErrors)
            .always(function () {
                button.prop("disabled", false);
            });
    });

    loadSubSubjects();
});

function removeSubSubject(id) {
    if (!confirm("Are you sure you want to delete this sub subject?")) {
        return;
    }

    deleteSubSubject(id)
        .done(function (response) {
            alert(response.message);
            $("#subSubjectSearch").trigger("change");
        })
        .fail(function (xhr) {
            alert(xhr.responseJSON?.message || "Delete failed.");
        });
}
