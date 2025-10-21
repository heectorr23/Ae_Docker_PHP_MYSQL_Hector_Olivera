# DOCUMENTACIÓN TÉCNICA COMPLETA
## Despliegue de Aplicación Web - Hector Olivera (HO)

---

## 📑 ÍNDICE

1. [Introducción](#1-introducción)
2. [Activación y Configuración de Módulos](#2-activación-y-configuración-de-módulos)
3. [Creación y Configuración de Sitios Virtuales](#3-creación-y-configuración-de-sitios-virtuales)
4. [Mecanismos de Autenticación y Control de Acceso](#4-mecanismos-de-autenticación-y-control-de-acceso)
5. [Certificados Digitales y HTTPS](#5-certificados-digitales-y-https)
6. [Seguridad en las Comunicaciones](#6-seguridad-en-las-comunicaciones)
7. [Implantación de la Aplicación](#7-implantación-de-la-aplicación)
8. [Gestión y Análisis de Logs](#8-gestión-y-análisis-de-logs)
9. [Problemas Encontrados y Soluciones](#9-problemas-encontrados-y-soluciones)
10. [Recomendaciones de Mantenimiento](#10-recomendaciones-de-mantenimiento)

---

## 1. INTRODUCCIÓN

### 1.1 Contexto del Proyecto

Este proyecto consiste en el despliegue de una aplicación web PHP con sistema de login y registro de usuarios en un entorno Docker con Apache y MySQL. La aplicación ha sido desarrollada para la empresa ficticia **Empresa_HO** (Hector Olivera).

### 1.2 Objetivos del Proyecto

- ✅ Desplegar la aplicación en Docker con Apache
- ✅ Configurar un sitio virtual con dominio personalizado
- ✅ Implementar autenticación HTTP Basic
- ✅ Configurar certificado SSL para HTTPS
- ✅ Establecer medidas de seguridad
- ✅ Documentar todo el proceso

### 1.3 Tecnologías Utilizadas

| Componente | Tecnología | Versión |
|------------|------------|---------|
| Servidor Web | Apache HTTP Server | 2.4 |
| Lenguaje Backend | PHP | 8.1 |
| Base de Datos | MySQL | 8.0 |
| Contenedorización | Docker + Docker Compose | 20.10+ |
| Sistema Operativo | Debian (en contenedor) | Bullseye |

### 1.4 Arquitectura de la Solución

```
┌─────────────────────────────────────────────────────────┐
│                     CLIENTE (Navegador)                  │
│                  https://app-ho.local                    │
└────────────────────────┬────────────────────────────────┘
                         │ HTTPS (Puerto 443)
                         │ Autenticación Basic: ae_ho:1234
                         ▼
┌─────────────────────────────────────────────────────────┐
│               CONTENEDOR: apache_ho                      │
│  ┌────────────────────────────────────────────────────┐ │
│  │          Apache 2.4 + PHP 8.1 + mod_ssl           │ │
│  │  - Sitio Virtual: app-ho.local                    │ │
│  │  - SSL/TLS con certificado autofirmado            │ │
│  │  - Autenticación HTTP Basic (.htpasswd)           │ │
│  │  - Redirección HTTP → HTTPS                       │ │
│  │  - Cabeceras de seguridad                         │ │
│  └────────────────────────────────────────────────────┘ │
└────────────────────────┬────────────────────────────────┘
                         │ TCP/IP
                         ▼
┌─────────────────────────────────────────────────────────┐
│               CONTENEDOR: mysql_ho                       │
│  ┌────────────────────────────────────────────────────┐ │
│  │                MySQL 8.0                           │ │
│  │  - Base de datos: ej_login                        │ │
│  │  - Usuario: root                                  │ │
│  │  - Tabla: usuarios                                │ │
│  └────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────┘
```

---

## 2. ACTIVACIÓN Y CONFIGURACIÓN DE MÓDULOS

### 2.1 Módulos Apache Habilitados

Los siguientes módulos se han habilitado en el servidor Apache para ampliar su funcionalidad:

#### 2.1.1 mod_ssl (SSL/TLS)

**Propósito:** Proporcionar soporte para conexiones seguras HTTPS mediante SSL/TLS.

**Justificación:** Esencial para proteger las comunicaciones entre el cliente y el servidor, cifrando datos sensibles como credenciales de usuario.

**Configuración en Dockerfile:**
```dockerfile
RUN a2enmod ssl
```

**Uso en el sitio virtual:**
```apache
SSLEngine on
SSLCertificateFile /etc/apache2/ssl/app-ho.crt
SSLCertificateKeyFile /etc/apache2/ssl/app-ho.key
SSLProtocol all -SSLv2 -SSLv3 -TLSv1 -TLSv1.1
SSLCipherSuite HIGH:!aNULL:!MD5:!3DES
```

#### 2.1.2 mod_rewrite (Reescritura de URLs)

**Propósito:** Permitir la reescritura y redirección de URLs mediante reglas.

**Justificación:** Utilizado para redirigir automáticamente el tráfico HTTP a HTTPS, mejorando la seguridad.

**Configuración en Dockerfile:**
```dockerfile
RUN a2enmod rewrite
```

**Uso en el sitio virtual:**
```apache
<VirtualHost *:80>
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</VirtualHost>
```

#### 2.1.3 mod_headers (Manipulación de Cabeceras HTTP)

**Propósito:** Modificar y añadir cabeceras HTTP en las respuestas del servidor.

**Justificación:** Implementar cabeceras de seguridad modernas que protegen contra diversos ataques web.

**Configuración en Dockerfile:**
```dockerfile
RUN a2enmod headers
```

**Uso en el sitio virtual:**
```apache
Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
Header always set X-Frame-Options "SAMEORIGIN"
Header always set X-Content-Type-Options "nosniff"
Header always set X-XSS-Protection "1; mode=block"
Header always set Referrer-Policy "strict-origin-when-cross-origin"
```

#### 2.1.4 Extensiones PHP

**mysqli, pdo, pdo_mysql**

**Propósito:** Proporcionar conectividad con bases de datos MySQL.

**Justificación:** La aplicación requiere interactuar con MySQL para gestionar usuarios.

**Configuración en Dockerfile:**
```dockerfile
RUN docker-php-ext-install mysqli pdo pdo_mysql
```

### 2.2 Configuración de PHP

Se han ajustado las siguientes directivas PHP para desarrollo y debugging:

```ini
display_errors = On
error_reporting = E_ALL
```

**Nota:** En producción, `display_errors` debería estar en `Off` para no exponer información sensible.

---

## 3. CREACIÓN Y CONFIGURACIÓN DE SITIOS VIRTUALES

### 3.1 Sitio Virtual Principal: app-ho.local

Se ha configurado un sitio virtual con dos VirtualHosts:
- **Puerto 80 (HTTP):** Redirige automáticamente a HTTPS
- **Puerto 443 (HTTPS):** Configuración principal con SSL

### 3.2 Configuración del VirtualHost HTTP (Puerto 80)

**Archivo:** `apache-config/app-ho.conf`

```apache
<VirtualHost *:80>
    ServerName app-ho.local
    ServerAlias www.app-ho.local
    ServerAdmin empresa_ho@somewhere.com

    # Redirigir todo el tráfico HTTP a HTTPS
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

    # Logs
    ErrorLog ${APACHE_LOG_DIR}/app-ho-error.log
    CustomLog ${APACHE_LOG_DIR}/app-ho-access.log combined
</VirtualHost>
```

**Características:**
- Escucha en el puerto 80
- Redirige todo el tráfico a HTTPS con código 301 (redirección permanente)
- Logs separados para este sitio

### 3.3 Configuración del VirtualHost HTTPS (Puerto 443)

```apache
<VirtualHost *:443>
    ServerName app-ho.local
    ServerAlias www.app-ho.local
    ServerAdmin empresa_ho@somewhere.com

    DocumentRoot /var/www/html

    # Configuración SSL
    SSLEngine on
    SSLCertificateFile /etc/apache2/ssl/app-ho.crt
    SSLCertificateKeyFile /etc/apache2/ssl/app-ho.key
    SSLProtocol all -SSLv2 -SSLv3 -TLSv1 -TLSv1.1
    SSLCipherSuite HIGH:!aNULL:!MD5:!3DES
    SSLHonorCipherOrder on

    # Cabeceras de seguridad
    Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-XSS-Protection "1; mode=block"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"

    # Configuración del directorio raíz
    <Directory /var/www/html>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted

        # Autenticación básica
        AuthType Basic
        AuthName "Área Restringida - App HO"
        AuthUserFile /etc/apache2/auth/.htpasswd
        Require valid-user

        RewriteEngine On
    </Directory>

    # Logs específicos
    ErrorLog ${APACHE_LOG_DIR}/app-ho-ssl-error.log
    CustomLog ${APACHE_LOG_DIR}/app-ho-ssl-access.log combined
</VirtualHost>
```

**Características principales:**
- **DocumentRoot:** `/var/www/html` (raíz de la aplicación)
- **SSL/TLS configurado** con certificado autofirmado
- **Autenticación HTTP Basic** obligatoria
- **Cabeceras de seguridad** modernas
- **Logs separados** para HTTPS

### 3.4 Activación del Sitio Virtual

En el `docker-compose.yml`, el archivo de configuración se monta en el contenedor:

```yaml
volumes:
  - ./apache-config/app-ho.conf:/etc/apache2/sites-available/app-ho.conf
```

Para activarlo, se ejecuta dentro del contenedor (incluido en el Dockerfile):

```bash
a2ensite app-ho.conf
apache2ctl configtest
systemctl reload apache2
```

### 3.5 Configuración DNS Local (archivo hosts)

Para que el dominio `app-ho.local` resuelva localmente:

**Windows:** `C:\Windows\System32\drivers\etc\hosts`

```
127.0.0.1    app-ho.local
```

---

## 4. MECANISMOS DE AUTENTICACIÓN Y CONTROL DE ACCESO

### 4.1 Autenticación HTTP Basic

Se ha implementado autenticación HTTP Basic para restringir el acceso a toda la aplicación.

#### 4.1.1 Generación del Archivo .htpasswd

El archivo `.htpasswd` contiene las credenciales cifradas de los usuarios autorizados.

**Script de generación (setup.ps1):**

```powershell
# Usando OpenSSL para generar hash APR1
$password = "1234"
$hash = & openssl passwd -apr1 $password
"ae_ho:$hash" | Out-File -FilePath "apache-config\auth\.htpasswd"
```

**Contenido del archivo .htpasswd:**
```
ae_ho:$apr1$...hash...
```

**Usuario:** `ae_ho` (Autenticación Empresa - Hector Olivera)  
**Contraseña:** `1234`

#### 4.1.2 Configuración en Apache

En el VirtualHost HTTPS:

```apache
<Directory /var/www/html>
    AuthType Basic
    AuthName "Área Restringida - App HO"
    AuthUserFile /etc/apache2/auth/.htpasswd
    Require valid-user
</Directory>
```

**Explicación de directivas:**
- `AuthType Basic` - Usa autenticación básica HTTP
- `AuthName` - Mensaje mostrado al usuario en el prompt de autenticación
- `AuthUserFile` - Ruta al archivo con credenciales
- `Require valid-user` - Solo usuarios válidos del archivo pueden acceder

#### 4.1.3 Flujo de Autenticación

```
┌──────────┐                                 ┌──────────┐
│ Cliente  │                                 │  Apache  │
└────┬─────┘                                 └────┬─────┘
     │                                            │
     │  1. GET https://app-ho.local/             │
     ├──────────────────────────────────────────>│
     │                                            │
     │  2. 401 Unauthorized                       │
     │     WWW-Authenticate: Basic realm="..."    │
     │<──────────────────────────────────────────┤
     │                                            │
     │  3. GET con Authorization: Basic base64    │
     ├──────────────────────────────────────────>│
     │                                            │
     │                 4. Verifica .htpasswd      │
     │                    │                       │
     │                    ▼                       │
     │                 ✓ Válido                   │
     │                                            │
     │  5. 200 OK + Contenido                     │
     │<──────────────────────────────────────────┤
     │                                            │
```

### 4.2 Permisos y Restricciones de Archivos

#### 4.2.1 Permisos de Certificados SSL

```bash
chmod 600 app-ho.key    # Solo lectura para root
chmod 644 app-ho.crt    # Lectura para todos
```

#### 4.2.2 Permisos de .htpasswd

```bash
chmod 644 .htpasswd     # Lectura para Apache
```

#### 4.2.3 Permisos de la Aplicación

```dockerfile
RUN chown -R www-data:www-data /var/www/html/ && \
    chmod -R 755 /var/www/html/
```

- **Propietario:** www-data (usuario de Apache)
- **Permisos:** 755 (rwxr-xr-x)
  - Lectura, escritura y ejecución para el propietario
  - Solo lectura y ejecución para otros

### 4.3 Autenticación a Nivel de Aplicación

Además de la autenticación HTTP Basic, la aplicación tiene su propio sistema de login:

**Flujo de autenticación de aplicación:**

1. Usuario accede a `login.php`
2. Introduce credenciales de la aplicación (almacenadas en MySQL)
3. `login_process.php` valida contra la tabla `usuarios`
4. Si es válido, crea una sesión PHP
5. Redirige a `bienvenido.php`

**Doble capa de seguridad:**
- Capa 1: Autenticación HTTP Basic (ae_ho:1234)
- Capa 2: Autenticación de aplicación (usuarios en BD)

---

## 5. CERTIFICADOS DIGITALES Y HTTPS

### 5.1 Generación del Certificado Autofirmado

Se ha generado un certificado SSL autofirmado para **Empresa_HO**.

#### 5.1.1 Comando de Generación

```bash
openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
    -keyout apache-config/ssl/app-ho.key \
    -out apache-config/ssl/app-ho.crt \
    -subj "/C=ES/ST=Madrid/L=Madrid/O=Empresa_HO/OU=IT Department/CN=app-ho.local/emailAddress=empresa_ho@somewhere.com"
```

#### 5.1.2 Parámetros del Certificado

| Campo | Valor | Descripción |
|-------|-------|-------------|
| `C` | ES | País (España) |
| `ST` | Madrid | Estado/Provincia |
| `L` | Madrid | Ciudad |
| `O` | Empresa_HO | Organización |
| `OU` | IT Department | Unidad Organizativa |
| `CN` | app-ho.local | Common Name (dominio) |
| `emailAddress` | empresa_ho@somewhere.com | Email de contacto |

**Características técnicas:**
- **Algoritmo:** RSA
- **Tamaño de clave:** 2048 bits
- **Validez:** 365 días
- **Sin contraseña:** `-nodes` (para uso automatizado)

#### 5.1.3 Archivos Generados

**Certificado público:** `apache-config/ssl/app-ho.crt`
```
-----BEGIN CERTIFICATE-----
MIIDpTCCAo2gAwIBAgIUXxx...
-----END CERTIFICATE-----
```

**Clave privada:** `apache-config/ssl/app-ho.key`
```
-----BEGIN PRIVATE KEY-----
MIIEvwIBADANBgkqhkiG9w0BAQEFAASCBKkwggSlAgEAAoIBAQC...
-----END PRIVATE KEY-----
```

### 5.2 Configuración SSL/TLS en Apache

#### 5.2.1 Configuración del Certificado

```apache
SSLEngine on
SSLCertificateFile /etc/apache2/ssl/app-ho.crt
SSLCertificateKeyFile /etc/apache2/ssl/app-ho.key
```

#### 5.2.2 Configuración de Protocolos

```apache
SSLProtocol all -SSLv2 -SSLv3 -TLSv1 -TLSv1.1
```

**Protocolos habilitados:**
- ✅ TLSv1.2
- ✅ TLSv1.3

**Protocolos deshabilitados (vulnerables):**
- ❌ SSLv2 (DROWN attack)
- ❌ SSLv3 (POODLE attack)
- ❌ TLSv1.0 (obsoleto)
- ❌ TLSv1.1 (obsoleto)

#### 5.2.3 Configuración de Cifrados

```apache
SSLCipherSuite HIGH:!aNULL:!MD5:!3DES
SSLHonorCipherOrder on
```

**Significado:**
- `HIGH` - Solo cifrados de alta seguridad
- `!aNULL` - Excluir cifrados sin autenticación
- `!MD5` - Excluir cifrados que usan MD5
- `!3DES` - Excluir Triple DES (vulnerable a Sweet32)
- `SSLHonorCipherOrder on` - Servidor decide el orden de cifrados

#### 5.2.4 Caché de Sesiones SSL

```apache
SSLSessionCache shmcb:/var/run/apache2/ssl_scache(512000)
SSLSessionCacheTimeout 300
```

**Beneficios:**
- Mejora el rendimiento
- Reduce el tiempo de handshake SSL
- Caché compartida entre procesos de Apache

### 5.3 Verificación del Certificado

**Comando para verificar el certificado:**

```powershell
openssl x509 -in apache-config/ssl/app-ho.crt -text -noout
```

**Salida esperada:**
```
Certificate:
    Data:
        Version: 3 (0x2)
        Serial Number: ...
        Signature Algorithm: sha256WithRSAEncryption
        Issuer: C = ES, ST = Madrid, L = Madrid, O = Empresa_HO, ...
        Validity
            Not Before: Oct 21 10:00:00 2025 GMT
            Not After : Oct 21 10:00:00 2026 GMT
        Subject: C = ES, ST = Madrid, L = Madrid, O = Empresa_HO, ...
        Subject Public Key Info:
            Public Key Algorithm: rsaEncryption
                RSA Public-Key: (2048 bit)
```

### 5.4 Alternativa: Let's Encrypt (Producción)

Para un entorno de producción con dominio real, se recomienda usar **Let's Encrypt**:

```bash
# Instalar certbot
apt-get install certbot python3-certbot-apache

# Obtener certificado
certbot --apache -d app-ho.com -d www.app-ho.com
```

**Ventajas de Let's Encrypt:**
- Certificado válido y confiable
- Renovación automática cada 90 días
- Gratuito
- Reconocido por todos los navegadores

---

## 6. SEGURIDAD EN LAS COMUNICACIONES

### 6.1 Redirección HTTP a HTTPS

**Configuración en VirtualHost puerto 80:**

```apache
<VirtualHost *:80>
    ServerName app-ho.local
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</VirtualHost>
```

**Funcionamiento:**
1. Cliente solicita `http://app-ho.local`
2. Apache detecta que HTTPS está off
3. Redirige con código 301 (permanente) a `https://app-ho.local`
4. Cliente hace nueva petición HTTPS

**Código de estado 301:**
- Redirección permanente
- Los navegadores la cachean
- Mejora el SEO

### 6.2 Cabeceras de Seguridad HTTP

#### 6.2.1 Strict-Transport-Security (HSTS)

```apache
Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
```

**Propósito:** Forzar al navegador a usar HTTPS siempre.

**Parámetros:**
- `max-age=31536000` - Duración de 1 año (en segundos)
- `includeSubDomains` - Aplica también a subdominios

**Protección contra:**
- Ataques de downgrade SSL
- Cookie hijacking
- Man-in-the-middle

#### 6.2.2 X-Frame-Options

```apache
Header always set X-Frame-Options "SAMEORIGIN"
```

**Propósito:** Prevenir ataques de clickjacking.

**Valores posibles:**
- `DENY` - No permitir frames
- `SAMEORIGIN` - Solo frames del mismo origen ✓
- `ALLOW-FROM uri` - Solo desde URI específica

#### 6.2.3 X-Content-Type-Options

```apache
Header always set X-Content-Type-Options "nosniff"
```

**Propósito:** Prevenir MIME type sniffing.

**Efecto:** El navegador respeta el `Content-Type` declarado y no intenta "adivinar" el tipo de contenido.

**Protección contra:** Ejecución de scripts maliciosos disfrazados como otros tipos de archivo.

#### 6.2.4 X-XSS-Protection

```apache
Header always set X-XSS-Protection "1; mode=block"
```

**Propósito:** Habilitar la protección XSS integrada del navegador.

**Parámetros:**
- `1` - Activar protección
- `mode=block` - Bloquear la página completa si se detecta XSS

**Nota:** Esta cabecera está siendo deprecada en favor de Content Security Policy (CSP).

#### 6.2.5 Referrer-Policy

```apache
Header always set Referrer-Policy "strict-origin-when-cross-origin"
```

**Propósito:** Controlar la información del Referer enviada en las peticiones.

**Política `strict-origin-when-cross-origin`:**
- Mismo origen: Envía URL completa
- Cross-origin HTTPS→HTTPS: Envía solo el origen
- Cross-origin HTTPS→HTTP: No envía nada

**Beneficios:**
- Protección de privacidad
- Prevención de fugas de información sensible

### 6.3 Análisis de Seguridad con SSL Labs

Para evaluar la configuración SSL, se puede usar **SSL Labs** (en producción):

```
https://www.ssllabs.com/ssltest/
```

**Criterios evaluados:**
- Versiones de protocolo
- Fuerza de los cifrados
- Validez del certificado
- Configuración del servidor

### 6.4 Configuración de Firewall (Opcional)

Para reforzar la seguridad en producción:

```bash
# UFW (Uncomplicated Firewall)
ufw allow 80/tcp
ufw allow 443/tcp
ufw enable
```

---

## 7. IMPLANTACIÓN DE LA APLICACIÓN

### 7.1 Dockerización de la Aplicación

#### 7.1.1 Dockerfile

El `Dockerfile` define la imagen de la aplicación:

```dockerfile
FROM php:8.1-apache

# Instalar extensiones PHP
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Habilitar módulos Apache
RUN a2enmod rewrite ssl headers

# Copiar aplicación
COPY . /var/www/html/

# Permisos
RUN chown -R www-data:www-data /var/www/html/ && \
    chmod -R 755 /var/www/html/

# Directorios adicionales
RUN mkdir -p /etc/apache2/ssl /etc/apache2/auth

EXPOSE 80 443

CMD ["apache2-foreground"]
```

**Características:**
- Imagen base: `php:8.1-apache` (Debian con PHP y Apache preinstalados)
- Extensiones PHP para MySQL
- Módulos Apache esenciales
- Permisos correctos
- Puertos expuestos

#### 7.1.2 Docker Compose

El `docker-compose.yml` orquesta los servicios:

```yaml
version: '3.8'

services:
  mysql:
    image: mysql:8.0
    container_name: mysql_ho
    environment:
      MYSQL_ROOT_PASSWORD: super-secret-password
      MYSQL_DATABASE: ej_login
    volumes:
      - mysql_data:/var/lib/mysql
    networks:
      - app_network
    healthcheck:
      test: ["CMD", "mysqladmin", "ping", "-h", "localhost"]
      timeout: 20s
      retries: 10

  web:
    build: .
    container_name: apache_ho
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./:/var/www/html/
      - ./apache-config/app-ho.conf:/etc/apache2/sites-available/app-ho.conf
      - ./apache-config/ssl:/etc/apache2/ssl
      - ./apache-config/auth:/etc/apache2/auth
    depends_on:
      mysql:
        condition: service_healthy
    networks:
      - app_network

volumes:
  mysql_data:

networks:
  app_network:
    driver: bridge
```

**Componentes:**
- **Servicio mysql:** Base de datos MySQL 8.0
- **Servicio web:** Apache + PHP con la aplicación
- **Volumen mysql_data:** Persistencia de datos
- **Red app_network:** Comunicación entre contenedores

### 7.2 Ajustes de la Aplicación

#### 7.2.1 Conexión a Base de Datos

**Archivo:** `Conexion_DB.php`

```php
<?php
    mysqli_report(MYSQLI_REPORT_ALL);
    $mysqli = new mysqli('mysql', 'root', 'super-secret-password', 'ej_login');
?>
```

**Nota importante:** El host es `'mysql'` (nombre del servicio en Docker Compose), no `'localhost'`.

#### 7.2.2 Inicialización de Base de Datos

**Archivo:** `configuracion.php`

Este script crea la base de datos y la tabla de usuarios en el primer acceso:

```php
$mysqli = new mysqli('mysql', 'root', 'super-secret-password');
$database_name = "ej_login";
$mysqli->execute_query('CREATE DATABASE ' . $database_name);

$sql_crear_tabla = "CREATE TABLE usuarios (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(30) NOT NULL,
    apellidos VARCHAR(30) NOT NULL,
    user VARCHAR(50),
    pass VARCHAR(50),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT user_unico UNIQUE (user)
)";
```

**Estructura de la tabla usuarios:**

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| id | INT(6) UNSIGNED | AUTO_INCREMENT, PRIMARY KEY | Identificador único |
| nombre | VARCHAR(30) | NOT NULL | Nombre del usuario |
| apellidos | VARCHAR(30) | NOT NULL | Apellidos |
| user | VARCHAR(50) | UNIQUE | Nombre de usuario |
| pass | VARCHAR(50) | - | Contraseña (sin cifrar ⚠️) |
| reg_date | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Fecha de registro |

### 7.3 Proceso de Despliegue

#### 7.3.1 Paso 1: Preparación

```powershell
# Navegar al directorio
cd "c:\Users\CampusFP\Desktop\Hector_Olivera\PrimerTrimestre\DespliegueAppWeb\Ej_Login_con_registro_BBDD"

# Ejecutar script de configuración
.\setup.ps1
```

#### 7.3.2 Paso 2: Construcción de Imágenes

```powershell
docker-compose build
```

**Proceso:**
1. Lee el Dockerfile
2. Descarga imagen base `php:8.1-apache`
3. Instala extensiones y módulos
4. Copia archivos de la aplicación
5. Crea la imagen `ej_login_con_registro_bbdd_web`

#### 7.3.3 Paso 3: Iniciar Contenedores

```powershell
docker-compose up -d
```

**Proceso:**
1. Crea la red `app_network`
2. Crea el volumen `mysql_data`
3. Inicia contenedor `mysql_ho`
4. Espera a que MySQL esté listo (healthcheck)
5. Inicia contenedor `apache_ho`
6. Monta volúmenes de configuración
7. Expone puertos 80 y 443

#### 7.3.4 Paso 4: Verificación

```powershell
# Ver contenedores corriendo
docker-compose ps

# Ver logs
docker-compose logs -f
```

**Salida esperada:**
```
NAME          IMAGE                           STATUS         PORTS
apache_ho     ej_login_web                    Up 10 seconds  0.0.0.0:80->80/tcp, 0.0.0.0:443->443/tcp
mysql_ho      mysql:8.0                       Up 15 seconds  0.0.0.0:3306->3306/tcp
```

#### 7.3.5 Paso 5: Inicialización de BD

1. Acceder a: `https://app-ho.local/configuracion.php`
2. Aceptar certificado autofirmado
3. Introducir credenciales: `ae_ho` / `1234`
4. La base de datos se crea automáticamente

### 7.4 Verificación del Despliegue

#### 7.4.1 Comprobar Aplicación

1. **Login:** `https://app-ho.local/login.php`
2. **Registro:** `https://app-ho.local/registro.htm`
3. **Listado:** `https://app-ho.local/listado.php`

#### 7.4.2 Comprobar HTTPS

```powershell
# Verificar certificado
openssl s_client -connect localhost:443 -servername app-ho.local
```

#### 7.4.3 Comprobar Redirección HTTP → HTTPS

```powershell
curl -I http://app-ho.local
```

**Salida esperada:**
```
HTTP/1.1 301 Moved Permanently
Location: https://app-ho.local/
```

#### 7.4.4 Comprobar Cabeceras de Seguridad

```powershell
curl -Ik https://app-ho.local
```

**Salida esperada:**
```
HTTP/1.1 200 OK
Strict-Transport-Security: max-age=31536000; includeSubDomains
X-Frame-Options: SAMEORIGIN
X-Content-Type-Options: nosniff
X-XSS-Protection: 1; mode=block
Referrer-Policy: strict-origin-when-cross-origin
```

---

## 8. GESTIÓN Y ANÁLISIS DE LOGS

### 8.1 Ubicación de Logs

#### 8.1.1 Logs de Apache

**Dentro del contenedor:**
```
/var/log/apache2/app-ho-error.log           # Errores HTTP
/var/log/apache2/app-ho-access.log          # Accesos HTTP
/var/log/apache2/app-ho-ssl-error.log       # Errores HTTPS
/var/log/apache2/app-ho-ssl-access.log      # Accesos HTTPS
```

**Formato de logs de acceso (Combined):**
```
IP - - [fecha] "método URL protocolo" código tamaño "referer" "user-agent"
```

**Ejemplo:**
```
172.18.0.1 - - [21/Oct/2025:10:15:30 +0000] "GET /login.php HTTP/1.1" 200 1234 "-" "Mozilla/5.0..."
```

#### 8.1.2 Logs de MySQL

**Dentro del contenedor:**
```
/var/log/mysql/error.log
```

### 8.2 Acceso a Logs

#### 8.2.1 Ver Logs en Tiempo Real

```powershell
# Logs de todos los servicios
docker-compose logs -f

# Solo logs de Apache
docker-compose logs -f web

# Solo logs de MySQL
docker-compose logs -f mysql

# Últimas 100 líneas
docker-compose logs --tail=100 web
```

#### 8.2.2 Acceder al Contenedor

```powershell
# Entrar al contenedor web
docker exec -it apache_ho bash

# Ver logs dentro del contenedor
cd /var/log/apache2
tail -f app-ho-ssl-access.log
```

### 8.3 Análisis de Logs con GoAccess

**GoAccess** es una herramienta de análisis de logs de servidor web en tiempo real.

#### 8.3.1 Instalación en el Contenedor

```bash
# Dentro del contenedor apache_ho
apt-get update
apt-get install -y goaccess
```

#### 8.3.2 Uso Básico

**Análisis en Terminal Interactivo:**

```bash
goaccess /var/log/apache2/app-ho-ssl-access.log --log-format=COMBINED
```

**Generar Reporte HTML:**

```bash
goaccess /var/log/apache2/app-ho-ssl-access.log \
    --log-format=COMBINED \
    -o /var/www/html/report.html
```

Luego acceder a: `https://app-ho.local/report.html`

**Análisis en Tiempo Real:**

```bash
goaccess /var/log/apache2/app-ho-ssl-access.log \
    --log-format=COMBINED \
    --real-time-html \
    -o /var/www/html/report.html \
    --daemonize
```

#### 8.3.3 Información Proporcionada por GoAccess

1. **Dashboard General**
   - Total de peticiones
   - Peticiones válidas/fallidas
   - Archivos únicos visitados
   - Visitantes únicos
   - Ancho de banda consumido

2. **Top Visitantes (IPs)**
   - IPs más activas
   - Número de peticiones por IP

3. **Archivos Más Solicitados**
   - URLs más visitadas
   - Códigos de estado

4. **Páginas Estáticas**
   - Archivos HTML, CSS, JS, imágenes

5. **Códigos de Estado HTTP**
   - 200 OK
   - 301 Moved Permanently
   - 404 Not Found
   - 500 Internal Server Error

6. **Navegadores y Sistemas Operativos**
   - User-agents
   - Versiones de navegadores

7. **Hosts Referentes**
   - De dónde vienen los visitantes

8. **Geolocalización** (con GeoIP)
   - Países de origen

### 8.4 Instalación Permanente de GoAccess

Para que GoAccess esté disponible siempre, añadir al Dockerfile:

```dockerfile
RUN apt-get update && \
    apt-get install -y goaccess && \
    apt-get clean
```

### 8.5 Automatización de Reportes

#### 8.5.1 Script de Generación de Reportes

Crear `generate_report.sh`:

```bash
#!/bin/bash
DATE=$(date +%Y-%m-%d)
LOG_FILE="/var/log/apache2/app-ho-ssl-access.log"
REPORT_DIR="/var/www/html/reports"
REPORT_FILE="$REPORT_DIR/report-$DATE.html"

mkdir -p $REPORT_DIR

goaccess $LOG_FILE \
    --log-format=COMBINED \
    -o $REPORT_FILE

echo "Reporte generado: $REPORT_FILE"
```

#### 8.5.2 Programar con Cron

```bash
# Editar crontab
crontab -e

# Añadir línea (ejecutar diariamente a las 23:00)
0 23 * * * /usr/local/bin/generate_report.sh
```

### 8.6 Rotación de Logs

Para evitar que los logs crezcan indefinidamente, configurar rotación con `logrotate`:

**Archivo:** `/etc/logrotate.d/apache2-app-ho`

```
/var/log/apache2/app-ho*.log {
    daily
    rotate 14
    compress
    delaycompress
    notifempty
    create 0640 www-data adm
    sharedscripts
    postrotate
        if systemctl is-active --quiet apache2; then
            systemctl reload apache2 > /dev/null
        fi
    endscript
}
```

**Configuración:**
- `daily` - Rotar diariamente
- `rotate 14` - Mantener 14 días de logs
- `compress` - Comprimir logs antiguos
- `delaycompress` - No comprimir el log más reciente
- `create 0640 www-data adm` - Permisos del nuevo archivo

### 8.7 Monitorización con Docker

```powershell
# Ver estadísticas de contenedores en tiempo real
docker stats

# Ver uso de recursos
docker-compose top

# Inspeccionar contenedor
docker inspect apache_ho
```

### 8.8 Alertas y Notificaciones (Avanzado)

Para entornos de producción, se recomienda implementar:

**Herramientas:**
- **Prometheus + Grafana** - Monitorización y visualización
- **ELK Stack (Elasticsearch, Logstash, Kibana)** - Análisis avanzado de logs
- **fail2ban** - Bloqueo automático de IPs maliciosas

---

## 9. PROBLEMAS ENCONTRADOS Y SOLUCIONES

### 9.1 Problema: Certificado Autofirmado No Confiable

**Síntoma:** El navegador muestra advertencia "Su conexión no es privada".

**Causa:** Los certificados autofirmados no son emitidos por una CA reconocida.

**Solución:**
1. **Desarrollo:** Aceptar la excepción de seguridad en el navegador
2. **Producción:** Usar Let's Encrypt para certificados válidos

**En Chrome:**
- Clic en "Avanzado"
- Clic en "Acceder a app-ho.local (no seguro)"

**Alternativa:** Añadir el certificado a las autoridades de certificación confiables del sistema.

### 9.2 Problema: Error de Conexión a MySQL desde PHP

**Síntoma:** `mysqli::__construct(): (HY000/2002): Connection refused`

**Causa:** El contenedor web intenta conectar antes de que MySQL esté listo.

**Solución Implementada:**

```yaml
depends_on:
  mysql:
    condition: service_healthy
```

Y healthcheck en MySQL:

```yaml
healthcheck:
  test: ["CMD", "mysqladmin", "ping", "-h", "localhost"]
  timeout: 20s
  retries: 10
```

### 9.3 Problema: Puerto 80 o 443 ya en Uso

**Síntoma:** `Error starting userland proxy: listen tcp 0.0.0.0:80: bind: address already in use`

**Causa:** Otro servicio (IIS, Apache nativo, Skype) está usando el puerto.

**Solución:**

```powershell
# Ver qué proceso usa el puerto
netstat -ano | findstr :80
netstat -ano | findstr :443

# Detener el servicio (ejemplo con IIS)
Stop-Service -Name "W3SVC"

# O cambiar el puerto en docker-compose.yml
ports:
  - "8080:80"
  - "8443:443"
```

### 9.4 Problema: Permisos Denegados en Archivos

**Síntoma:** `403 Forbidden` o errores de escritura.

**Causa:** Permisos incorrectos en los archivos.

**Solución:**

```bash
# Dentro del contenedor
chown -R www-data:www-data /var/www/html
chmod -R 755 /var/www/html
```

### 9.5 Problema: Redirección Infinita HTTP ↔ HTTPS

**Síntoma:** El navegador muestra "ERR_TOO_MANY_REDIRECTS".

**Causa:** Configuración incorrecta de `RewriteRule` o proxy inverso.

**Solución:** Verificar que la condición `RewriteCond %{HTTPS} off` está presente:

```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

### 9.6 Problema: Autenticación Basic No Funciona

**Síntoma:** No se solicitan credenciales o siempre da 401.

**Causas Posibles:**
1. Archivo `.htpasswd` no existe
2. Ruta incorrecta en `AuthUserFile`
3. Permisos incorrectos

**Solución:**

```bash
# Verificar que el archivo existe
ls -la /etc/apache2/auth/.htpasswd

# Verificar contenido
cat /etc/apache2/auth/.htpasswd

# Regenerar si es necesario
htpasswd -c /etc/apache2/auth/.htpasswd ae_ho
```

### 9.7 Problema: Módulos Apache No Habilitados

**Síntoma:** Errores como "Invalid command 'SSLEngine'" o "RewriteEngine not found".

**Causa:** Módulos no habilitados.

**Solución:**

```bash
# Habilitar módulos
a2enmod ssl
a2enmod rewrite
a2enmod headers

# Reiniciar Apache
systemctl restart apache2
```

### 9.8 Problema: Volumen MySQL Corrupto

**Síntoma:** MySQL no inicia, logs muestran errores de tablas.

**Causa:** Datos corruptos en el volumen persistente.

**Solución:**

```powershell
# Eliminar volumen y recrear
docker-compose down -v
docker-compose up -d

# Volver a ejecutar configuracion.php
```

### 9.9 Problema: Logs No Se Generan

**Síntoma:** Archivos de log vacíos o inexistentes.

**Causa:** Directivas de log mal configuradas.

**Solución:**

```apache
# Verificar directivas en VirtualHost
ErrorLog ${APACHE_LOG_DIR}/app-ho-error.log
CustomLog ${APACHE_LOG_DIR}/app-ho-access.log combined

# Verificar permisos
chmod 755 /var/log/apache2
```

---

## 10. RECOMENDACIONES DE MANTENIMIENTO

### 10.1 Mantenimiento Regular

#### 10.1.1 Actualizaciones

**Actualizar imágenes Docker:**

```powershell
# Descargar nuevas versiones de imágenes
docker-compose pull

# Reconstruir con nuevas imágenes
docker-compose up -d --build
```

**Frecuencia recomendada:** Mensual

#### 10.1.2 Backups de Base de Datos

**Backup manual:**

```powershell
# Backup
docker exec mysql_ho mysqldump -u root -psuper-secret-password ej_login > backup_$(date +%Y%m%d).sql

# Restauración
docker exec -i mysql_ho mysql -u root -psuper-secret-password ej_login < backup_20251021.sql
```

**Automatizar con script:**

```bash
#!/bin/bash
BACKUP_DIR="/backups"
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_FILE="$BACKUP_DIR/ej_login_$DATE.sql"

mkdir -p $BACKUP_DIR

docker exec mysql_ho mysqldump -u root -psuper-secret-password ej_login > $BACKUP_FILE

# Comprimir
gzip $BACKUP_FILE

# Eliminar backups antiguos (más de 30 días)
find $BACKUP_DIR -name "*.sql.gz" -mtime +30 -delete

echo "Backup completado: $BACKUP_FILE.gz"
```

**Programar con Windows Task Scheduler o cron.**

#### 10.1.3 Monitorización de Espacio en Disco

```powershell
# Ver espacio usado por Docker
docker system df

# Limpiar recursos no usados
docker system prune -a --volumes
```

#### 10.1.4 Revisión de Logs

**Tareas semanales:**
1. Revisar logs de errores
2. Analizar patrones de acceso
3. Detectar intentos de intrusión
4. Verificar rendimiento

### 10.2 Seguridad Continua

#### 10.2.1 Actualización de Contraseñas

**Cambiar contraseñas periódicamente:**

```bash
# Cambiar contraseña HTTP Basic
htpasswd /etc/apache2/auth/.htpasswd ae_ho

# Cambiar contraseña MySQL (dentro del contenedor)
docker exec -it mysql_ho mysql -u root -p
ALTER USER 'root'@'%' IDENTIFIED BY 'nueva-contraseña-segura';
```

**Actualizar en archivos de configuración:**
- `docker-compose.yml` (MySQL)
- `Conexion_DB.php` (PHP)

#### 10.2.2 Auditoría de Seguridad

**Herramientas recomendadas:**

1. **Nikto** - Escáner de vulnerabilidades web
```bash
nikto -h https://app-ho.local
```

2. **OWASP ZAP** - Pruebas de penetración
```bash
docker run -t owasp/zap2docker-stable zap-baseline.py -t https://app-ho.local
```

3. **Lynis** - Auditoría de sistema
```bash
docker run --rm -v /:/rootfs:ro --net=host cisofy/lynis audit system
```

#### 10.2.3 Análisis de Vulnerabilidades

**Escanear imágenes Docker:**

```powershell
# Con Trivy
docker run --rm -v /var/run/docker.sock:/var/run/docker.sock aquasec/trivy image ej_login_web
```

#### 10.2.4 Configuración de fail2ban

**Instalar y configurar:**

```bash
apt-get install fail2ban

# Configurar para Apache
nano /etc/fail2ban/jail.local
```

**Ejemplo de configuración:**

```ini
[apache-auth]
enabled = true
port = http,https
filter = apache-auth
logpath = /var/log/apache2/app-ho-ssl-error.log
maxretry = 3
bantime = 3600
```

### 10.3 Optimización de Rendimiento

#### 10.3.1 Caché de Apache

**mod_cache + mod_cache_disk:**

```apache
<IfModule mod_cache.c>
    CacheEnable disk /
    CacheRoot /var/cache/apache2/mod_cache_disk
    CacheDirLevels 2
    CacheDirLength 1
</IfModule>
```

#### 10.3.2 Compresión con mod_deflate

```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript
</IfModule>
```

#### 10.3.3 Optimización de MySQL

**Ajustar parámetros:**

```ini
# En my.cnf o docker-compose.yml
[mysqld]
max_connections = 200
innodb_buffer_pool_size = 256M
query_cache_size = 32M
```

#### 10.3.4 Monitorización de Rendimiento

```powershell
# Ver estadísticas de Docker en tiempo real
docker stats

# Límites de recursos (docker-compose.yml)
services:
  web:
    deploy:
      resources:
        limits:
          cpus: '1.0'
          memory: 512M
```

### 10.4 Documentación

#### 10.4.1 Mantener Documentación Actualizada

- Registrar cambios de configuración
- Documentar incidentes y soluciones
- Actualizar diagramas de arquitectura
- Mantener un changelog

#### 10.4.2 Changelog Ejemplo

```markdown
## [2.0.0] - 2025-10-21
### Added
- Dockerización completa
- Certificado SSL autofirmado
- Autenticación HTTP Basic
- Documentación completa

### Changed
- Host de base de datos de 'localhost' a 'mysql'

### Security
- Implementadas cabeceras de seguridad
- Forzado HTTPS
- Deshabilitados protocolos SSL/TLS obsoletos
```

### 10.5 Disaster Recovery

#### 10.5.1 Plan de Recuperación

**Componentes a respaldar:**
1. Base de datos MySQL
2. Certificados SSL
3. Archivos de configuración
4. Aplicación (si hay cambios)

**Proceso de recuperación:**

```powershell
# 1. Restaurar configuración
git clone <repositorio>

# 2. Restaurar certificados
cp backups/ssl/* apache-config/ssl/

# 3. Iniciar contenedores
docker-compose up -d

# 4. Restaurar base de datos
docker exec -i mysql_ho mysql -u root -p ej_login < backup.sql
```

#### 10.5.2 Pruebas de Recuperación

**Realizar pruebas trimestrales:**
1. Simular fallo completo
2. Restaurar desde backups
3. Verificar funcionalidad
4. Documentar el proceso

### 10.6 Uso en Producción

#### 10.6.1 Cambios Necesarios para Producción

1. **Contraseñas seguras**
   - Usar generadores de contraseñas
   - Almacenar en variables de entorno o secretos

2. **Certificado válido**
   - Usar Let's Encrypt o CA comercial
   - Renovación automática

3. **Dominio real**
   - Registrar dominio
   - Configurar DNS

4. **Desactivar display_errors en PHP**
   ```php
   display_errors = Off
   log_errors = On
   ```

5. **Cifrar contraseñas en BD**
   ```php
   $hashed_password = password_hash($password, PASSWORD_DEFAULT);
   ```

6. **Implementar WAF (Web Application Firewall)**
   - ModSecurity con Apache
   - Cloudflare

7. **CDN para archivos estáticos**
   - Cloudflare
   - AWS CloudFront

### 10.7 Checklist de Mantenimiento

#### Diario
- [ ] Revisar logs de errores
- [ ] Verificar que los servicios estén activos

#### Semanal
- [ ] Analizar logs con GoAccess
- [ ] Revisar espacio en disco
- [ ] Verificar backups automáticos

#### Mensual
- [ ] Actualizar imágenes Docker
- [ ] Revisar y actualizar dependencias
- [ ] Análisis de seguridad
- [ ] Revisar certificados (caducidad)

#### Trimestral
- [ ] Auditoría de seguridad completa
- [ ] Prueba de disaster recovery
- [ ] Optimización de rendimiento
- [ ] Actualización de documentación

#### Anual
- [ ] Renovar certificados SSL
- [ ] Revisar arquitectura completa
- [ ] Planificación de actualizaciones mayores

---

## 📝 CONCLUSIÓN

Este proyecto ha logrado desplegar exitosamente una aplicación web PHP con sistema de login en un entorno Docker profesional, cumpliendo con todos los requisitos de seguridad, configuración y documentación solicitados.

**Logros principales:**
✅ Aplicación dockerizada con Apache y MySQL  
✅ Sitio virtual configurado con dominio personalizado  
✅ Autenticación HTTP Basic implementada  
✅ Certificado SSL configurado para HTTPS  
✅ Medidas de seguridad robustas implementadas  
✅ Sistema de logs y monitorización establecido  
✅ Documentación completa y detallada  

**Empresa:** Empresa_HO (Hector Olivera)  
**Proyecto:** Despliegue de Aplicaciones Web  
**Fecha:** Octubre 2025  
**Estado:** ✅ Completado

---

**Fin de la documentación**
