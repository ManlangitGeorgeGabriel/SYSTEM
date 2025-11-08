// Fetch notifications every 10 seconds
function fetchNotifications(role) {
    fetch(`../api/notification_api.php?action=fetch&role=${role}`)
        .then(res => res.json())
        .then(data => {
            const list = document.querySelector("#notificationList");
            if (!list) return;
            list.innerHTML = "";

            data.forEach(n => {
                const li = document.createElement("li");
                li.textContent = `${n.message} (${n.date_sent})`;
                list.appendChild(li);
            });
        })
        .catch(err => console.error("Notification Error:", err));
}

// Auto-refresh notifications
setInterval(() => {
    const role = document.querySelector("#userRole")?.value;
    if (role) fetchNotifications(role);
}, 10000);
