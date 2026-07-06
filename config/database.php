<?php
// Credenciales de acceso de la Base de Datos Relacional
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hospital_db');

try {
    // Configuración avanzada de PDO para máxima seguridad
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Captura errores de SQL como excepciones
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Devuelve registros como arreglos asociativos
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Desactiva la emulación para prevenir Inyecciones SQL de raíz
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci" // Forzar codificación universal
    ];
    
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS, $options);
} catch (\PDOException $e) {
    // Registra el error internamente en los logs y bloquea la salida visual para no revelar credenciales por accidente
    error_log($e->getMessage());
    die("Error crítico del sistema: No se pudo establecer una conexión segura con el almacén de datos.");
}