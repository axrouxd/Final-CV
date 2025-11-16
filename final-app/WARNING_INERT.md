# Warning del Atributo `inert`

## Problema

Estás viendo este warning en la consola:

```
Received the string `true` for the boolean attribute `inert`. Although this works, it will not work as expected if you pass the string "false". Did you mean inert={true}?
```

## Causa

Este warning es un problema conocido con **React 19** y **Radix UI**. Radix UI internamente está pasando el atributo HTML `inert` como string `"true"` en lugar de un booleano `true`, lo cual React 19 detecta y advierte.

## Impacto

**Este warning NO afecta la funcionalidad de la aplicación.** Es solo una advertencia de React sobre el uso correcto de atributos booleanos.

## Solución Temporal

Este es un problema interno de Radix UI que debe ser solucionado por ellos. Mientras tanto, puedes:

1. **Ignorar el warning** - No afecta la funcionalidad
2. **Suprimir el warning en desarrollo** - Agregar esto a tu `vite.config.ts`:

```typescript
export default defineConfig({
  // ... otras configuraciones
  esbuild: {
    logOverride: { 'this-is-undefined-in-esm': 'silent' }
  }
})
```

## Solución Permanente

Cuando Radix UI actualice sus componentes para ser completamente compatibles con React 19, este warning desaparecerá automáticamente al actualizar las dependencias:

```bash
npm update @radix-ui/react-dialog @radix-ui/react-*
```

## Estado Actual

- **Versión actual de @radix-ui/react-dialog**: 1.1.15
- **Última versión disponible**: 1.1.15
- **Estado**: Esperando actualización de Radix UI

## Referencias

- [React 19 - Boolean Attributes](https://react.dev/blog/2024/04/25/react-19)
- [Radix UI GitHub Issues](https://github.com/radix-ui/primitives/issues)

