function validateRegistration() {
    const password = document.querySelector("#password").value;
    const confirm = document.querySelector("#confirm_password").value;

    if (password !== confirm) {
        alert("Passwords do not match!");
        return false;
    }
    return true;
}

function validateEventForm() {
    const name = document.querySelector("#event_name").value.trim();
    const start = document.querySelector("#start_date").value;
    const end = document.querySelector("#end_date").value;

    if (!name || !start || !end) {
        alert("Please fill all event fields.");
        return false;
    }
    if (new Date(end) < new Date(start)) {
        alert("End date must be after start date.");
        return false;
    }
    return true;
}
