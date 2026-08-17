# API RESTful con Autenticación JWT — Biblioteca Comunitaria

API RESTful desarrollada con **Laravel 12** y **tymon/jwt-auth** para digitalizar el control de préstamos de una biblioteca comunitaria, protegiendo las operaciones sobre el catálogo mediante autenticación **JSON Web Token (JWT)**.

## Objetivo del proyecto

Implementar autenticación segura en una API RESTful aplicando:
- Registro e inicio de sesión con contraseñas cifradas (`Hash::make`)
- Generación y validación de tokens JWT
- Middleware de autenticación para proteger endpoints
- Sesiones **stateless** (sin guardar estado de sesión en el servidor)
- Separación entre endpoints públicos y protegidos

## Tecnologías utilizadas

- PHP 8.2+
- Laravel 12
- [tymon/jwt-auth](https://github.com/tymondesigns/jwt-auth)
- MySQL / MariaDB
- Composer

##  Estructura del proyecto

```
biblioteca-jwt-api/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php    # Registro, login, logout, perfil
│   │       └── BookController.php    # CRUD de libros (protegido)
│   └── Models/
│       ├── User.php                   # Implementa JWTSubject
│       └── Book.php
├── database/
│   └── migrations/
│       ├── ..._create_users_table.php
│       └── ..._create_books_table.php
├── routes/
│   └── api.php                        # Rutas públicas y protegidas
├── screenshots/
└── README.md
```

## Instalación y configuración

### Requisitos previos
- PHP 8.2 o superior
- [Composer](https://getcomposer.org/download/)
- MySQL / MariaDB (XAMPP funciona perfecto)

### Pasos

1. **Clonar el repositorio**
   ```bash
   git clone <URL-de-este-repositorio>
   cd biblioteca-jwt-api
   ```

2. **Instalar dependencias**
   ```bash
   composer install
   ```

3. **Configurar el entorno**
   ```bash
   copy .env.example .env
   ```
   *(en Mac/Linux usar `cp .env.example .env`)*

4. **Generar la clave de la aplicación**
   ```bash
   php artisan key:generate
   ```

5. **Crear la base de datos**

   Crea una base de datos vacía llamada `biblioteca_jwt` (por ejemplo desde phpMyAdmin).

6. **Configurar la conexión en `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=biblioteca_jwt
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. **Generar la clave secreta JWT**
   ```bash
   php artisan jwt:secret
   ```
   Esto agrega automáticamente `JWT_SECRET=...` a tu `.env` — es la clave usada para firmar y verificar los tokens.

8. **Ejecutar las migraciones**
   ```bash
   php artisan migrate
   ```

9. **Levantar el servidor de desarrollo**
   ```bash
   php artisan serve
   ```

La API queda disponible en: `http://127.0.0.1:8000/api`

## Documentación de endpoints

### Endpoints públicos

| Método | Ruta | Descripción |
|---|---|---|
| POST | `/api/auth/register` | Registrar nuevo usuario |
| POST | `/api/auth/login` | Iniciar sesión y obtener token JWT |

### Endpoints protegidos (requieren token JWT)

| Método | Ruta | Descripción |
|---|---|---|
| POST | `/api/auth/logout` | Cerrar sesión e invalidar token |
| GET | `/api/auth/me` | Obtener perfil del usuario autenticado |
| GET | `/api/books` | Listar todos los libros |
| GET | `/api/books/{id}` | Obtener un libro específico |
| POST | `/api/books` | Crear un nuevo libro |
| PUT / PATCH | `/api/books/{id}` | Actualizar información de un libro |
| DELETE | `/api/books/{id}` | Eliminar un libro del catálogo |

## Cómo funciona la autenticación

1. El usuario se registra (`/auth/register`) o inicia sesión (`/auth/login`).
2. La API responde con un **token JWT**.
3. Para acceder a cualquier endpoint protegido, el cliente debe enviar ese token en el header:
   ```
   Authorization: Bearer <token>
   ```
4. Si el token falta, es inválido o expiró, la API responde `401 Unauthorized` **antes** de ejecutar cualquier lógica del controlador (el middleware `auth:api` intercepta la petición).

##  Ejemplos de uso

### Registrar un usuario

**Request:**
```
POST /api/auth/register
Content-Type: application/json
```
```json
{
    "name": "Dani Romero",
    "email": "ñaña@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```


### Iniciar sesión

**Request:**
```
POST /api/auth/login
Content-Type: application/json
```
```json
{
    "email": "ñaña@example.com",
    "password": "password123"
}
```

**Respuesta (200 OK):** igual estructura que el registro, con un token nuevo.

### Consumir un endpoint protegido

**Request:**
```
GET /api/books
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
```

**Respuesta sin token válido (401 Unauthorized):**
```json
{
    "message": "Unauthenticated."
}
```

### Crear un libro (protegido)

**Request:**
```
POST /api/books
Authorization: Bearer <token>
Content-Type: application/json
```
```json
{
    "titulo": "Cien años de soledad",
    "autor": "Gabriel García Márquez",
    "isbn": "978-0307474728",
    "cantidad": 3
}
```

**Respuesta (201 Created):**
```json
{
    "message": "Libro creado exitosamente",
    "data": {
        "id": 1,
        "titulo": "Cien años de soledad",
        "autor": "Gabriel García Márquez",
        "isbn": "978-0307474728",
        "cantidad": 3
    }
}
```

## Cómo probar la API en Postman

1. **Registra un usuario** en `POST /auth/register` y copia el `token` de la respuesta.
2. En Postman, ve a la pestaña **Authorization** de cada petición protegida, selecciona tipo **Bearer Token**, y pega el token copiado.
   - Alternativa manual: agrega el header `Authorization` con valor `Bearer <token>`.
3. Prueba `GET /auth/me` para confirmar que el token identifica correctamente al usuario.
4. Prueba los endpoints de `/books` con el token — deberían funcionar.
5. Prueba cualquier endpoint de `/books` **sin** el header Authorization — debería devolver `401`.
6. Prueba `POST /auth/logout` y luego vuelve a intentar un endpoint protegido con el mismo token — debería fallar, confirmando que el token quedó invalidado.

## Capturas de pantalla

Ver carpeta [`/screenshots`](./screenshots) para evidencia de cada endpoint funcionando, incluyendo el rechazo por falta de token.

## 👤 Autor

Proyecto desarrollado como actividad práctica de autenticación JWT y seguridad en APIs con Laravel.
