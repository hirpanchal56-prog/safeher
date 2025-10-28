// Handle Logout
const logoutBtn = document.getElementById("logoutBtn");
if (logoutBtn) {
  logoutBtn.addEventListener("click", function (e) {
    e.preventDefault();
    localStorage.removeItem("loggedInUser");
    alert("You have been logged out successfully!");
    window.location.href = "index.html";
  });
}

// Function to simulate or add new alerts (can be triggered from emergency button)
function addAlert(user, type, message) {
  const alerts = JSON.parse(localStorage.getItem("alerts")) || [];
  const newAlert = {
    user: user,
    type: type,
    message: message,
    time: new Date().toLocaleString(),
  };
  alerts.unshift(newAlert); // add to top
  localStorage.setItem("alerts", JSON.stringify(alerts));
}

// Function to display alerts in the dashboard
function loadAlerts() {
  const alertTableBody = document.getElementById("alertTableBody");
  if (!alertTableBody) return;

  const alerts = JSON.parse(localStorage.getItem("alerts")) || [];
  alertTableBody.innerHTML = "";

  if (alerts.length === 0) {
    alertTableBody.innerHTML = `<tr><td colspan="4">No alerts found.</td></tr>`;
    return;
  }

  alerts.forEach(alert => {
    const row = `<tr>
      <td>${alert.user}</td>
      <td>${alert.type}</td>
      <td>${alert.message}</td>
      <td>${alert.time}</td>
    </tr>`;
    alertTableBody.innerHTML += row;
  });
}

// Automatically load alerts when dashboard page opens
document.addEventListener("DOMContentLoaded", loadAlerts);

// Example usage (optional): Trigger an alert when emergency button is pressed
const emergencyBtn = document.querySelector(".emergency-btn");
if (emergencyBtn) {
  emergencyBtn.addEventListener("click", () => {
    addAlert("TestUser", "Emergency", "SOS Triggered!");
    alert("Emergency alert has been sent!");
  });
}
