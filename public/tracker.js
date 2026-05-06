/**
 * Task 3: Visit Tracker Script
 * 
 * Logic: Collects device info and sends an asynchronous POST request to the backend analytics endpoint.
 * Include this script on any site you want to track.
 */

(function() {
    // Dynamically get the base URL of where this script is loaded from, so it works perfectly with ngrok
    let baseUrl = 'http://localhost:8001';
    if (document.currentScript && document.currentScript.src) {
        const scriptUrl = new URL(document.currentScript.src);
        baseUrl = scriptUrl.origin;
    }
    const TRACKING_URL = `${baseUrl}/api/track`;

    async function sendTrackingData() {
        let ip = 'Unknown';
        let city = 'Unknown';

        try {
            // Fetch IP and Geo data from a free public API
            const response = await fetch('http://ip-api.com/json/');
            if (response.ok) {
                const data = await response.json();
                ip = data.query;
                city = data.city;
            }
        } catch (error) {
            console.error('Could not fetch IP/City data on client side:', error);
        }

        const payload = {
            ip: ip,
            city: city,
            device: navigator.userAgent,
            url: window.location.href,
            referrer: document.referrer
        };

        fetch(TRACKING_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'ngrok-skip-browser-warning': 'true'
            },
            body: JSON.stringify(payload)
        }).then(response => {
            if (!response.ok) {
                console.error('Tracking failed:', response.statusText);
            }
        }).catch(error => {
            console.error('Tracking error:', error);
        });
    }

    // Send the tracking data once the DOM is ready or immediately if it already is
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', sendTrackingData);
    } else {
        sendTrackingData();
    }
})();
