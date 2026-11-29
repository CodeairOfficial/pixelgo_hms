/*
Give the service worker access to Firebase Messaging.
Note that you can only use Firebase Messaging here, other Firebase libraries are not available in the service worker.
*/
importScripts('firebase-app.js');
importScripts('firebase-messaging.js');

importScripts('configs.js');

/*
Initialize the Firebase app in the service worker from the app's own
secure-config endpoint (auth + referer gated), NOT from configs.js:
configs.js intentionally ships firebaseConfig = null, and calling
firebase.messaging() with a null config throws
messaging/missing-app-config-values, which fails SW script evaluation and
breaks registration entirely (no web push token can ever be issued).

Init is async on purpose: a missing/unreachable config can NEVER break SW
evaluation again. The background handler is registered once the config
arrives; if the fetch fails the worker still registers and the failure is
logged instead of killing the worker.
*/
fetch('/secure-config/firebase', { credentials: 'same-origin' })
  .then(function (r) { if (!r.ok) throw new Error('secure-config HTTP ' + r.status); return r.json(); })
  .then(function (j) {
    if (!j || !j.c || !j.c.projectId) throw new Error('secure-config: no firebase config');
    firebase.initializeApp(j.c);
    self.__fcmSwReady = true;

    /*
    Retrieve an instance of Firebase Messaging so that it can handle background messages.
    */
    var messaging = firebase.messaging();

    messaging.setBackgroundMessageHandler(function(payload) {
        /* Customize notification here */
        var notificationTitle = (payload.notification && payload.notification.title) || 'PixelGo';
        var notificationOptions = {
            body: (payload.notification && payload.notification.body) || '',
            icon: '/firebase-logo.png',
            data: payload.data || {}
        };

        return self.registration.showNotification(
            notificationTitle,
            notificationOptions
        );
    });
  })
  .catch(function (e) { self.__fcmSwError = e && e.message; console.error('[firebase-messaging-sw] init skipped:', e && e.message); });
