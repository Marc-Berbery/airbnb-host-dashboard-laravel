// Import FullCalendar plugins
import { Calendar } from "@fullcalendar/core";
import dayGridPlugin from "@fullcalendar/daygrid";
import interactionPlugin from "@fullcalendar/interaction";

// Initialize FullCalendar
document.addEventListener("DOMContentLoaded", function () {
    const calendarEl = document.getElementById("calendar");
    const titleEl = document.querySelector("h1"); // Target the title element

    // Create a notification container below the title
    const notificationContainer = document.createElement("div");
    notificationContainer.id = "notification-container";
    notificationContainer.style.textAlign = "center";
    notificationContainer.style.margin = "10px";

    notificationContainer.style.height = "40px"; // Reserve space for the notification
    notificationContainer.style.display = "flex";
    notificationContainer.style.alignItems = "center";
    notificationContainer.style.justifyContent = "center";
    titleEl.after(notificationContainer); // Add it right below the title

    if (calendarEl) {
        const propertyId = calendarEl.dataset.propertyId; // Fetch property ID from the Blade file

        const calendar = new Calendar(calendarEl, {
            plugins: [dayGridPlugin, interactionPlugin],
            initialView: "dayGridMonth",

            // Load events dynamically from the backend
            events: `/properties/${propertyId}/availability`,

            // Enable date click functionality
            dateClick: function (info) {
                toggleAvailability(info.dateStr, propertyId, calendar);
            },

            // Handle event clicks
            eventClick: function (info) {
                if (info.event.title === "Unavailable") {
                    toggleAvailability(
                        info.event.startStr,
                        propertyId,
                        calendar,
                        true
                    );
                }
            },
        });

        calendar.render();
    }
});

// Function to toggle availability
function toggleAvailability(
    date,
    propertyId,
    calendar,
    forceAvailable = false
) {
    const newStatus = forceAvailable ? "available" : "unavailable";

    fetch(`/properties/${propertyId}/availability`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content"),
        },
        body: JSON.stringify({ date, status: newStatus }),
    })
        .then((response) => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then((data) => {
            if (data.message) {
                showNotification(data.message, "success");
            } else {
                showNotification("An unexpected error occurred.", "error");
            }
            calendar.refetchEvents(); // Reload events to update the calendar
        })
        .catch((error) => {
            console.error("Error:", error);
            showNotification("An error occurred. Please try again.", "error");
        });
}

// Function to show notifications
function showNotification(message, type) {
    const notificationContainer = document.getElementById(
        "notification-container"
    );

    // Briefly clear the notification
    notificationContainer.innerHTML = "";
    setTimeout(() => {
        // Create a new notification element after a brief delay
        const notification = document.createElement("div");
        notification.className = `notification ${type}`;
        notification.textContent = message;

        // Add styling to the notification
        notification.style.margin = "0 auto";
        notification.style.padding = "10px 20px";
        notification.style.borderRadius = "5px";
        notification.style.width = "80%";
        notification.style.maxWidth = "600px";
        notification.style.color = type === "success" ? "#155724" : "#721c24";
        notification.style.backgroundColor =
            type === "success" ? "#d4edda" : "#f8d7da";
        notification.style.border = `1px solid ${
            type === "success" ? "#c3e6cb" : "#f5c6cb"
        }`;
        notification.style.fontWeight = "bold";
        notification.style.fontSize = "1rem";

        // Add the notification to the container
        notificationContainer.appendChild(notification);
    }, 300); // Delay of 300ms
}
