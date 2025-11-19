document.addEventListener("DOMContentLoaded", () => {
  const now = new Date();
  const reminder = document.getElementById("reminder");
  if (reminder) {
    reminder.innerText = `Today: ${now.toDateString()}`;
  }

  // Example reminder alert
  if (window.location.pathname.includes("dashboard.php")) {
    setTimeout(() => {
      alert("Reminder: You have an appointment scheduled tomorrow at 10:00 AM.");
    }, 3000);
  }
});
