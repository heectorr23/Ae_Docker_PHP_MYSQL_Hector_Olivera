# Script de configuración para Windows PowerShell
# Setup Script - Aplicación HO (Hector Olivera)

Write-Host "===================================================================" -ForegroundColor Cyan
Write-Host "  Setup Script - Aplicación HO (Hector Olivera)" -ForegroundColor Cyan
Write-Host "===================================================================" -ForegroundColor Cyan
Write-Host ""

# Crear directorios necesarios
Write-Host "[1/4] Creando directorios necesarios..." -ForegroundColor Yellow
New-Item -ItemType Directory -Force -Path "apache-config\ssl" | Out-Null
New-Item -ItemType Directory -Force -Path "apache-config\auth" | Out-Null
Write-Host "✓ Directorios creados" -ForegroundColor Green

# Generar certificado SSL autofirmado
Write-Host ""
Write-Host "[2/4] Generando certificado SSL autofirmado..." -ForegroundColor Yellow
Write-Host "Información del certificado:" -ForegroundColor Gray
Write-Host "  - País: ES" -ForegroundColor Gray
Write-Host "  - Estado/Provincia: Madrid" -ForegroundColor Gray
Write-Host "  - Ciudad: Madrid" -ForegroundColor Gray
Write-Host "  - Organización: Empresa_HO" -ForegroundColor Gray
Write-Host "  - Email: empresa_ho@somewhere.com" -ForegroundColor Gray
Write-Host "  - Common Name: app-ho.local" -ForegroundColor Gray
Write-Host ""

# Comprobar si OpenSSL está disponible
$opensslPath = $null
$opensslLocations = @(
    "C:\Program Files\Git\usr\bin\openssl.exe",
    "C:\Program Files (x86)\Git\usr\bin\openssl.exe",
    "openssl"
)

foreach ($location in $opensslLocations) {
    try {
        $test = Get-Command $location -ErrorAction Stop
        $opensslPath = $location
        break
    } catch {
        continue
    }
}

if ($opensslPath) {
    $subject = "/C=ES/ST=Madrid/L=Madrid/O=Empresa_HO/OU=IT Department/CN=app-ho.local/emailAddress=empresa_ho@somewhere.com"
    
    & $opensslPath req -x509 -nodes -days 365 -newkey rsa:2048 `
        -keyout "apache-config\ssl\app-ho.key" `
        -out "apache-config\ssl\app-ho.crt" `
        -subj $subject 2>&1 | Out-Null
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "✓ Certificado SSL generado correctamente" -ForegroundColor Green
        Write-Host "  - Certificado: apache-config\ssl\app-ho.crt" -ForegroundColor Gray
        Write-Host "  - Clave privada: apache-config\ssl\app-ho.key" -ForegroundColor Gray
    } else {
        Write-Host "✗ Error al generar el certificado SSL" -ForegroundColor Red
        Write-Host "Por favor, ejecuta manualmente:" -ForegroundColor Yellow
        Write-Host "openssl req -x509 -nodes -days 365 -newkey rsa:2048 -keyout apache-config\ssl\app-ho.key -out apache-config\ssl\app-ho.crt" -ForegroundColor White
    }
} else {
    Write-Host "✗ OpenSSL no encontrado" -ForegroundColor Red
    Write-Host "Por favor, instala Git para Windows o OpenSSL" -ForegroundColor Yellow
}

# Crear archivo de contraseñas para autenticación básica
Write-Host ""
Write-Host "[3/4] Creando archivo de autenticación básica..." -ForegroundColor Yellow
Write-Host "Usuario: ae_ho" -ForegroundColor Gray
Write-Host "Contraseña: 1234" -ForegroundColor Gray
Write-Host ""

# Generar hash de contraseña usando método compatible
if ($opensslPath) {
    $password = "1234"
    $hash = & $opensslPath passwd -apr1 $password
    "ae_ho:$hash" | Out-File -FilePath "apache-config\auth\.htpasswd" -Encoding ASCII -NoNewline
    Write-Host "✓ Archivo .htpasswd creado correctamente" -ForegroundColor Green
} else {
    Write-Host "✗ No se pudo crear el archivo .htpasswd automáticamente" -ForegroundColor Red
    Write-Host "Crea el archivo manualmente o usa Docker para generarlo" -ForegroundColor Yellow
}

# Información final
Write-Host ""
Write-Host "[4/4] Configuración completada" -ForegroundColor Yellow
Write-Host ""
Write-Host "===================================================================" -ForegroundColor Cyan
Write-Host "  ✓ Configuración completada" -ForegroundColor Green
Write-Host "===================================================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Próximos pasos:" -ForegroundColor Yellow
Write-Host ""
Write-Host "  1. Añadir 'app-ho.local' a tu archivo hosts:" -ForegroundColor White
Write-Host "     Archivo: C:\Windows\System32\drivers\etc\hosts" -ForegroundColor Gray
Write-Host "     Añadir línea: 127.0.0.1    app-ho.local" -ForegroundColor Cyan
Write-Host "     (Requiere permisos de administrador)" -ForegroundColor Gray
Write-Host ""
Write-Host "  2. Construir y ejecutar los contenedores Docker:" -ForegroundColor White
Write-Host "     docker-compose up -d --build" -ForegroundColor Cyan
Write-Host ""
Write-Host "  3. Inicializar la base de datos (primera vez):" -ForegroundColor White
Write-Host "     Acceder a: https://app-ho.local/configuracion.php" -ForegroundColor Cyan
Write-Host ""
Write-Host "  4. Acceder a la aplicación:" -ForegroundColor White
Write-Host "     URL: https://app-ho.local" -ForegroundColor Cyan
Write-Host "     Usuario: ae_ho" -ForegroundColor Cyan
Write-Host "     Contraseña: 1234" -ForegroundColor Cyan
Write-Host ""
Write-Host "===================================================================" -ForegroundColor Cyan
