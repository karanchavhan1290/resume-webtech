$(document).ready(function () {

    // Auto-convert USN to uppercase while typing
    $("#usn").on("input", function () {
        $(this).val($(this).val().toUpperCase().replace(/[^A-Z0-9]/g, ""));
    });

    // Allow digits only in Mobile Number
    $("#mobile").on("input", function () {
        $(this).val($(this).val().replace(/[^0-9]/g, ""));
    });

    // Live character counter for Address
    $("#address").on("input", function () {
        let len = $(this).val().length;
        $("#charCount").text(len + " / 200");
    });

    // Clear inline validation errors on Reset
    $("#resetBtn").on("click", function () {
        $(".error-msg").text("");
        $("input, select, textarea").removeClass("input-error");
        $("#charCount").text("0 / 200");
    });

    // Helper to display field error
    function setError(fieldSelector, errorId, message) {
        $(errorId).text(message);
        if (fieldSelector) {
            $(fieldSelector).addClass("input-error");
        }
    }

    // Form submission validation using JavaScript & jQuery
    $("#regForm").on("submit", function (event) {
        let isValid = true;
        let firstInvalid = null;

        // Clear previous errors
        $(".error-msg").text("");
        $("input, select, textarea").removeClass("input-error");

        let name     = $("#name").val().trim();
        let usn      = $("#usn").val().trim();
        let dob      = $("#dob").val();
        let gender   = $("input[name='gender']:checked").val();
        let course   = $("#course").val();
        let semester = $("#semester").val();
        let email    = $("#email").val().trim();
        let mobile   = $("#mobile").val().trim();
        let address  = $("#address").val().trim();

        // 1. Name validation
        if (name.length < 3 || !/^[A-Za-z.\s]+$/.test(name)) {
            setError("#name", "#err-name", "Enter a valid full name (at least 3 letters).");
            isValid = false;
            if (!firstInvalid) firstInvalid = "#name";
        }

        // 2. USN validation
        if (!/^[A-Z0-9]{6,12}$/.test(usn)) {
            setError("#usn", "#err-usn", "Enter a valid USN (e.g., 2JH24CS058).");
            isValid = false;
            if (!firstInvalid) firstInvalid = "#usn";
        }

        // 3. Date of Birth validation
        if (!dob) {
            setError("#dob", "#err-dob", "Please select your date of birth.");
            isValid = false;
            if (!firstInvalid) firstInvalid = "#dob";
        } else if (new Date(dob) >= new Date()) {
            setError("#dob", "#err-dob", "Date of birth must be in the past.");
            isValid = false;
            if (!firstInvalid) firstInvalid = "#dob";
        }

        // 4. Gender validation
        if (!gender) {
            setError(null, "#err-gender", "Please select a gender.");
            isValid = false;
        }

        // 5. Course validation
        if (course === "") {
            setError("#course", "#err-course", "Please select your course.");
            isValid = false;
            if (!firstInvalid) firstInvalid = "#course";
        }

        // 6. Semester validation
        if (semester === "") {
            setError("#semester", "#err-semester", "Please select your semester.");
            isValid = false;
            if (!firstInvalid) firstInvalid = "#semester";
        }

        // 7. Email validation
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            setError("#email", "#err-email", "Enter a valid email address.");
            isValid = false;
            if (!firstInvalid) firstInvalid = "#email";
        }

        // 8. 10-digit Mobile validation
        if (!/^[0-9]{10}$/.test(mobile)) {
            setError("#mobile", "#err-mobile", "Enter a valid 10-digit mobile number.");
            isValid = false;
            if (!firstInvalid) firstInvalid = "#mobile";
        }

        // 9. Address validation
        if (address.length < 5) {
            setError("#address", "#err-address", "Please enter a complete address.");
            isValid = false;
            if (!firstInvalid) firstInvalid = "#address";
        }

        if (!isValid) {
            event.preventDefault();
            if (firstInvalid) {
                $(firstInvalid).focus();
            }
            return;
        }
    });

});
