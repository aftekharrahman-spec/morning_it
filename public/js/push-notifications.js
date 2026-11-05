window.pushNotificationControl = function () {
    return {
        supported: 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window,
        available: false,
        subscribed: false,
        busy: false,
        message: '',
        registration: null,
        publicKey: null,

        async initialize() {
            if (!this.supported) {
                this.message = 'This browser does not support web push.';
                return;
            }

            try {
                const configResponse = await fetch('/student/push-subscriptions/public-key', {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });
                if (!configResponse.ok) {
                    throw new Error('Could not load push settings.');
                }

                const config = await configResponse.json();
                this.available = Boolean(config.enabled && config.public_key);
                this.publicKey = config.public_key;
                if (!this.available) {
                    this.message = 'Notifications are not configured by the site yet.';
                    return;
                }

                this.registration = await navigator.serviceWorker.register('/service-worker.js');
                const subscription = await this.registration.pushManager.getSubscription();
                this.subscribed = Boolean(subscription);
                this.message = this.subscribed ? 'This browser is subscribed.' : '';
            } catch (error) {
                this.message = error.message || 'Push notification setup failed.';
            }
        },

        async toggle() {
            if (!this.available || this.busy) return;
            this.busy = true;
            this.message = '';

            try {
                const subscription = await this.registration.pushManager.getSubscription();
                if (subscription) {
                    const endpoint = subscription.endpoint;
                    if (!(await subscription.unsubscribe())) {
                        throw new Error('The browser could not remove this subscription.');
                    }

                    const response = await this.request('/student/push-subscriptions', 'DELETE', { endpoint });
                    if (!response.ok) {
                        throw new Error('The site could not remove this browser subscription.');
                    }
                    this.subscribed = false;
                    this.message = 'Notifications disabled on this browser.';
                    return;
                }

                const permission = await Notification.requestPermission();
                if (permission !== 'granted') {
                    throw new Error('Allow notifications in your browser to continue.');
                }

                const newSubscription = await this.registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: this.decodeKey(this.publicKey),
                });
                const response = await this.request('/student/push-subscriptions', 'POST', {
                    ...newSubscription.toJSON(),
                    device_label: `${navigator.platform || 'Browser'} · ${navigator.userAgent}`.slice(0, 100),
                });
                if (!response.ok) {
                    await newSubscription.unsubscribe();
                    const result = await response.json().catch(() => ({}));
                    throw new Error(result.message || 'The site could not save this browser subscription.');
                }

                this.subscribed = true;
                this.message = 'This browser is now subscribed.';
            } catch (error) {
                this.message = error.message || 'Could not update notification settings.';
            } finally {
                this.busy = false;
            }
        },

        request(url, method, data) {
            return fetch(url, {
                method,
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                body: JSON.stringify(data),
            });
        },

        decodeKey(key) {
            const padding = '='.repeat((4 - key.length % 4) % 4);
            const base64 = (key + padding).replace(/-/g, '+').replace(/_/g, '/');
            const raw = window.atob(base64);
            return Uint8Array.from(raw, (character) => character.charCodeAt(0));
        },
    };
};
