# 🔧 Solución: Política de Ejecución de PowerShell

## Problema

PowerShell está bloqueando la ejecución de scripts `.ps1` por la política de seguridad.

## ✅ Solución Rápida: Usar Scripts .bat (Más Fácil)

He creado versiones `.bat` que funcionan sin problemas:

### Opción 1: Ejecutar Todo Automáticamente

**Doble clic en:** `iniciar-todo.bat`

O desde la terminal:
```cmd
iniciar-todo.bat
```

Esto abrirá 2 ventanas:
- **Ventana 1**: Servicio ML (puerto 5000)
- **Ventana 2**: Laravel (puerto 8000)

### Opción 2: Ejecutar Manualmente

**Terminal 1 - Servicio ML:**
```cmd
iniciar-servidor-ml.bat
```

**Terminal 2 - Laravel:**
```cmd
iniciar-laravel.bat
```

## 🔓 Solución Alternativa: Habilitar Scripts PowerShell

Si prefieres usar los scripts `.ps1`, necesitas cambiar la política de ejecución:

### Paso 1: Abrir PowerShell como Administrador

1. Presiona `Win + X`
2. Selecciona "Windows PowerShell (Administrador)" o "Terminal (Administrador)"

### Paso 2: Cambiar la Política de Ejecución

Ejecuta este comando:

```powershell
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
```

Cuando te pregunte, presiona `S` (Sí) o `Y` (Yes).

### Paso 3: Verificar

```powershell
Get-ExecutionPolicy
```

Debería mostrar: `RemoteSigned`

### Paso 4: Ahora Puedes Usar los Scripts .ps1

```powershell
.\iniciar-todo.ps1
```

## 📝 Comandos Directos (Sin Scripts)

Si prefieres ejecutar directamente sin scripts:

### Terminal 1 - Servicio ML:

```cmd
cd "C:\Users\vilel\Senati 5 Semestre\Final\ml-services"
python app.py
```

### Terminal 2 - Laravel:

```cmd
cd "C:\Users\vilel\Senati 5 Semestre\Final\final-app"
composer run dev
```

## ⚠️ Notas

- Los scripts `.bat` funcionan sin necesidad de cambiar políticas
- Los scripts `.ps1` requieren cambiar la política de ejecución
- Puedes usar cualquiera de las dos opciones

## 🎯 Recomendación

**Usa los scripts `.bat`** - Son más simples y no requieren configuración adicional.

