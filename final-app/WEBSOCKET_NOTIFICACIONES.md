# Notificaciones en Tiempo Real (WebSocket)

## Descripción

Sistema de notificaciones en tiempo real implementado con Laravel Echo y Pusher/Soketi para notificar a usuarios sobre eventos importantes del sistema.

## Configuración

### Backend (Laravel)

1. **Variables de entorno** (`.env`):
```env
BROADCAST_DRIVER=pusher
# O para desarrollo local con Soketi:
# BROADCAST_DRIVER=pusher

PUSHER_APP_ID=your-app-id
PUSHER_APP_KEY=your-app-key
PUSHER_APP_SECRET=your-app-secret
PUSHER_APP_CLUSTER=mt1
# O para Soketi local:
PUSHER_HOST=localhost
PUSHER_PORT=6001
PUSHER_SCHEME=http
```

2. **Rutas de Broadcasting** (`routes/channels.php`):
- `private-user.{id}` → Canal privado para candidatos
- `private-empresa.{id}.notificaciones` → Canal privado para reclutadores
- `channel-ofertas` → Canal público para ofertas

3. **Eventos con Broadcast**:
- `CVProcesado` → `cv.processed` en canal `user.{id}`
- `MatchingAltoScore` → `nuevo.match` en canal `empresa.{id}.notificaciones`
- `CandidatoContactado` → `candidato.contactado` en canal `user.{id}`
- `OfertaCerrada` → `oferta.cerrada` en canal `ofertas`

### Frontend (React)

1. **Dependencias instaladas**:
```bash
npm install laravel-echo pusher-js
```

2. **Configuración de Echo** (`resources/js/lib/echo.ts`):
- Configuración automática desde variables de entorno
- Autorización en `/broadcasting/auth`

3. **Componente de Notificaciones** (`resources/js/components/websocket-notifications.tsx`):
- Se suscribe automáticamente a los canales según el rol del usuario
- Muestra notificaciones tipo Toast en la esquina superior derecha
- Auto-dismiss después de 5 segundos

## Uso

### Integración en Dashboard

El componente `WebSocketNotifications` se integra automáticamente en el dashboard:

```tsx
<WebSocketNotifications 
    userId={auth?.user?.id}
    empresaId={auth?.user?.empresa_id}
    userRole={auth?.user?.role}
/>
```

### Eventos Emitidos

#### 1. `cv.processed`
- **Canal**: `private-user.{id}`
- **Cuándo**: Cuando un CV es procesado exitosamente
- **Datos**: `{ resume_id, status, match_count, message }`

#### 2. `nuevo.match`
- **Canal**: `private-empresa.{id}.notificaciones`
- **Cuándo**: Cuando hay un nuevo matching con score alto (>= 75%)
- **Datos**: `{ matching_id, candidate_name, job_title, score, skills_preview }`

#### 3. `candidato.contactado`
- **Canal**: `private-user.{id}`
- **Cuándo**: Cuando una empresa contacta a un candidato
- **Datos**: `{ matching_id, job_title, empresa, mensaje }`

#### 4. `oferta.cerrada`
- **Canal**: `channel-ofertas` (público)
- **Cuándo**: Cuando una oferta de trabajo se cierra
- **Datos**: `{ job_posting_id, title, message }`

## Desarrollo Local con Soketi

Para desarrollo local, puedes usar Soketi:

```bash
# Instalar Soketi
npm install -g @soketi/soketi

# Ejecutar Soketi
soketi start
```

Configuración en `.env`:
```env
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=app-id
PUSHER_APP_KEY=app-key
PUSHER_APP_SECRET=app-secret
PUSHER_HOST=127.0.0.1
PUSHER_PORT=6001
PUSHER_SCHEME=http
```

## Producción con Pusher

Para producción, usa Pusher Cloud:

1. Crea una cuenta en [pusher.com](https://pusher.com)
2. Crea una nueva app
3. Configura las variables de entorno con tus credenciales
4. Asegúrate de que `PUSHER_SCHEME=https` en producción

## Verificación

### Verificar que Echo está configurado:

```javascript
// En la consola del navegador
console.log(window.Echo);
```

### Verificar suscripciones:

```javascript
// Ver canales suscritos
console.log(window.Echo.connector.channels);
```

### Probar eventos:

```bash
# En Laravel Tinker
php artisan tinker

# Disparar evento de prueba
event(new \App\Events\CVProcesado($resume));
```

## Troubleshooting

### Las notificaciones no aparecen

1. Verifica que `BROADCAST_DRIVER=pusher` en `.env`
2. Verifica que las variables de Pusher están configuradas
3. Verifica que el servidor de broadcasting está corriendo (Soketi o Pusher)
4. Revisa la consola del navegador para errores
5. Verifica que el usuario está autenticado

### Error de autorización

1. Verifica que `routes/channels.php` está incluido en `routes/web.php`
2. Verifica que las políticas de autorización en `channels.php` son correctas
3. Verifica que el usuario tiene el `empresa_id` si es reclutador

### Error de conexión WebSocket

1. Verifica que el puerto 6001 está abierto (Soketi)
2. Verifica que `PUSHER_HOST` y `PUSHER_PORT` son correctos
3. Para HTTPS, asegúrate de usar `wss://` en producción

## Notas

- Las notificaciones se muestran en la esquina superior derecha
- Se auto-dismiss después de 5 segundos
- Se pueden cerrar manualmente haciendo clic en la X
- Las notificaciones se acumulan verticalmente si hay múltiples

