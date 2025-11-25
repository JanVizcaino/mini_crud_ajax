# Mini CRUD Ajax

## Descripción
Proyecto de práctica para implementar un sistema CRUD (Create, Read, Update, Delete) utilizando PHP, AJAX y JSON como almacenamiento de datos. El proyecto incluye un panel de administración de usuarios con autenticación y funcionalidad de sociograma.

## Tecnologías Utilizadas
- **PHP 8.4** - Lenguaje de programación del backend
- **JavaScript (Vanilla)** - Para las llamadas AJAX y manipulación del DOM
- **JSON** - Sistema de almacenamiento de datos
- **Docker** - Contenedorización del entorno de desarrollo
- **Apache** - Servidor web

## Características
- ✅ CRUD completo de usuarios
- ✅ Sistema de login/logout con sesiones
- ✅ Panel de administración
- ✅ Creación y edición de usuarios mediante AJAX
- ✅ API REST para las operaciones CRUD
- ✅ Funcionalidad de sociograma
- ✅ Entorno Dockerizado para fácil despliegue

## Estructura del Proyecto
```
mini_crud_ajax/
├── docker/                 # Configuraciones de Docker
├── src/                   # Código fuente de la aplicación
│   ├── assets/           # Recursos estáticos (JS, CSS, imágenes)
│   │   └── js/          # Archivos JavaScript
│   ├── data/            # Archivos JSON de almacenamiento
│   │   ├── data.json
│   │   ├── form.json
│   │   └── sociogram.json
│   ├── adminpannel.php   # Panel de administración
│   ├── api.php           # API REST principal
│   ├── login.php         # Página de login
│   ├── login_api.php     # API de autenticación
│   ├── logout.php        # Cierre de sesión
│   ├── createUser.php    # Formulario de creación de usuarios
│   ├── editUser.php      # Formulario de edición de usuarios
│   ├── process.php       # Procesamiento de formularios
│   ├── functions.php     # Funciones auxiliares
│   ├── sociograma.php    # Vista del sociograma
│   └── sociograma_api.php # API del sociograma
├── Dockerfile            # Configuración de la imagen Docker
├── docker-compose.yml    # Orquestación de contenedores
└── .dockerignore         # Archivos excluidos de Docker

```

## Instalación y Uso

### Requisitos Previos
- Docker
- Docker Compose

### Pasos de Instalación

1. **Clonar el repositorio**
   ```bash
   git clone https://github.com/JanVizcaino/mini_crud_ajax.git
   cd mini_crud_ajax
   ```

2. **Levantar el contenedor Docker**
   ```bash
   docker-compose up -d
   ```

3. **Acceder a la aplicación**

   Abre tu navegador y ve a:
   ```
   http://localhost:8080
   ```

### Detener el Proyecto
```bash
docker-compose down
```

## Endpoints de la API

### Usuarios
- `GET /api.php?action=list` - Listar todos los usuarios
- `POST /api.php?action=create` - Crear un nuevo usuario
- `PUT /api.php?action=update&id={id}` - Actualizar un usuario
- `DELETE /api.php?action=delete&id={id}` - Eliminar un usuario

### Autenticación
- `POST /login_api.php` - Iniciar sesión

### Sociograma
- `GET /sociograma_api.php` - Obtener datos del sociograma

## Configuración

El proyecto utiliza PHP 8.4 con Apache en un contenedor Docker. La configuración se encuentra en:
- `Dockerfile` - Imagen del contenedor
- `docker-compose.yml` - Configuración de servicios (puerto 8080)
- `docker/apache.conf` - Configuración personalizada de Apache

## Funcionalidades Principales

### Panel de Administración
Accede al panel de administración tras iniciar sesión para:
- Ver lista de usuarios
- Crear nuevos usuarios
- Editar usuarios existentes
- Eliminar usuarios
- Ver sociograma de relaciones

### Sistema de Autenticación
- Login con validación de credenciales
- Gestión de sesiones PHP
- Protección de rutas administrativas

## Almacenamiento de Datos

El proyecto utiliza archivos JSON para persistir los datos:
- `data.json` - Información de usuarios
- `form.json` - Datos de formularios
- `sociogram.json` - Relaciones del sociograma

## Mejoras Futuras

### 📁 Estructura de Carpetas
**Nota importante**: La estructura actual de carpetas podría mejorarse para seguir mejores prácticas de desarrollo profesional. Se recomienda implementar una arquitectura más organizada separando claramente las responsabilidades:
- Crear carpetas separadas para `controllers/`, `models/`, `views/`
- Separar la lógica de API en `api/` o `controllers/`
- Mover las funciones auxiliares a un directorio `helpers/` o `utils/`
- Organizar mejor los assets con subcarpetas `css/`, `js/`, `images/`
- Considerar implementar un patrón MVC o similar para mejor mantenibilidad

### Otras Mejoras Sugeridas
- Migrar de JSON a una base de datos relacional (MySQL, PostgreSQL)
- Implementar validación más robusta de datos
- Añadir paginación en la lista de usuarios
- Mejorar la seguridad con hash de contraseñas (bcrypt)
- Implementar CSRF tokens
- Añadir manejo de errores más completo
- Crear tests unitarios y de integración
- Implementar un sistema de roles y permisos

## Contribuciones
Las contribuciones son bienvenidas. Por favor:
1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## Licencia
Este proyecto es de código abierto y está disponible para fines educativos.

## Autor
**JanVizcaino**

## Contacto
Para preguntas o sugerencias, por favor abre un issue en el repositorio de GitHub.

---
⭐ Si este proyecto te ha sido útil, no olvides darle una estrella en GitHub!
