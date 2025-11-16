import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Configurar Pusher
declare global {
    interface Window {
        Pusher: typeof Pusher;
        Echo: Echo;
    }
}

// Inicializar Pusher
window.Pusher = Pusher;

// Deshabilitar logs de Pusher para evitar errores en consola cuando no hay servidor disponible
if (typeof Pusher !== 'undefined' && Pusher.logToConsole !== undefined) {
    Pusher.logToConsole = false;
}

// Obtener configuración desde variables de entorno
const pusherKey = import.meta.env.VITE_PUSHER_APP_KEY || '';
const pusherCluster = import.meta.env.VITE_PUSHER_APP_CLUSTER || 'mt1';
const pusherHost = import.meta.env.VITE_PUSHER_HOST || 'localhost';
const pusherPort = import.meta.env.VITE_PUSHER_PORT || '6001';
const pusherScheme = import.meta.env.VITE_PUSHER_SCHEME || 'http';
const pusherEncrypted = import.meta.env.VITE_PUSHER_ENCRYPTED === 'true';
const websocketsEnabled = import.meta.env.VITE_WEBSOCKETS_ENABLED !== 'false'; // Por defecto true

// Verificar si la configuración es válida (no valores genéricos por defecto)
// Si pusherKey es 'app-key' o está vacío, asumimos que no está configurado
const isConfigured = websocketsEnabled &&
                     pusherKey && 
                     pusherKey !== 'app-key' && 
                     pusherKey.trim() !== '' &&
                     pusherHost &&
                     pusherHost !== '';

// Configurar autorización
const authEndpoint = `${window.location.origin}/broadcasting/auth`;

// Crear objeto Echo mock por defecto
const createMockEcho = () => ({
    channel: () => ({ listen: () => {}, unsubscribe: () => {} }),
    private: () => ({ listen: () => {}, unsubscribe: () => {} }),
    leave: () => {},
    disconnect: () => {},
    connector: {
        pusher: {
            connection: {
                state: 'disconnected',
            },
        },
    },
} as any);

// Inicializar Echo solo si hay configuración válida
if (isConfigured) {
    try {
        const echoInstance = new Echo({
            broadcaster: 'pusher',
            key: pusherKey,
            cluster: pusherCluster,
            wsHost: pusherHost,
            wsPort: pusherPort,
            wssPort: pusherPort,
            forceTLS: pusherEncrypted,
            encrypted: pusherEncrypted,
            disableStats: true,
            enabledTransports: ['ws', 'wss'],
            authEndpoint: authEndpoint,
            auth: {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                },
            },
            // Deshabilitar logs automáticos de Pusher para evitar errores en consola
            logToConsole: false,
        });

        // Manejar errores de conexión silenciosamente
        const pusher = echoInstance.connector.pusher;
        
        // Suprimir errores de conexión WebSocket cuando el servidor no está disponible
        pusher.connection.bind('error', (err: any) => {
            // Silenciar errores comunes de conexión WebSocket
            // Estos ocurren cuando no hay servidor disponible (Soketi/Pusher no está corriendo)
            const errorCode = err?.error?.data?.code;
            const errorType = err?.type;
            
            // Códigos de error comunes:
            // 1006: Conexión cerrada anormalmente (servidor no disponible)
            // WebSocketError: Error genérico de WebSocket
            if (errorCode === 1006 || errorType === 'WebSocketError' || errorCode === 'ECONNREFUSED') {
                // Error silenciado - servidor WebSocket no disponible
                // Esto es esperado si no estás usando WebSockets o el servidor no está corriendo
                return;
            }
            
            // Para otros errores, permitir que se muestren en consola
            if (import.meta.env.DEV) {
                console.warn('Error de conexión Pusher:', err);
            }
        });

        pusher.connection.bind('disconnected', () => {
            // Conexión desconectada - esto es normal si el servidor no está disponible
            // No mostrar mensaje en consola para evitar ruido
        });

        pusher.connection.bind('state_change', (states: any) => {
            // Opcional: solo mostrar cambios de estado en desarrollo si es necesario
            if (import.meta.env.DEV && states.current === 'connected') {
                console.info('WebSocket conectado exitosamente');
            }
        });

        window.Echo = echoInstance;
    } catch (error) {
        // Si hay error al inicializar, usar mock
        window.Echo = createMockEcho();
        if (import.meta.env.DEV) {
            console.warn('Laravel Echo no pudo inicializarse. WebSockets deshabilitados.');
        }
    }
} else {
    // Si no hay configuración válida, crear un objeto Echo mock
    window.Echo = createMockEcho();
    if (import.meta.env.DEV) {
        console.info('Laravel Echo no está configurado. WebSockets deshabilitados. Para habilitarlos, configura VITE_PUSHER_APP_KEY en tu archivo .env');
    }
}

export default window.Echo;

