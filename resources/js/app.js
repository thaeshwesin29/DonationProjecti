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
        notifications.unshift(notification);

        // Limit stored notifications to 100 items
        if (notifications.length > 100) {
            notifications.pop();
        }

        localStorage.setItem('notifications', JSON.stringify(notifications));
    }
}

function removeNotification(index) {
    const notifications = getStoredNotifications();
    notifications.splice(index, 1);
    localStorage.setItem('notifications', JSON.stringify(notifications));
    updateNotificationDot();
}

function isSafeUrl(url) {
    try {
        const parsed = new URL(url, window.location.origin);
        return ['http:', 'https:'].includes(parsed.protocol);
    } catch {
        return false;
    }
}

function isValidNotification(e) {
    return typeof e.message === 'string' && e.message.length <= 200 &&
           typeof e.url === 'string' && e.url.length <= 500;
}

function renderNotifications() {
    const notificationList = document.getElementById('notificationList');
    if (!notificationList) return;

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

        // Create safe, clickable link
        const link = document.createElement('a');
        link.href = isSafeUrl(notif.url) ? notif.url : '#';
        link.textContent = notif.message;
        link.classList.add('text-blue-600', 'hover:underline', 'flex-grow');
        link.onclick = () => {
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
    notificationDot.style.display = notifications.length > 0 ? 'inline-block' : 'none';
}

document.addEventListener('DOMContentLoaded', () => {
    renderNotifications();
    updateNotificationDot();

    const events = ['CampaignCreated', 'CharityCreated'];

    const handleNotification = (e) => {
        if (isValidNotification(e)) {
            storeNotification({
                message: e.message,
                url: e.url,
                timestamp: Date.now()
            });
            renderNotifications();
            updateNotificationDot();
        }

        // Optional: log events only in development
        if (process.env.NODE_ENV !== 'production') {
            console.log(`${e.constructor.name} event received:`, e);
        }
    };

    const channel = echo.channel('admin-notifications');

    events.forEach(eventName => {
        channel.listen(eventName, handleNotification);
    });
});


// echo.channel('test-channel')
//     .listen('TestEvent', (e) => {
//         console.log('TestEvent received:', e);
//     });
