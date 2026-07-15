# Recuperación de la base de datos demostrativa

## Objetivo

Restaurar ZonaClic al estado base del portafolio cuando un visitante modifique o elimine datos durante una demostración.

## Comando único

Desde `/home/iot/shop/shop-modern`:

```bash
./scripts/rebuild-demo-database.sh --force
```

## Qué realiza

1. Comprueba que el proyecto contiene el marcador `.demo-environment`.
2. Verifica la integridad SHA-256 del snapshot.
3. Inicia PostgreSQL, Redis, PHP-FPM y Nginx.
4. Crea un respaldo previo en `database/backups/`, separado de los volúmenes y permisos internos de Laravel.
5. Activa el modo mantenimiento.
6. Restaura el snapshot completo de PostgreSQL.
7. Ejecuta migraciones posteriores, limpia cachés y verifica tablas.
8. Reactiva la aplicación incluso si se produce un error intermedio.
9. Elimina respaldos automáticos con más de 14 días para evitar crecimiento ilimitado del disco.

El acceso a Docker se detecta automáticamente: utiliza el socket directamente cuando el usuario pertenece al grupo `docker`, o `sudo -n docker` cuando el servidor aplica privilegios administrativos no interactivos.

## Integración futura con Ansible

El script no contiene IP, dominio, contraseña ni ruta externa. Un rol de Ansible podrá ejecutarlo mediante `ansible.builtin.command`, usando `chdir` en el directorio de la aplicación.

Ejemplo futuro:

```yaml
- name: Restaurar línea base de la demo
  ansible.builtin.command: ./scripts/rebuild-demo-database.sh --force
  args:
    chdir: /home/iot/shop/shop-modern
  changed_when: true
```

No se incluye todavía esta tarea en ninguna orquestación ni se configura el dominio GrowerLabs.
