# 🚀 Guía Rápida de Instalación - Aplicación HO

## ⚠️ PASOS OBLIGATORIOS ANTES DE INICIAR

### Paso 1: Generar Certificados SSL y Archivo de Autenticación

Como la ejecución de scripts PowerShell está deshabilitada, debes ejecutar los comandos manualmente.

#### Opción A: Usar Git Bash (Recomendado)

Si tienes Git para Windows instalado:

1. **Abrir Git Bash** en la carpeta del proyecto
2. **Ejecutar:**
   ```bash
   bash setup.sh
   ```

#### Opción B: Comandos Manuales en PowerShell

1. **Generar certificado SSL con OpenSSL:**

   Si tienes Git instalado, OpenSSL está en: `C:\Program Files\Git\usr\bin\openssl.exe`

   ```powershell
   & "C:\Program Files\Git\usr\bin\openssl.exe" req -x509 -nodes -days 365 -newkey rsa:2048 -keyout "apache-config\ssl\app-ho.key" -out "apache-config\ssl\app-ho.crt" -subj "/C=ES/ST=Madrid/L=Madrid/O=Empresa_HO/OU=IT Department/CN=app-ho.local/emailAddress=empresa_ho@somewhere.com"
   ```

2. **Generar archivo de autenticación (.htpasswd):**

   ```powershell
   $password = "1234"
   $hash = & "C:\Program Files\Git\usr\bin\openssl.exe" passwd -apr1 $password
   "ae_ho:$hash" | Out-File -FilePath "apache-config\auth\.htpasswd" -Encoding ASCII -NoNewline
   ```

#### Opción C: Usar Docker para Generar los Archivos

Si no tienes OpenSSL instalado:

```powershell
# Generar certificado SSL
docker run --rm -v ${PWD}/apache-config/ssl:/certs alpine/openssl req -x509 -nodes -days 365 -newkey rsa:2048 -keyout /certs/app-ho.key -out /certs/app-ho.crt -subj "/C=ES/ST=Madrid/L=Madrid/O=Empresa_HO/OU=IT Department/CN=app-ho.local/emailAddress=empresa_ho@somewhere.com"

# Generar .htpasswd
docker run --rm -v ${PWD}/apache-config/auth:/auth httpd:2.4-alpine htpasswd -cBb /auth/.htpasswd ae_ho 1234
```

### Paso 2: Modificar el Archivo Hosts

**Debes tener permisos de administrador para este paso.**

1. **Abrir Notepad como Administrador:**
   - Buscar "Notepad" en el menú inicio
   - Clic derecho → "Ejecutar como administrador"

2. **Abrir el archivo hosts:**
   - Archivo → Abrir
   - Navegar a: `C:\Windows\System32\drivers\etc`
   - Cambiar filtro a "Todos los archivos (*.*)"
   - Abrir `hosts`

3. **Añadir la siguiente línea al final:**
   ```
   127.0.0.1    app-ho.local
   ```

4. **Guardar y cerrar**

### Paso 3: Construir e Iniciar los Contenedores Docker

```powershell
# Construir las imágenes
docker-compose build

# Iniciar los contenedores en segundo plano
docker-compose up -d

# Ver el estado
docker-compose ps
```

**Debes ver algo como:**
```
NAME          SERVICE     STATUS              PORTS
apache_ho     web         Up 10 seconds       0.0.0.0:80->80/tcp, 0.0.0.0:443->443/tcp
mysql_ho      mysql       Up 15 seconds       0.0.0.0:3306->3306/tcp
```

### Paso 4: Verificar los Logs

```powershell
# Ver todos los logs
docker-compose logs -f
```

Presiona `Ctrl+C` para salir de los logs.

### Paso 5: Inicializar la Base de Datos (PRIMERA VEZ)

1. **Abrir navegador y acceder a:**
   ```
   https://app-ho.local/configuracion.php
   ```

2. **Aceptar el certificado autofirmado:**
   - Chrome: Clic en "Avanzado" → "Acceder a app-ho.local (no seguro)"
   - Firefox: Clic en "Avanzado" → "Aceptar el riesgo y continuar"
   - Edge: Clic en "Avanzado" → "Continuar a app-ho.local (no seguro)"

3. **Introducir credenciales de autenticación HTTP:**
   - Usuario: `ae_ho`
   - Contraseña: `1234`

4. **La base de datos se creará automáticamente**

### Paso 6: Acceder a la Aplicación

**URL:** https://app-ho.local

**Credenciales de autenticación HTTP:**
- Usuario: `ae_ho`
- Contraseña: `1234`

**Funcionalidades disponibles:**
- **Login:** https://app-ho.local/login.php
- **Registro:** https://app-ho.local/registro.htm
- **Listado de usuarios:** https://app-ho.local/listado.php

---

## 🔧 Comandos Útiles

### Ver logs en tiempo real
```powershell
docker-compose logs -f
```

### Reiniciar los servicios
```powershell
docker-compose restart
```

### Detener los servicios
```powershell
docker-compose stop
```

### Eliminar todo (contenedores y volúmenes)
```powershell
docker-compose down -v
```

### Acceder al contenedor web
```powershell
docker exec -it apache_ho bash
```

### Acceder a MySQL
```powershell
docker exec -it mysql_ho mysql -u root -p
# Contraseña: super-secret-password
```

---

## 📊 Verificaciones

### Comprobar que HTTPS funciona
```powershell
curl -Ik https://app-ho.local
```

### Comprobar redirección HTTP → HTTPS
```powershell
curl -I http://app-ho.local
```
Debe devolver `301 Moved Permanently`

### Ver estadísticas de contenedores
```powershell
docker stats
```

---

## 🐛 Solución de Problemas

### Problema: No puedo acceder a app-ho.local

**Verificar:**
1. El archivo hosts está correctamente modificado
2. Los contenedores están corriendo: `docker-compose ps`
3. No hay otros servicios usando los puertos 80/443

### Problema: Error de conexión a la base de datos

**Solución:**
```powershell
# Reiniciar los servicios
docker-compose restart

# Si persiste, recrear desde cero
docker-compose down -v
docker-compose up -d
```

### Problema: El navegador dice que el sitio no es seguro

**Esto es normal con certificados autofirmados.** Acepta la excepción de seguridad.

### Problema: Puerto 80 o 443 en uso

**Verificar qué proceso lo usa:**
```powershell
netstat -ano | findstr :80
netstat -ano | findstr :443
```

**Detener IIS si está corriendo:**
```powershell
Stop-Service -Name "W3SVC"
```

---

## 📚 Documentación Completa

Para documentación técnica detallada, ver:
- **DOCUMENTACION.md** - Documentación completa del proyecto
- **README.md** - Información general

---

## ✅ Checklist de Instalación

- [ ] Certificado SSL generado (`apache-config\ssl\app-ho.crt` y `app-ho.key`)
- [ ] Archivo .htpasswd creado (`apache-config\auth\.htpasswd`)
- [ ] Archivo hosts modificado (127.0.0.1 app-ho.local)
- [ ] Contenedores construidos (`docker-compose build`)
- [ ] Contenedores iniciados (`docker-compose up -d`)
- [ ] Base de datos inicializada (acceder a `/configuracion.php`)
- [ ] Aplicación accesible en https://app-ho.local

---

**¡Listo para usar! 🎉**
