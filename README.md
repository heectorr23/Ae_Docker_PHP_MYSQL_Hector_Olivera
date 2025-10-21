# Aplicación de Login con Registro en BBDD - Hector Olivera (HO)

Aplicación web PHP con sistema de login y registro de usuarios, desplegada en Docker con Apache y MySQL.

## 📋 Tabla de Contenidos

- [Características](#características)
- [Requisitos Previos](#requisitos-previos)
- [Instalación y Configuración](#instalación-y-configuración)
- [Uso](#uso)
- [Estructura del Proyecto](#estructura-del-proyecto)
- [Seguridad](#seguridad)
- [Troubleshooting](#troubleshooting)

## ✨ Características

### Funcionalidades de la Aplicación
- ✅ Sistema de registro de usuarios
- ✅ Sistema de autenticación (login/logout)
- ✅ Listado de usuarios registrados
- ✅ Gestión de sesiones PHP
- ✅ Base de datos MySQL

### Características de Despliegue
- 🐳 Dockerizado con Docker Compose
- 🌐 Sitio virtual Apache configurado
- 🔐 Autenticación básica HTTP (usuario: `ae_ho`, contraseña: `1234`)
- 🔒 HTTPS con certificado SSL autofirmado
- 🛡️ Cabeceras de seguridad configuradas
- ↪️ Redirección automática HTTP → HTTPS
- 📊 Logs de acceso y errores

## 📦 Requisitos Previos

- **Docker Desktop** para Windows (versión 20.10 o superior)
- **Docker Compose** (incluido en Docker Desktop)
- **Git** para Windows (opcional, incluye OpenSSL)
- Permisos de administrador para modificar el archivo `hosts`

## 🚀 Instalación y Configuración

### Paso 1: Clonar o descargar el proyecto

El proyecto ya está en tu carpeta de trabajo.

### Paso 2: Ejecutar el script de configuración

**En PowerShell (Recomendado para Windows):**

```powershell
# Navegar al directorio del proyecto
cd "c:\Users\CampusFP\Desktop\Hector_Olivera\PrimerTrimestre\DespliegueAppWeb\Ej_Login_con_registro_BBDD"

# Ejecutar el script de configuración
.\setup.ps1
```

Este script:
- Crea los directorios necesarios
- Genera el certificado SSL autofirmado para `Empresa_HO`
- Crea el archivo `.htpasswd` con las credenciales `ae_ho:1234`

### Paso 3: Configurar el archivo hosts

**Añadir la siguiente línea al archivo hosts:**

```
127.0.0.1    app-ho.local
```

**Ubicación del archivo:**
```
C:\Windows\System32\drivers\etc\hosts
```

**Cómo editarlo:**
1. Abrir Notepad como **Administrador**
2. Abrir el archivo `C:\Windows\System32\drivers\etc\hosts`
3. Añadir la línea `127.0.0.1    app-ho.local`
4. Guardar y cerrar

### Paso 4: Construir y ejecutar los contenedores Docker

```powershell
# Construir las imágenes
docker-compose build

# Iniciar los contenedores en segundo plano
docker-compose up -d
```

### Paso 5: Verificar que los contenedores están corriendo

```powershell
docker-compose ps
```

Deberías ver dos contenedores corriendo:
- `apache_ho` (servidor web)
- `mysql_ho` (base de datos)

### Paso 6: Inicializar la base de datos

**Primera vez únicamente:**

1. Acceder a: `https://app-ho.local/configuracion.php`
2. Aceptar el certificado autofirmado en el navegador
3. Introducir credenciales de autenticación básica:
   - Usuario: `ae_ho`
   - Contraseña: `1234`
4. La base de datos se creará automáticamente

## 🎯 Uso

### Acceso a la Aplicación

**URL:** `https://app-ho.local`

**Autenticación HTTP Basic:**
- Usuario: `ae_ho`
- Contraseña: `1234`

### Funcionalidades Disponibles

1. **Registro de nuevos usuarios** (`/registro.htm`)
   - Nombre, apellidos, usuario y contraseña

2. **Login** (`/login.php`)
   - Iniciar sesión con credenciales

3. **Página de bienvenida** (`/bienvenido.php`)
   - Mostrar información del usuario logueado

4. **Listado de usuarios** (`/listado.php`)
   - Ver todos los usuarios registrados

5. **Logout** (`/logout.php`)
   - Cerrar sesión

### Comandos Docker Útiles

```powershell
# Iniciar los contenedores
docker-compose up -d

# Detener los contenedores
docker-compose stop

# Ver logs
docker-compose logs -f

# Ver logs solo del servicio web
docker-compose logs -f web

# Reiniciar los servicios
docker-compose restart

# Eliminar contenedores y volúmenes
docker-compose down -v

# Acceder al contenedor web
docker exec -it apache_ho bash

# Acceder a MySQL
docker exec -it mysql_ho mysql -u root -p
# Contraseña: super-secret-password
```

## 📁 Estructura del Proyecto

```
Ej_Login_con_registro_BBDD/
├── apache-config/
│   ├── ssl/                      # Certificados SSL
│   │   ├── app-ho.crt           # Certificado SSL
│   │   └── app-ho.key           # Clave privada SSL
│   ├── auth/                     # Archivos de autenticación
│   │   └── .htpasswd            # Usuarios para autenticación básica
│   └── app-ho.conf              # Configuración del sitio virtual Apache
├── Dockerfile                    # Definición de imagen Docker
├── docker-compose.yml           # Orquestación de servicios
├── setup.ps1                    # Script de configuración (Windows)
├── setup.sh                     # Script de configuración (Linux/Mac)
├── .dockerignore                # Archivos excluidos del contexto Docker
├── .gitignore                   # Archivos excluidos de Git
├── Conexion_DB.php              # Conexión a base de datos
├── configuracion.php            # Script de inicialización de BD
├── login.php                    # Página de login
├── login_process.php            # Procesamiento de login
├── registro.htm                 # Formulario de registro
├── registro.php                 # Procesamiento de registro
├── bienvenido.php              # Página de bienvenida
├── listado.php                 # Listado de usuarios
├── logout.php                  # Cierre de sesión
├── README.md                   # Este archivo
└── DOCUMENTACION.md            # Documentación completa del proyecto
```

## 🔒 Seguridad

### Medidas de Seguridad Implementadas

1. **HTTPS obligatorio**
   - Redirección automática de HTTP a HTTPS
   - Certificado SSL configurado (Empresa_HO)

2. **Autenticación de doble capa**
   - Autenticación HTTP Basic para acceso al sitio
   - Autenticación de aplicación con usuarios en BD

3. **Cabeceras de seguridad HTTP**
   - `Strict-Transport-Security` (HSTS)
   - `X-Frame-Options`
   - `X-Content-Type-Options`
   - `X-XSS-Protection`
   - `Referrer-Policy`

4. **Configuración SSL/TLS segura**
   - Deshabilitados: SSLv2, SSLv3, TLSv1, TLSv1.1
   - Solo cifrados seguros habilitados

5. **Módulos Apache habilitados**
   - `mod_ssl` - Soporte SSL/TLS
   - `mod_rewrite` - Reescritura de URLs
   - `mod_headers` - Manipulación de cabeceras

### Datos de Certificado SSL

- **Organización:** Empresa_HO
- **Email:** empresa_ho@somewhere.com
- **Common Name:** app-ho.local
- **País:** ES
- **Provincia:** Madrid
- **Ciudad:** Madrid
- **Validez:** 365 días

### Credenciales por Defecto

**Autenticación HTTP Basic:**
- Usuario: `ae_ho`
- Contraseña: `1234`

**Base de Datos MySQL:**
- Usuario: `root`
- Contraseña: `super-secret-password`
- Base de datos: `ej_login`

> ⚠️ **Importante:** En producción, cambiar todas las contraseñas por valores seguros.

## 🔧 Troubleshooting

### Problema: El navegador muestra "La conexión no es segura"

**Solución:** Es normal con certificados autofirmados. Procede añadiendo una excepción de seguridad.

En Chrome: Haz clic en "Avanzado" → "Acceder a app-ho.local (no seguro)"

### Problema: No se puede acceder a `app-ho.local`

**Solución:** Verifica que:
1. El archivo hosts está correctamente modificado
2. Los contenedores Docker están corriendo (`docker-compose ps`)
3. Los puertos 80 y 443 no están en uso por otros servicios

### Problema: Error de conexión a la base de datos

**Solución:**
1. Verificar que el contenedor MySQL está corriendo
2. Esperar unos segundos tras iniciar los contenedores
3. Revisar logs: `docker-compose logs mysql`

### Problema: "403 Forbidden" al acceder

**Solución:**
1. Verificar que el archivo `.htpasswd` existe en `apache-config/auth/`
2. Verificar permisos de archivos
3. Revisar logs de Apache: `docker-compose logs web`

### Problema: Los cambios en los archivos PHP no se reflejan

**Solución:**
```powershell
# Reiniciar el contenedor web
docker-compose restart web
```

### Ver logs en tiempo real

```powershell
# Logs de todos los servicios
docker-compose logs -f

# Logs solo de Apache
docker-compose logs -f web

# Logs solo de MySQL
docker-compose logs -f mysql
```

## 📚 Documentación Adicional

Para documentación completa sobre configuración, administración y análisis de logs, consultar:
- **DOCUMENTACION.md** - Documentación técnica completa

## 👤 Autor

**Hector Olivera (HO)**
- Proyecto: Despliegue de Aplicaciones Web
- Curso: Primer Trimestre

## 📄 Licencia

Proyecto educativo - Campus FP

---

**Última actualización:** Octubre 2025
