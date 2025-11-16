# 🚀 Instrucciones Rápidas para Ejecutar los Servidores

## ✅ Estado Actual

- ✅ PHP 8.2.12 instalado
- ✅ Composer instalado
- ✅ Node.js v24.11.0 instalado
- ✅ Python 3.11.9 instalado
- ✅ Dependencias de Laravel instaladas
- ✅ Dependencias de Node.js instaladas
- ✅ Dependencias de Python instaladas
- ✅ Base de datos configurada (SQLite)
- ✅ Migraciones ejecutadas
- ✅ Usuarios de prueba creados

## 🚀 Opción 1: Ejecutar Todo Automáticamente (Recomendado)

Ejecuta este comando en PowerShell desde la raíz del proyecto:

```powershell
.\iniciar-todo.ps1
```

Esto abrirá 2 ventanas:
- **Ventana 1**: Servicio ML (puerto 5000)
- **Ventana 2**: Laravel (puerto 8000)

## 🚀 Opción 2: Ejecutar Manualmente en Terminales Separadas

### Terminal 1 - Servicio ML:

```powershell
cd "C:\Users\vilel\Senati 5 Semestre\Final\ml-services"
python app.py
```

### Terminal 2 - Laravel:

```powershell
cd "C:\Users\vilel\Senati 5 Semestre\Final\final-app"
composer run dev
```

## 🌐 URLs de Acceso

Una vez que ambos servidores estén corriendo:

- **Aplicación Web**: http://localhost:8000
- **Login**: http://localhost:8000/login
- **ML API Health**: http://localhost:5000/health

## 🔑 Credenciales de Prueba

### 👤 Ciudadano:
- Email: `ciudadano1@gmail.com`
- Contraseña: `password123`

### 🏢 Reclutador:
- Email: `reclutador1@gmail.com`
- Contraseña: `password123`

### 👨‍💼 Admin:
- Email: `admin@gmail.com`
- Contraseña: `admin123`

## ⚠️ Notas Importantes

1. **Ambos servidores deben estar corriendo** para que el sistema funcione completamente
2. **El servicio ML** debe estar en el puerto 5000
3. **Laravel** debe estar en el puerto 8000
4. Si algún puerto está ocupado, verás un error al iniciar

## 🔧 Solución de Problemas

### Error: "Puerto 8000 ya está en uso"
```powershell
# Cambiar puerto de Laravel
php artisan serve --port=8080
```

### Error: "Puerto 5000 ya está en uso"
Edita `ml-services/app.py` y cambia el puerto:
```python
port = int(os.environ.get('PORT', 5001))
```

### Error: "No se puede conectar a ML API"
- Verifica que el servicio ML esté corriendo
- Verifica que esté en el puerto correcto
- Revisa el archivo `.env` de Laravel: `ML_API_URL=http://localhost:5000`

## 📝 Comandos Útiles

### Ver logs de Laravel:
```powershell
Get-Content storage\logs\laravel.log -Tail 50 -Wait
```

### Verificar que ML API está corriendo:
```powershell
Invoke-WebRequest -Uri http://localhost:5000/health
```

### Detener servidores:
- Presiona `Ctrl+C` en cada terminal

