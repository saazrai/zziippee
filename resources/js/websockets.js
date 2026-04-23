import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

// Configure WebSocket connection based on environment
const isProduction = import.meta.env.PROD;
const wsHost = import.meta.env.VITE_REVERB_HOST || 'localhost';
const wsPortEnv = import.meta.env.VITE_REVERB_PORT;
const wsScheme = import.meta.env.VITE_REVERB_SCHEME;

const hostLower = String(wsHost).toLowerCase();
const isLocalReverbHost =
    hostLower === 'localhost'
    || hostLower === '127.0.0.1'
    || hostLower === '[::1]';

/**
 * Reverb listen port for Echo (must match REVERB_PORT / php artisan reverb:start).
 * Production Vite builds used on localhost must not fall back to 80/443 — Reverb defaults to 8080.
 */
function resolveReverbPort() {
    const raw = wsPortEnv;
    if (raw !== undefined && raw !== null && raw !== '') {
        const n = Number(raw);
        if (!Number.isNaN(n) && n > 0) {
            return n;
        }
    }
    if (!isProduction || isLocalReverbHost) {
        return 8080;
    }
    return wsScheme === 'https' ? 443 : 80;
}

const reverbPort = resolveReverbPort();

/**
 * Local `reverb:start` speaks ws on 8080 by default, even when the app is served over https.
 * Use wss to Reverb on 8080 only when VITE_REVERB_USE_TLS=true (e.g. TLS in front of Reverb).
 */
const forceTLS = isLocalReverbHost && reverbPort === 8080
    ? import.meta.env.VITE_REVERB_USE_TLS === 'true'
    : wsScheme === 'https';

console.log('🔧 WebSocket Config:', {
    host: wsHost,
    port: reverbPort,
    scheme: wsScheme,
    forceTLS,
    isProduction
});

// Try Reverb first, fallback to Pusher if Reverb fails
const useReverb = import.meta.env.VITE_USE_REVERB !== 'false';

if (useReverb) {
    try {
        window.Echo = new Echo({
            broadcaster: 'reverb',
            key: import.meta.env.VITE_REVERB_APP_KEY,
            wsHost,
            wsPort: reverbPort,
            wssPort: reverbPort,
            forceTLS,
            enabledTransports: ['ws', 'wss'],
            disableStats: true,
            cluster: null,
            auth: {
                headers: {
                    'X-CSRF-TOKEN': window.axios.defaults.headers.common['X-CSRF-TOKEN'],
                    'X-Requested-With': 'XMLHttpRequest',
                },
            },
        });
        console.log('🔧 Using Laravel Reverb WebSocket');
    } catch (error) {
        console.warn('⚠️ Reverb failed, falling back to Pusher:', error);
        initializePusher();
    }
} else {
    console.log('🔧 Using Pusher WebSocket (Reverb disabled)');
    initializePusher();
}

function initializePusher() {
    // Fallback to Pusher configuration
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: import.meta.env.VITE_PUSHER_APP_KEY || 'your-pusher-key',
        cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER || 'mt1',
        forceTLS: true,
        auth: {
            headers: {
                'X-CSRF-TOKEN': window.axios.defaults.headers.common['X-CSRF-TOKEN'],
                'X-Requested-With': 'XMLHttpRequest',
            },
        },
    });
}

// Enhanced connection handling
let connectionTimeout;
let retryCount = 0;
const maxRetries = 3;

window.Echo.connector.pusher.connection.bind('error', (error) => {
    console.warn('🚨 WebSocket connection error:', error);
    console.log('💡 Retrying connection...');
    
    // Implement retry logic
    if (retryCount < maxRetries) {
        retryCount++;
        connectionTimeout = setTimeout(() => {
            console.log(`🔄 Retry attempt ${retryCount}/${maxRetries}`);
            window.Echo.connector.pusher.connect();
        }, 2000 * retryCount); // Exponential backoff
    } else {
        console.log('❌ Max retries reached. Admin panel will work without real-time features.');
    }
});

window.Echo.connector.pusher.connection.bind('connected', () => {
    console.log('✅ WebSocket connected successfully');
    retryCount = 0; // Reset retry count on successful connection
    if (connectionTimeout) {
        clearTimeout(connectionTimeout);
        connectionTimeout = null;
    }
});

window.Echo.connector.pusher.connection.bind('disconnected', () => {
    console.log('🔌 WebSocket disconnected');
});

window.Echo.connector.pusher.connection.bind('connecting', () => {
    console.log('🔄 WebSocket connecting...');
});

window.Echo.connector.pusher.connection.bind('unavailable', () => {
    console.warn('⚠️ WebSocket unavailable');
});