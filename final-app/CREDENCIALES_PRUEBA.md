# Credenciales de Prueba del Sistema

## 📋 Usuarios Creados

### 👤 CIUDADANOS (Candidatos)

Usuarios para probar el flujo de candidatos:

| Email | Contraseña | DNI | Nombre |
|-------|------------|-----|--------|
| `ciudadano1@gmail.com` | `password123` | 12345678 | Juan Pérez García |
| `ciudadano2@gmail.com` | `password123` | 87654321 | María López Rodríguez |
| `ciudadano3@gmail.com` | `password123` | 11223344 | Carlos Mendoza Silva |

**Funcionalidades disponibles:**
- ✅ Ver Dashboard
- ✅ Subir CV
- ✅ Ver sus propios Currículums
- ✅ Ver Documentos
- ❌ NO pueden crear ofertas
- ❌ NO pueden ver ofertas de trabajo
- ❌ NO pueden ver candidatos

### 🏢 RECLUTADORES (Empresas)

Usuarios para probar el flujo de reclutadores:

| Email | Contraseña | Nombre | Empresa | RUC |
|-------|------------|--------|---------|-----|
| `reclutador1@gmail.com` | `password123` | Ana García - TechCorp | TechCorp | 20123456789 |
| `reclutador2@gmail.com` | `password123` | Roberto Martínez - Innovate | Innovate Solutions | 20987654321 |

**Empresa: TechCorp**
- Razón Social: TechCorp Perú S.A.C.
- Sector: TI
- Tamaño: Mediana
- Plan: Premium (50 ofertas disponibles)
- Email corporativo: contacto@techcorp.pe
- Dirección: Av. Javier Prado 1500, San Isidro, Lima

**Empresa: Innovate Solutions**
- Razón Social: Innovate Solutions E.I.R.L.
- Sector: TI
- Tamaño: Pequeña
- Plan: Básico (10 ofertas disponibles)
- Email corporativo: info@innovatesolutions.pe
- Dirección: Calle Las Begonias 400, San Isidro, Lima

**Funcionalidades disponibles:**
- ✅ Ver Dashboard
- ✅ Crear Ofertas de Trabajo
- ✅ Ver sus Ofertas
- ✅ Ver Candidatos con Matching
- ✅ Contactar Candidatos
- ✅ Dar Feedback
- ✅ Ver Currículums (todos)
- ✅ Ver Documentos
- ❌ NO pueden subir CV como ciudadano

### 👨‍💼 ADMIN

Usuario administrador del sistema:

| Email | Contraseña | Nombre | Rol |
|-------|------------|--------|-----|
| `admin@gmail.com` | `admin123` | Administrador del Sistema | Admin |

**Funcionalidades disponibles:**
- ✅ Ver Dashboard
- ✅ Ver todas las Ofertas
- ✅ Ver todos los Currículums
- ✅ Ver Documentos
- ❌ NO puede crear ofertas (solo reclutadores)
- ❌ NO puede contactar candidatos (solo reclutadores)

## 🚀 Cómo Usar

### 1. Ejecutar el Seeder

```bash
php artisan db:seed --class=UsuariosPruebaSeeder
```

### 2. Acceder al Sistema

1. Ve a `http://localhost/login`
2. Ingresa con alguna de las credenciales de arriba
3. Explora las funcionalidades según el rol

### 3. Probar Flujos

#### Como Ciudadano:
1. Login con `ciudadano1@gmail.com` / `password123`
2. Ve al Dashboard
3. Sube un CV desde "Currículums" → "Subir CV"
4. Espera a que se procese (simulado)
5. Verifica que solo veas tus CVs

#### Como Reclutador:
1. Login con `reclutador1@gmail.com` / `password123`
2. Ve al Dashboard
3. Crea una oferta desde "Ofertas de Trabajo" → "Nueva Oferta"
4. Completa el formulario y publica
5. Ve a la oferta y verifica "Ver Candidatos con Matching"
6. Contacta candidatos y da feedback

## 📝 Notas

- Todos los usuarios tienen `email_verified_at` configurado (emails verificados)
- Las contraseñas son simples para facilitar pruebas (`password123`)
- Los usuarios de prueba se crean en una transacción, así que si falla uno, fallan todos
- Para recrear los usuarios, ejecuta el seeder nuevamente (puede dar error de duplicados)

## 🔄 Recrear Usuarios

Si necesitas recrear los usuarios (eliminar y crear de nuevo):

```bash
# Opción 1: Eliminar usuarios específicos
php artisan tinker
```

```php
User::whereIn('email', [
    'ciudadano1@gmail.com',
    'ciudadano2@gmail.com',
    'ciudadano3@gmail.com',
    'reclutador1@gmail.com',
    'reclutador2@gmail.com',
    'admin@gmail.com',
])->delete();
```

Luego ejecuta el seeder nuevamente:

```bash
php artisan db:seed --class=UsuariosPruebaSeeder
```

## ✅ Verificación

Después de ejecutar el seeder, puedes verificar que los usuarios se crearon:

```bash
php artisan tinker
```

```php
// Verificar ciudadanos
User::where('role', 'ciudadano')->get(['name', 'email', 'role']);

// Verificar reclutadores
User::where('role', 'reclutador')->with('empresa')->get(['name', 'email', 'role', 'empresa_id']);

// Verificar admin
User::where('role', 'admin')->get(['name', 'email', 'role']);
```

