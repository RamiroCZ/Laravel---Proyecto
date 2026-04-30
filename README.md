# 📌 Asistente Legal - Laravel

Desarrollada en Laravel para la gestión de usuarios, roles, proyectos y categorías.

---

#  Requisitos

- PHP >= 8.2
- Composer
- MySQL o MariaDB

---

#  Instalación

1. Clonar el repositorio:

git clone : https://github.com/RamiroCZ/Laravel---Proyecto.git
cd Laravel---Proyecto 

2. Instalar dependencias:

composer install  

3. Copiar archivo de entorno:

cp .env.example .env  

4. Generar clave de la aplicación:

php artisan key:generate  

---

#  Configuración de Base de Datos

Editar el archivo `.env`:

DB_DATABASE=asistente_legal  
DB_USERNAME=root  
DB_PASSWORD=  

---

#  Migraciones y Seeders

Ejecutar:

php artisan migrate:fresh --seed  

Este comando:

- Crea las tablas
- Inserta datos de prueba
- Genera al menos 50 registros

---

# ▶ Ejecutar Servidor

php artisan serve  

Abrir en navegador:

http://127.0.0.1:8000  

---

#  Endpoints Principales

GET /api/projects  
POST /api/projects  
GET /api/projects/{id}  
PUT /api/projects/{id}  
DELETE /api/projects/{id}  

---

#  Autenticación

Login:

POST /api/login  

Body JSON:

{
  "email": "usuario@example.com",
  "password": "password"
}

Usar token en headers:

Authorization: Bearer TU_TOKEN  

---

#  Roles

- Existe control de roles (Admin, Usuario)
- Solo Admin puede eliminar proyectos

---

#  Ejecutar Tests

php artisan test  

---

#  Estructura

app/  
database/  
routes/api.php  

---

