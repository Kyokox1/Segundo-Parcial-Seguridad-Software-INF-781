# Parte F — Caché de permisos en spatie/laravel-permission

## ¿Por qué se cachean los permisos?

spatie/laravel-permission cachea todos los roles y permisos en memoria (usando
el cache driver configurado en Laravel) para evitar consultas repetidas a la base
de datos en cada request. Sin caché, cada verificación de `hasPermissionTo()` o
`hasRole()` ejecutaría al menos un SELECT, lo que degrada el rendimiento en
aplicaciones con muchas rutas protegidas.

## Problema de seguridad/consistencia si se olvida limpiar la caché

Si en producción se revoca un permiso o se elimina un rol de un usuario y **no**
se llama a `app()[PermissionRegistrar::class]->forgetCachedPermissions()`,
la caché seguirá sirviendo los permisos **anteriores** durante el TTL configurado.
Esto significa que un usuario al que se le quitó acceso **seguirá pudiendo operar**
hasta que la caché expire — una brecha de seguridad directa. El fix es siempre
llamar `forgetCachedPermissions()` tras cualquier cambio de permisos en producción.
