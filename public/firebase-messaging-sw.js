// firebase-messaging-sw.js
importScripts('https://www.gstatic.com/firebasejs/10.0.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.0.0/firebase-messaging-compat.js');

firebase.initializeApp({
    apiKey: "AIzaSyD6fOE6-5-UG-2nFD7FHgt-IZ86DiXs3cI",
    authDomain: "kandura-7f9e9.firebaseapp.com",
    projectId: "kandura-7f9e9",
    storageBucket: "kandura-7f9e9.firebasestorage.app",
    messagingSenderId: "837605955421",
    appId: "1:837605955421:web:e43991f3339a8a3358fab4",
    measurementId: "G-LLTPJVM8G0"
});

const messaging = firebase.messaging();

messaging.onBackgroundMessage(function(payload) {
    console.log('[firebase-messaging-sw.js] Received background message', payload);

    const notificationTitle = payload.data?.title || payload.notification?.title;
    const notificationOptions = {
        body: payload.data?.body || payload.notification?.body,
        icon: '/firebase-logo.png',
        data: payload.data
    };

    self.registration.showNotification(notificationTitle, notificationOptions);
});


