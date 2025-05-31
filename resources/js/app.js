import echo from './echo';
import "bootstrap/dist/css/bootstrap.min.css";
import "./bootstrap";
import './fundraiser-hero';
import Alpine from "alpinejs";

window.Alpine = Alpine;
Alpine.start();

// Utility functions to handle notifications in localStorage
function getStoredNotifications() {
    return JSON.parse(localStorage.getItem('notifications') || '[]');
}

function storeNotification(notification) {
    const notifications = getStoredNotifications();

    // Prevent duplicates by message text and URL
    const exists = notifications.some(n => n.message === notification.message && n.url === notification.url);
    if (!exists) {
        notifications.unshift(notification); // Add new notification at the beginning
        localStorage.setItem('notifications', JSON.stringify(notifications));
    }
}

function removeNotification(index) {
    const notifications = getStoredNotifications();
    notifications.splice(index, 1);
    localStorage.setItem('notifications', JSON.stringify(notifications));
    updateNotificationDot();
}

function renderNotifications() {
    const notificationList = document.getElementById('notificationList');
    if (!notificationList) return; // Safety check if element missing

    notificationList.innerHTML = ''; // Clear existing notifications

    const notifications = getStoredNotifications();

    if (notifications.length === 0) {
        const noAlertsItem = document.createElement('li');
        noAlertsItem.id = 'noAlerts';
        noAlertsItem.textContent = 'No new alerts';
        notificationList.appendChild(noAlertsItem);
        return;
    }

    notifications.forEach((notif, idx) => {
        const li = document.createElement('li');
        li.classList.add('border-b', 'pb-2', 'flex', 'justify-between', 'items-center');

        // Create clickable link for notification
        const link = document.createElement('a');
        link.href = notif.url || '#';
        link.textContent = notif.message;
        link.classList.add('text-blue-600', 'hover:underline', 'flex-grow');
        link.onclick = () => {
            // Optional: dismiss notification on click
            removeNotification(idx);
            renderNotifications();
            updateNotificationDot();
        };

        // Dismiss button
        const dismissBtn = document.createElement('button');
        dismissBtn.textContent = 'Dismiss';
        dismissBtn.style.marginLeft = '10px';
        dismissBtn.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
        dismissBtn.onclick = (event) => {
            event.preventDefault();
            removeNotification(idx);
            renderNotifications();
            updateNotificationDot();
        };

        li.appendChild(link);
        li.appendChild(dismissBtn);
        notificationList.appendChild(li);
    });
}

function updateNotificationDot() {
    const notificationDot = document.getElementById('notificationDot');
    if (!notificationDot) return;

    const notifications = getStoredNotifications();
    if (notifications.length > 0) {
        notificationDot.style.display = 'inline-block'; // Show red dot
    } else {
        notificationDot.style.display = 'none'; // Hide red dot
    }
}

document.addEventListener('DOMContentLoaded', () => {
    renderNotifications();
    updateNotificationDot();

    const events = ['CampaignCreated', 'CharityCreated'];

    const handleNotification = (e) => {
        console.log(`${e.constructor.name} event received:`, e);

        // Store message and url from event payload
        storeNotification({ message: e.message, url: e.url, timestamp: Date.now() });
        renderNotifications();
        updateNotificationDot();
    };

    const channel = echo.channel('admin-notifications');

    events.forEach(eventName => {
        channel.listen(eventName, handleNotification);
    });
});

echo.channel('test-channel')
    .listen('TestEvent', (e) => {
        console.log('TestEvent received:', e);
    });
