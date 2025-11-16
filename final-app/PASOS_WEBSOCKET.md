# Pasos para Configurar WebSocket

## ✅ Pasos Completados

1. ✅ Configuración de broadcasting en Laravel
2. ✅ Rutas de canales (`routes/channels.php`)
3. ✅ Eventos con ShouldBroadcast implementados
4. ✅ Laravel Echo configurado en frontend
5. ✅ Componente de notificaciones React
6. ✅ Integración en dashboard
7. ✅ Método para cerrar ofertas con evento

## 🚀 Próximos Pasos a Realizar

### 1. Configurar Variables de Entorno

#### Backend (`.env`):

```bash
# Agregar estas líneas al archivo .env
BROADCAST_DRIVER=pusher
BROADCAST_CONNECTION=pusher

PUSHER_APP_ID=app-id
PUSHER_APP_KEY=app-key
PUSHER_APP_SECRET=app-secret
PUSHER_APP_CLUSTER=mt1
PUSHER_HOST=127.0.0.1
PUSHER_PORT=6001
PUSHER_SCHEME=http
```

#### Frontend (`.env` o `.env.local`):

```bash
# Agregar estas líneas
VITE_PUSHER_APP_KEY=app-key
VITE_PUSHER_APP_CLUSTER=mt1
VITE_PUSHER_HOST=127.0.0.1
VITE_PUSHER_PORT=6001
VITE_PUSHER_SCHEME=http
VITE_PUSHER_ENCRYPTED=false
```

### 2. Instalar y Ejecutar Soketi

```bash
# Instalar Soketi globalmente
npm install -g @soketi/soketi

# Ejecutar Soketi
soketi start
```

Soketi se ejecutará en `http://localhost:6001` por defecto.

### 3. Reconstruir Assets Frontend

```bash
# Reconstruir los assets para incluir las nuevas variables
npm run build

# O si estás en desarrollo
npm run dev
```

### 4. Limpiar Cache de Laravel

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

### 5. Verificar Configuración

```bash
# Verificar rutas de broadcasting
php artisan route:list | grep broadcasting

# Verificar configuración
php artisan config:show broadcasting
```

### 6. Probar Notificaciones

#### Opción 1: Usar el script de prueba

```bash
php artisan tinker
```

Luego ejecuta el contenido de `scripts/test-websocket.php`

#### Opción 2: Probar manualmente

1. Sube un CV como candidato
2. Crea una oferta como reclutador
3. Espera a que se procesen los matchings
4. Verifica las notificaciones en el dashboard

## 📋 Checklist de Verificación

- [ ] Variables de entorno configuradas en `.env`
- [ ] Variables de entorno configuradas para frontend (`.env` o `.env.local`)
- [ ] Soketi instalado y corriendo
- [ ] Assets frontend reconstruidos (`npm run build` o `npm run dev`)
- [ ] Cache de Laravel limpiado
- [ ] Rutas de broadcasting verificadas
- [ ] Usuario autenticado en el dashboard
- [ ] Notificaciones aparecen en la esquina superior derecha

## 🔍 Verificar que Funciona

### En el navegador (Consola del desarrollador):

```javascript
// Verificar que Echo está configurado
console.log(window.Echo);

// Ver canales suscritos
console.log(window.Echo.connector.channels);

// Ver estado de conexión
console.log(window.Echo.connector.pusher.connection.state);
```

Deberías ver:
- `window.Echo` existe y es un objeto Echo
- Los canales suscritos incluyen `private-user.{id}` o `private-empresa.{id}.notificaciones`
- El estado de conexión es `connected`

### Probar Eventos:

```bash
php artisan tinker
```

```php
// Probar CV Procesado
$resume = \App\Models\Resume::first();
event(new \App\Events\CVProcesado($resume, null, 5));

// Probar Matching Alto Score
$matching = \App\Models\Matching::where('final_score', '>=', 0.75)->first();
if ($matching) {
    event(new \App\Events\MatchingAltoScore($matching));
}

// Probar Oferta Cerrada
$jobPosting = \App\Models\JobPosting::where('status', 'publicada')->first();
if ($jobPosting) {
    $jobPosting->update(['status' => 'cerrada', 'is_active' => false]);
    event(new \App\Events\OfertaCerrada($jobPosting));
    $jobPosting->update(['status' => 'publicada', 'is_active' => true]); // Revertir
}
```

## 🐛 Troubleshooting

Si las notificaciones no aparecen:

1. **Verifica que Soketi está corriendo**:
   ```bash
   curl http://localhost:6001
   ```

2. **Verifica la consola del navegador**:
   - Abre DevTools (F12)
   - Busca errores en la pestaña "Console"
   - Busca errores de WebSocket

3. **Verifica que el usuario está autenticado**:
   - El componente `WebSocketNotifications` necesita `auth.user` en las props

4. **Verifica las variables de entorno**:
   ```bash
   # Backend
   php artisan config:show broadcasting
   
   # Frontend (en la consola del navegador)
   console.log(import.meta.env)
   ```

5. **Revisa los logs de Laravel**:
   ```bash
   tail -f storage/logs/laravel.log
   ```

## 📝 Notas

- Las notificaciones solo funcionan para usuarios autenticados
- El componente se carga automáticamente en el dashboard
- Las notificaciones se auto-dismiss después de 5 segundos
- Se pueden cerrar manualmente con el botón X

