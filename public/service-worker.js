self.addEventListener('push', (event) => {
    let payload = {};

    try {
        payload = event.data ? event.data.json() : {};
    } catch (error) {
        payload = { body: event.data ? event.data.text() : '' };
    }

    const title = String(payload.title || 'Morning-IT');
    const body = String(payload.body || '');
    const destination = new URL(payload.url || '/', self.location.origin);
    if (destination.origin !== self.location.origin) {
        destination.href = self.location.origin + '/';
    }

    event.waitUntil(self.registration.showNotification(title, {
        body,
        icon: '/images/logo.png',
        badge: '/favicon-32x32.png',
        tag: payload.campaign_id ? `morning-it-push-${payload.campaign_id}` : undefined,
        data: { url: destination.href },
    }));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const destination = new URL(event.notification.data?.url || '/', self.location.origin);
    if (destination.origin !== self.location.origin) {
        destination.href = self.location.origin + '/';
    }

    event.waitUntil((async () => {
        const windows = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
        for (const client of windows) {
            if (new URL(client.url).origin === self.location.origin) {
                await client.navigate(destination.href);
                return client.focus();
            }
        }

        return self.clients.openWindow(destination.href);
    })());
});
