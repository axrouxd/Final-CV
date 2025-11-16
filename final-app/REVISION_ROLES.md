# Revisión de Roles y Permisos - Completada

## ✅ Cambios Realizados

### 1. Middleware de Roles
- **Creado**: `app/Http/Middleware/CheckRole.php`
- **Funcionalidad**: Verifica que el usuario tenga uno de los roles permitidos
- **Registrado**: En `bootstrap/app.php` como alias `role`

### 2. Sidebar con Filtrado por Roles
- **Archivo**: `resources/js/components/app-sidebar.tsx`
- **Cambios**:
  - Filtra elementos del menú según el rol del usuario
  - **Ciudadanos**: Dashboard, Currículums, Documentos
  - **Reclutadores**: Dashboard, Ofertas, Currículums, Documentos
  - **Admin/Operador**: Dashboard, Ofertas, Currículums, Documentos

### 3. Dashboard con Contenido por Roles
- **Archivo**: `resources/js/pages/dashboard.tsx`
- **Cambios**:
  - Botón "Crear Oferta" solo visible para reclutadores
  - Botón "Subir CV" solo visible para ciudadanos
  - Botones "Ver Ofertas" solo para reclutadores y admin
  - Accesos rápidos filtrados según rol

### 4. Vistas de Ofertas de Trabajo
- **job-postings/index.tsx**:
  - Botón "Nueva Oferta" solo visible para reclutadores
- **job-postings/show.tsx**:
  - Botón "Ver Candidatos con Matching" solo visible para el dueño de la oferta (reclutador)
  - Verifica `user_id` del job posting

### 5. Vistas de Currículums
- **resumes/index.tsx**:
  - Botón "Subir CV" solo visible para ciudadanos
  - Botón "Subir CV Manualmente" para reclutadores/admin
  - Título dinámico según rol

### 6. Rutas Protegidas
- **routes/web.php**:
  - `resumes/create` → Solo ciudadanos
  - `resumes` POST → Solo ciudadanos
  - `job-postings/create` → Solo reclutadores
  - `job-postings` POST → Solo reclutadores
  - `job-postings/{id}/close` → Solo reclutadores

### 7. Controllers con Verificaciones
- **JobPostingController**: Verifica `isReclutador()` en `store()` y `close()`
- **ResumeController**: Verifica `isCiudadano()` en `store()`
- **CandidatoController**: Verifica `isReclutador()` y propiedad de oferta
- **FeedbackController**: Verifica `isReclutador()` y propiedad de oferta

## 📋 Matriz de Permisos

| Acción | Ciudadano | Reclutador | Admin/Operador |
|--------|-----------|------------|----------------|
| Ver Dashboard | ✅ | ✅ | ✅ |
| Ver Currículums | ✅ (solo propios) | ✅ (todos) | ✅ (todos) |
| Subir CV | ✅ | ❌ | ❌ |
| Ver Ofertas | ❌ | ✅ (solo propias) | ✅ (todas) |
| Crear Oferta | ❌ | ✅ | ❌ |
| Ver Candidatos | ❌ | ✅ (solo propias ofertas) | ✅ (todas) |
| Contactar Candidato | ❌ | ✅ (solo propias ofertas) | ❌ |
| Dar Feedback | ❌ | ✅ (solo propias ofertas) | ❌ |
| Ver Documentos | ✅ | ✅ | ✅ |

## 🔒 Protecciones Implementadas

### Backend (Laravel)
1. ✅ Middleware `role` en rutas críticas
2. ✅ Verificaciones en controllers con `isReclutador()`, `isCiudadano()`, etc.
3. ✅ Verificación de propiedad de recursos (ej: oferta pertenece al usuario)

### Frontend (React)
1. ✅ Sidebar filtra elementos según rol
2. ✅ Botones y acciones ocultos según rol
3. ✅ Contenido condicional en vistas
4. ✅ Verificación de propiedad antes de mostrar acciones

## 🧪 Pruebas Recomendadas

### Como Ciudadano:
- [ ] Ver dashboard con solo opciones de ciudadano
- [ ] Ver sidebar con Dashboard, Currículums, Documentos
- [ ] Poder subir CV
- [ ] NO poder crear ofertas
- [ ] NO poder ver candidatos

### Como Reclutador:
- [ ] Ver dashboard con opciones de reclutador
- [ ] Ver sidebar con Dashboard, Ofertas, Currículums, Documentos
- [ ] Poder crear ofertas
- [ ] Poder ver candidatos de SUS ofertas
- [ ] NO poder ver candidatos de otras ofertas
- [ ] NO poder subir CV como ciudadano

### Como Admin/Operador:
- [ ] Ver dashboard con todas las opciones
- [ ] Ver sidebar completo
- [ ] Ver todas las ofertas
- [ ] Ver todos los CVs
- [ ] NO poder crear ofertas (solo reclutadores)
- [ ] NO poder contactar candidatos (solo reclutadores)

## 🐛 Problemas Corregidos

1. **Sidebar**: Ahora filtra elementos según rol
2. **Dashboard**: Botones visibles según rol
3. **Ofertas**: Botón "Nueva Oferta" solo para reclutadores
4. **Currículums**: Botón "Subir CV" solo para ciudadanos
5. **Show Oferta**: Botón "Ver Candidatos" solo para el dueño
6. **Rutas**: Protegidas con middleware de roles

## 📝 Notas

- Los controllers mantienen verificaciones adicionales como segunda capa de seguridad
- El frontend solo oculta elementos, pero el backend es quien realmente protege
- Se recomienda probar accediendo directamente a URLs para verificar que el backend bloquea correctamente

