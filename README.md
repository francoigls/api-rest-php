# 🛒 API REST - Sistema de Ventas en Cuotas

## 📌 Descripción
API REST desarrollada para la gestión de un sistema de ventas en cuotas.

Permite administrar clientes, productos, usuarios y movimientos asociados a ventas, incluyendo la configuración de pagos en cuotas (diarias, semanales o mensuales).

## 🛠️ Tecnologías
- PHP
- MySQL
- JSON
- JWT (JSON Web Token)
- Arquitectura MVC

## 🚀 Funcionalidades principales
- Gestión de clientes (alta, baja, modificación y consulta)
- Gestión de productos
- Gestión de usuarios
- Sistema de autenticación con JWT
- Manejo de ventas en cuotas
- Configuración de frecuencia de pago (diaria, semanal, mensual)
- Registro de movimientos y cuentas

## 🔗 Endpoints principales

### 👤 Clientes
- POST /clientes → registrar cliente
- GET /clientes → listar clientes
- GET /clientes/{id} → obtener cliente
- PUT /clientes/{id} → actualizar cliente
- DELETE /clientes/{id} → eliminar cliente

### 📦 Productos
- POST /productos → crear producto
- GET /productos → listar productos
- PUT /productos/{id} → actualizar producto
- DELETE /productos/{id} → eliminar producto

### 👥 Usuarios
- POST /usuarios → registrar usuario
- POST /login → autenticación
- GET /usuarios → listar usuarios
- GET /usuarios/{id} → obtener usuario
- PUT /usuarios/{id} → actualizar usuario
- DELETE /usuarios/{id} → eliminar usuario

### 🔐 Autenticación
- POST /auth/token → generar token
- GET /auth/validate → validar token

## 🔒 Seguridad
Se implementó autenticación mediante JWT para proteger los endpoints y gestionar sesiones de usuario.

## 🧠 Arquitectura
El proyecto está desarrollado bajo el patrón MVC (Modelo - Vista - Controlador), separando la lógica de negocio, acceso a datos y controladores.

Inicialmente se planteó una arquitectura desacoplada para la autenticación (tipo microservicio), pero posteriormente se integró dentro del backend para simplificar la implementación.

## ▶️ Cómo ejecutar el proyecto
1. Clonar el repositorio
2. Configurar base de datos MySQL
3. Importar el script SQL
4. Ejecutar en servidor local (XAMPP / Apache)
5. Probar endpoints con Postman

## 📌 Notas
Proyecto desarrollado como práctica académica enfocado en backend y diseño de APIs REST.
