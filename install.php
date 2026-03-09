<?php
/**
 * Script de instalación automática para el Sistema de Turnos.
 * Ejecutar mediante consola: php install.php
 * O abrir en el navegador localmente.
 */

require 'app/config/config.php';

echo "<h2>🔧 Instalador de Base de Datos - Sistema de Turnos</h2>";

try {
    // Conectarse a MySQL Server (sin elegir DB aún)
    $dsn = "mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET;
    // Si usas Docker con bridge, u otro puerto, el PDO asume configuración estándar
    if(defined('DB_PORT')) {
        $dsn .= ";port=" . DB_PORT;
    }
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Crear la base de datos si no existe
    $dbName = DB_NAME;
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "1. Base de datos '$dbName' verificada/creada exitosamente.<br>";

    // 2. Conectarse a esa BD específica
    $pdo->exec("USE `$dbName`");

    // 3. Crear las tablas principales a partir de nuestro SCHEMA
    $query = "
    CREATE TABLE IF NOT EXISTS turnos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        dni VARCHAR(20) NOT NULL,
        nombre VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        telefono VARCHAR(20) NOT NULL,
        fecha DATE NOT NULL,
        hora TIME NOT NULL,
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_fecha_hora (fecha, hora),
        INDEX idx_dni (dni)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    $pdo->exec($query);
    echo "2. Tabla 'turnos' asegurada y actualizada (sin estado ni servicios).<br>";

    // Extra: Podrías insertar usuarios administradores aquí si en un futuro 
    // cambias el login fijo ('admin', '1234') por contraseñas en Hash BCRYPT.

    echo "<h3 style='color:green'>✅ ¡Instalación Completada Satisfactoriamente!</h3>";
    echo "<p>Ya puede iniciar su servidor web apuntando a la carpeta /public.</p>";

} catch (PDOException $e) {
    echo "<h3 style='color:red'>❌ Error Durante la Instalación:</h3>";
    echo "<pre>" . $e->getMessage() . "</pre>";
    echo "<p>Por favor revise las contraseñas en app/config/config.php</p>";
}
