# Configuración del Sistema - Pasos Finales

## ✅ Pasos Completados

### 1. Migraciones
Las migraciones están listas pero necesitan ejecutarse. Para verificar y ejecutar:

```bash
cd final-app
php artisan migrate:status
php artisan migrate
```

Si las migraciones muestran "Pending", ejecuta:
```bash
php artisan migrate --force
```

### 2. Eventos y Listeners ✅
- **Evento**: `UsuarioRegistrado` - Ya descubierto automáticamente
- **Listener**: `RegistrarActividadLog` - Registrado en `AppServiceProvider`
- Verificado con: `php artisan event:list`

### 3. Configuración de Queue

**Estado actual**: Queue connection configurado como `database` (por defecto)

**Para usar Redis** (recomendado para producción):
1. Editar `.env`:
```env
QUEUE_CONNECTION=redis
```

2. Asegurarse de que Redis esté instalado y corriendo localmente

**Para usar Database** (ya configurado):
```env
QUEUE_CONNECTION=database
```

**Iniciar Queue Worker**:
```bash
cd final-app

# Opción 1: En terminal separada
php artisan queue:work

# Opción 2: En segundo plano (Windows PowerShell)
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd '$PWD'; php artisan queue:work"

# Opción 3: Supervisord (producción)
# Configurar supervisor para mantener el worker corriendo
```

### 4. Configuración de Mail

**Estado actual**: Mail configurado como `log` (por defecto - guarda emails en logs)

**Para producción con Mailgun**:
1. Editar `.env`:
```env
MAIL_MAILER=mailgun
MAIL_FROM_ADDRESS=noreply@tudominio.com
MAIL_FROM_NAME="${APP_NAME}"

MAILGUN_DOMAIN=tu-dominio.mailgun.org
MAILGUN_SECRET=tu-api-key
MAILGUN_ENDPOINT=api.mailgun.net
```

**Para SendGrid**:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=tu-sendgrid-api-key
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@tudominio.com
```

**Para desarrollo (SMTP local)**:
```env
MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
```

### 5. Verificar Configuración

**Verificar eventos**:
```bash
cd final-app
php artisan event:list
```

**Verificar queues**:
```bash
php artisan queue:work --once
```

**Verificar mail**:
```bash
php artisan tinker
# Luego ejecutar:
Mail::raw('Test email', function($msg) { $msg->to('test@example.com')->subject('Test'); });
```

**Verificar tablas**:
```bash
php artisan tinker
# Luego ejecutar:
Schema::hasTable('ciudadanos')
Schema::hasColumn('users', 'role')
Schema::hasColumn('users', 'failed_login_attempts')
```

## 📋 Checklist de Configuración

- [ ] Migraciones ejecutadas
- [ ] Tabla `ciudadanos` creada
- [ ] Columnas `role`, `failed_login_attempts`, `locked_until` en `users`
- [ ] Queue worker configurado y corriendo
- [ ] Mail configurado (Mailgun/SendGrid para producción)
- [ ] Eventos y listeners funcionando
- [ ] Probar registro de usuario
- [ ] Probar login con DNI y Email
- [ ] Verificar bloqueo de cuenta por intentos fallidos
- [ ] Verificar redirección por roles

## 🚀 Comandos Útiles

**Ver logs de aplicación**:
```bash
cd final-app
Get-Content storage\logs\laravel.log -Tail 50 -Wait
```

**Ver logs de queue**:
```bash
Get-Content storage\logs\laravel.log -Tail 50 -Wait
```

**Limpiar cache**:
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

**Recompilar assets**:
```bash
cd final-app && npm run build
```

## ⚠️ Notas Importantes

1. **Queue Worker**: Debe estar corriendo constantemente para procesar jobs (envío de emails, etc.)
2. **Mail**: En desarrollo, usar `log` o Mailhog. En producción, configurar Mailgun/SendGrid
3. **Redis**: Para producción, considera usar Redis como queue driver para mejor rendimiento
4. **Supervisor**: Para producción, usar Supervisor para mantener el queue worker corriendo

