import echo from './echo';
import "bootstrap/dist/css/bootstrap.min.css";
import "./bootstrap";
import './fundraiser-hero';
import Alpine from "alpinejs";

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    echo.channel('admin-notifications')
        .listen('CampaignCreated', (e) => {
            console.log('CampaignCreated event received:', e);

            const notificationList = document.getElementById('notificationList');
            const noAlertsItem = document.getElementById('noAlerts');

            if (noAlertsItem) {
                noAlertsItem.remove();
            }

            const li = document.createElement('li');
            li.classList.add('border-b', 'pb-2');
            li.textContent = e.message;

            notificationList.prepend(li);
        });
});


echo.channel('test-channel')
    .listen('TestEvent', (e) => {
        console.log('TestEvent received:', e);
    });
