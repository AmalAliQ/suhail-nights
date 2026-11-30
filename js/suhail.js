function showErrorList(errors) {
    var message = "Please correct the following " + errors.length + " problem(s):\n";
    for (var i = 0; i < errors.length; i++) {
        message = message + "\n" + (i + 1) + ". " + errors[i];
    }
    alert(message);
}

function hasOnlyAllowed(text, allowed) {
    for (var i = 0; i < text.length; i++) {
        if (allowed.indexOf(text.charAt(i)) === -1) {
            return false;
        }
    }
    return true;
}

var letters = "abcdefghijklmnopqrstuvwxyz";
var digits = "0123456789";

function isMobileNumber(text) {
    return text.length === 10 && hasOnlyAllowed(text, digits) && text.indexOf("05") === 0;
}

function isEmailAddress(text) {
    var atPlace = text.indexOf("@");
    var dotPlace = text.lastIndexOf(".");
    return atPlace > 0 && dotPlace > atPlace + 1 && dotPlace < text.length - 2 && hasOnlyAllowed(text, letters + digits + "_-.@");
}

function checkEnrolForm() {
    var fullName = document.getElementById("full_name").value;
    var email = document.getElementById("email").value;
    var mobile = document.getElementById("mobile").value;
    var secret = document.getElementById("secret").value;
    var secretAgain = document.getElementById("secret_again").value;
    var errors = [];

    if (fullName.length < 3 || !hasOnlyAllowed(fullName, letters + letters.toUpperCase() + " -")) {
        errors.push("Full name must contain 3 to 60 letters, spaces, or hyphens.");
    }
    if (!isEmailAddress(email)) {
        errors.push("Email address is not valid. Use lowercase letters.");
    }
    if (!isMobileNumber(mobile)) {
        errors.push("Mobile number must contain 10 digits and start with 05.");
    }
    if (secret.length < 8) {
        errors.push("Password must contain at least 8 characters.");
    }
    if (secret !== secretAgain) {
        errors.push("The two passwords do not match.");
    }

    if (errors.length > 0) {
        showErrorList(errors);
        return false;
    }
    return true;
}

function checkSigninForm() {
    var email = document.getElementById("login_email").value;
    var secret = document.getElementById("login_secret").value;
    var errors = [];

    if (!isEmailAddress(email)) {
        errors.push("Email address is not valid. Use lowercase letters.");
    }
    if (secret.length === 0) {
        errors.push("Password is required.");
    }

    if (errors.length > 0) {
        showErrorList(errors);
        return false;
    }
    return true;
}

function chosenRide() {
    if (document.getElementById("ride_own").checked) {
        return "own";
    }
    if (document.getElementById("ride_shuttle").checked) {
        return "shuttle";
    }
    return "";
}

function seatsAreValid(text) {
    return text.length === 1 && "123456".indexOf(text) !== -1;
}

function checkPassForm() {
    var nightCode = document.getElementById("night_code").value;
    var seatsText = document.getElementById("seats").value;
    var note = document.getElementById("guest_note").value;
    var rulesOk = document.getElementById("rules_ok").checked;
    var errors = [];

    if (nightCode === "") {
        errors.push("Choose a sky night.");
    }
    if (!seatsAreValid(seatsText)) {
        errors.push("Seats must be a whole number from 1 to 6.");
    }
    if (chosenRide() === "") {
        errors.push("Choose how the group travels to camp.");
    }
    if (note.length > 120 || !hasOnlyAllowed(note, letters + letters.toUpperCase() + digits + " .,-")) {
        errors.push("The note accepts up to 120 letters, digits, spaces, commas, periods, and hyphens.");
    }
    if (!rulesOk) {
        errors.push("The camp rules must be accepted.");
    }

    if (errors.length > 0) {
        showErrorList(errors);
        return false;
    }
    return true;
}

function addFeeLine(list, text) {
    var line = document.createElement("li");
    var words = document.createTextNode(text);
    line.appendChild(words);
    list.appendChild(line);
}

function refreshTotal() {
    var nightCode = document.getElementById("night_code").value;
    var seatsText = document.getElementById("seats").value;
    var panel = document.getElementById("fee_panel");
    var list = document.getElementById("fee_lines");
    var totalBox = document.getElementById("total_sar");
    var seatFee = 0;
    var shuttleFee = Number(panel.getAttribute("data-shuttle"));
    var scopeFee = Number(panel.getAttribute("data-scope"));
    var total = 0;

    if (nightCode !== "") {
        seatFee = Number(document.getElementById("night_" + nightCode).getAttribute("data-fee"));
    }

    list.innerHTML = "";

    if (seatFee === 0 || !seatsAreValid(seatsText)) {
        addFeeLine(list, "Choose a night and enter the number of seats.");
        totalBox.innerHTML = "0";
        return;
    }

    var seats = Number(seatsText);
    total = seats * seatFee;
    addFeeLine(list, seats + " seat(s) x SAR " + seatFee + " = SAR " + (seats * seatFee));

    if (chosenRide() === "shuttle") {
        total = total + seats * shuttleFee;
        addFeeLine(list, "Camp shuttle: " + seats + " x SAR " + shuttleFee + " = SAR " + (seats * shuttleFee));
    }
    if (document.getElementById("scope_addon").checked) {
        total = total + scopeFee;
        addFeeLine(list, "Private telescope time = SAR " + scopeFee);
    }

    totalBox.innerHTML = total;
}

var enrolForm = document.getElementById("enrol_form");
var signinForm = document.getElementById("signin_form");
var passForm = document.getElementById("pass_form");

if (enrolForm) {
    enrolForm.onsubmit = checkEnrolForm;
}
if (signinForm) {
    signinForm.onsubmit = checkSigninForm;
}
if (passForm) {
    passForm.onsubmit = checkPassForm;
    passForm.onchange = refreshTotal;
    passForm.oninput = refreshTotal;
    refreshTotal();
}
