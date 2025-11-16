# Configuración de WebSocket - Guía Rápida

## 🚀 Configuración Rápida

### 1. Variables de Entorno Backend (`.env`)

Agrega estas variables a tu archivo `.env`:

```env
# Broadcasting Configuration
BROADCAST_DRIVER=pusher
BROADCAST_CONNECTION=pusher

# Pusher Configuration (para desarrollo local con Soketi)
PUSHER_APP_ID=app-id
PUSHER_APP_KEY=app-key
PUSHER_APP_SECRET=app-secret
PUSHER_APP_CLUSTER=mt1
PUSHER_HOST=127.0.0.1
PUSHER_PORT=6001
PUSHER_SCHEME=http
```

### 2. Variables de Entorno Frontend

Agrega estas variables a tu archivo `.env` (o crea un archivo `.env.local`):

```env
VITE_PUSHER_APP_KEY=app-key
VITE_PUSHER_APP_CLUSTER=mt1
VITE_PUSHER_HOST=127.0.0.1
VITE_PUSHER_PORT=6001
VITE_PUSHER_SCHEME=http
VITE_PUSHER_ENCRYPTED=false
```

**Nota**: Las variables de Vite deben comenzar con `VITE_` para ser accesibles en el frontend.

### 3. Instalar y Ejecutar Soketi (Desarrollo Local)

```bash
# Instalar Soketi globalmente
npm install -g @soketi/soketi

# Ejecutar Soketi
soketi start
```

Soketi se ejecutará en `http://localhost:6001` por defecto.

### 4. Verificar Configuración

Ejecuta estos comandos para verificar que todo esté configurado:

```bash
# Verificar que las rutas de broadcasting estén disponibles
php artisan route:list | grep broadcasting

# Verificar configuración de broadcasting
php artisan config:show broadcasting
```

### 5. Probar Notificaciones

#### Desde Laravel Tinker:

```bash
php artisan tinker
```

```php
// Probar evento CV Procesado
$resume = \App\Models\Resume::first();
event(new \App\Events\CVProcesado($resume, null, 5));

// Probar evento Matching Alto Score
$matching = \App\Models\Matching::first();
if ($matching && $matching->final_score >= 0.75) {
    event(new \App\Events\MatchingAltoScore($matching));
}

// Probar evento Oferta Cerrada
$jobPosting = \App\Models\JobPosting::where('status', 'publicada')->first();
if ($jobPosting) {
    $jobPosting->update(['status' => 'cerrada', 'is_active' => false]);
    event(new \App\Events\OfertaCerrada($jobPosting));
}
```

## 🔧 Configuración para Producción

### Opción 1: Pusher Cloud

1. Crea una cuenta en [pusher.com](https://pusher.com)
2. Crea una nueva aplicación
3. Actualiza tu `.env`:

```env
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=tu-app-id
PUSHER_APP_KEY=tu-app-key
PUSHER_APP_SECRET=tu-app-secret
PUSHER_APP_CLUSTER=mt1
PUSHER_HOST=api-mt1.pusher.com
PUSHER_PORT=443
PUSHER_SCHEME=https
```

Y en el frontend:

```env
VITE_PUSHER_APP_KEY=tu-app-key
VITE_PUSHER_APP_CLUSTER=mt1
VITE_PUSHER_SCHEME=https
VITE_PUSHER_ENCRYPTED=true
```

### Opción 2: Soketi en Servidor

Si prefieres usar Soketi en producción, puedes instalarlo en tu servidor:

```bash
# En tu servidor
npm install -g @soketi/soketi

# Ejecutar como servicio (usando PM2)
pm2 start soketi --name soketi -- start
```

## 🐛 Troubleshooting

### Las notificaciones no aparecen

1. **Verifica que Soketi/Pusher está corriendo**:
   ```bash
   # Para Soketi
   curl http://localhost:6001
   ```

2. **Verifica la consola del navegador**:
   - Abre DevTools (F12)
   - Ve a la pestaña "Console"
   - Busca errores relacionados con WebSocket o Pusher

3. **Verifica que el usuario está autenticado**:
   - Las notificaciones solo funcionan para usuarios autenticados
   - Verifica que `auth.user` existe en el dashboard

4. **Verifica las variables de entorno**:
   ```bash
   # Backend
   php artisan config:show broadcasting
   
   # Frontend (en la consola del navegador)
   console.log(import.meta.env)
   ```

### Error de autorización

1. Verifica que `routes/channels.php` está incluido en `routes/web.php`
2. Verifica que las políticas de autorización son correctas
3. Verifica que el usuario tiene `empresa_id` si es reclutador

### Error de conexión WebSocket

1. Verifica que el puerto 6001 está abierto (Soketi)
2. Verifica que `PUSHER_HOST` y `PUSHER_PORT` son correctos
3. Para HTTPS, asegúrate de usar `wss://` en producción

## 📝 Notas

- Las notificaciones se muestran en la esquina superior derecha
- Se auto-dismiss después de 5 segundos
- Se pueden cerrar manualmente haciendo clic en la X
- Las notificaciones se acumulan verticalmente si hay múltiples
- El componente `WebSocketNotifications` se carga automáticamente en el dashboard

## 🔍 Verificar Suscripciones

Para verificar que los canales están suscritos correctamente, abre la consola del navegador y ejecuta:

```javascript
// Ver canales suscritos
console.log(window.Echo.connector.channels);

// Ver estado de conexión
console.log(window.Echo.connector.pusher.connection.state);
```

