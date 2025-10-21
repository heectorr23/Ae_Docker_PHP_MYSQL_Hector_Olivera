#!/bin/bash
# Script de configuración para la aplicación HO
# Este script genera los certificados SSL y el archivo de autenticación

echo "==================================================================="
echo "  Setup Script - Aplicación HO (Hector Olivera)"
echo "==================================================================="
echo ""

# Crear directorios necesarios
echo "[1/4] Creando directorios necesarios..."
mkdir -p apache-config/ssl
mkdir -p apache-config/auth

# Generar certificado SSL autofirmado
echo ""
echo "[2/4] Generando certificado SSL autofirmado..."
echo "Información del certificado:"
echo "  - País: ES"
echo "  - Estado/Provincia: Madrid"
echo "  - Ciudad: Madrid"
echo "  - Organización: Empresa_HO"
echo "  - Email: empresa_ho@somewhere.com"
echo "  - Common Name: app-ho.local"
echo ""

openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
    -keyout apache-config/ssl/app-ho.key \
    -out apache-config/ssl/app-ho.crt \
    -subj "/C=ES/ST=Madrid/L=Madrid/O=Empresa_HO/OU=IT Department/CN=app-ho.local/emailAddress=empresa_ho@somewhere.com"

if [ $? -eq 0 ]; then
    echo "✓ Certificado SSL generado correctamente"
    echo "  - Certificado: apache-config/ssl/app-ho.crt"
    echo "  - Clave privada: apache-config/ssl/app-ho.key"
else
    echo "✗ Error al generar el certificado SSL"
    exit 1
fi

# Crear archivo de contraseñas para autenticación básica
echo ""
echo "[3/4] Creando archivo de autenticación básica..."
echo "Usuario: ae_ho"
echo "Contraseña: 1234"
echo ""

# Verificar si htpasswd está disponible
if command -v htpasswd &> /dev/null; then
    htpasswd -bc apache-config/auth/.htpasswd ae_ho 1234
    echo "✓ Archivo .htpasswd creado correctamente"
else
    # Alternativa si htpasswd no está disponible
    echo "htpasswd no encontrado, generando hash con openssl..."
    HASH=$(openssl passwd -apr1 1234)
    echo "ae_ho:$HASH" > apache-config/auth/.htpasswd
    echo "✓ Archivo .htpasswd creado correctamente (usando openssl)"
fi

# Establecer permisos
echo ""
echo "[4/4] Estableciendo permisos..."
chmod 600 apache-config/ssl/app-ho.key
chmod 644 apache-config/ssl/app-ho.crt
chmod 644 apache-config/auth/.htpasswd

echo ""
echo "==================================================================="
echo "  ✓ Configuración completada exitosamente"
echo "==================================================================="
echo ""
echo "Próximos pasos:"
echo "  1. Añadir 'app-ho.local' a tu archivo hosts:"
echo "     Windows: C:\\Windows\\System32\\drivers\\etc\\hosts"
echo "     Linux/Mac: /etc/hosts"
echo "     Añadir línea: 127.0.0.1    app-ho.local"
echo ""
echo "  2. Construir y ejecutar los contenedores Docker:"
echo "     docker-compose up -d --build"
echo ""
echo "  3. Inicializar la base de datos (primera vez):"
echo "     Acceder a: https://app-ho.local/configuracion.php"
echo ""
echo "  4. Acceder a la aplicación:"
echo "     URL: https://app-ho.local"
echo "     Usuario: ae_ho"
echo "     Contraseña: 1234"
echo ""
echo "==================================================================="
