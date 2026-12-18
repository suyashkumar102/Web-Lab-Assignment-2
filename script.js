$(document).ready(function () {
    var form = $("#grievanceForm");
    var motionDuration = window.matchMedia("(prefers-reduced-motion: reduce)").matches ? 0 : 300;

    // Fade in the registration form when the page loads.
    $(".form-box").hide().fadeIn(motionDuration);

    // Check that at least one grievance type has been selected.
    function validateIssues() {
        var selected = $(".issue-checkbox:checked").length > 0;
        $(".issue-checkbox").first()[0].setCustomValidity(selected ? "" : "Select at least one type of issue.");
        $("#issuesError").toggleClass("d-none", selected || !form.hasClass("was-validated"));
    }

    // Check the selected document's extension and size before submission.
    function validateAttachment() {
        var input = $("#attachment")[0];
        var message = "";

        if (input.files.length > 0) {
            var file = input.files[0];
            var extension = file.name.split(".").pop().toLowerCase();

            if ($.inArray(extension, ["jpg", "jpeg", "png", "pdf"]) === -1) {
                message = "Only JPG, PNG and PDF files are allowed.";
            } else if (file.size > 2 * 1024 * 1024) {
                message = "The file size must be 2 MB or less.";
            }
        }

        input.setCustomValidity(message);
        $("#attachmentError").text(message || "Use a JPG, PNG or PDF file of 2 MB or less.");
    }

    $(".issue-checkbox").on("change", validateIssues);
    $("#attachment").on("change", validateAttachment);

    $("#description").on("input", function () {
        $("#characterCount").text($(this).val().length);
        this.setCustomValidity(this.value.trim().length >= 20 ? "" : "Enter at least 20 characters.");
    });

    // Validate the form, then send valid data to the PHP endpoint.
    form.on("submit", function (event) {
        form.addClass("was-validated");

        $("#fullName, #email, #mobile, #city, #subject, #location, #description").each(function () {
            $(this).val($(this).val().trim());
        });
        $("#characterCount").text($("#description").val().length);

        validateIssues();
        validateAttachment();

        // Also check the description after trimming spaces from its ends.
        var description = $("#description")[0];
        description.setCustomValidity(description.value.length >= 20 ? "" : "Enter at least 20 characters.");

        if (!this.checkValidity()) {
            event.preventDefault();
            $("#formAlert").stop(true, true).slideDown(motionDuration);
            $(this.querySelector("input:invalid, select:invalid, textarea:invalid")).trigger("focus");
        } else {
            $("#formAlert").stop(true, true).slideUp(motionDuration);
        }
    });

    form.on("reset", function () {
        form.removeClass("was-validated");
        $("#description, #attachment, #issueRoads").each(function () {
            this.setCustomValidity("");
        });
        $("#issuesError").addClass("d-none");
        $("#characterCount").text("0");
        $("#formAlert").stop(true, true).slideUp(motionDuration);
    });
});
