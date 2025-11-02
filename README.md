# 📝 Task Manager App — Angular 20 + Laravel API

Una aplicación web para gestionar tareas personales, desarrollada con Angular 20 y TailwindCSS en el frontend, y Laravel como backend API. Incluye autenticación, formularios reactivos, control de estado, y estilos dinámicos según el progreso de cada tarea.

---

## 🚀 Características

- ✅ Registro e inicio de sesión con token JWT
- 📋 Crear, editar y eliminar tareas
- 🎨 Estilos dinámicos según estado:
  - `por_iniciar`: fondo blanco
  - `en_progreso`: fondo amarillo
  - `completada`: fondo gris
- 🔐 Protección de rutas con `AuthGuard`
- ⚡️ Formularios reactivos con validaciones
- 🧠 Control de flujo con `@if`, `@for` (Angular 17+)
- 🎯 API RESTful con Laravel

---

## 🛠️ Tecnologías

| Frontend        | Backend       |
|----------------|---------------|
| Angular 20      | Laravel 10+   |
| TailwindCSS     | Sanctum / Passport (JWT) |
| RxJS            | MySQL / SQLite |
| Angular Router  | Eloquent ORM  |

---

## Instalación

### 1. Clonar el repositorio

bash
git clone https://github.com/tu-usuario/task-manager-angular.git
cd task-manager-angular


3. Configurar entorno
Crea un archivo .env si usas variables de entorno para la URL de la API:

env Laravel
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestionTareas
DB_USERNAME=
DB_PASSWORD=

Angular
crear /pages/scripts/environments.ts
export const environment = {
    production: false,
    apiUrl: 'http://localhost:8000/api'
};

4. Ejecutar en desarrollo
bash
npm run start


Autenticación
El token se guarda en localStorage y se envía automáticamente en cada petición mediante un interceptor.

Si el token expira o es inválido, el usuario es redirigido a /login.



🧪 Validaciones del formulario
title: requerido, mínimo 3 caracteres

description: requerido, máximo 255 caracteres

status: selección entre por_iniciar, en_progreso, completada

Los errores se muestran dinámicamente con @if y se estilizan en rojo.

🐞 Errores comunes
Si las tareas no se cargan tras guardar o editar, asegúrate de que loadTasks() se ejecuta correctamente y que el token está presente.

Si usas @for y @if, verifica que el compilador moderno esté habilitado en tsconfig.json.

📌 Créditos
Desarrollado por Veronica

📄 Licencia
MIT