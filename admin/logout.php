<?php
require_once '../config/database.php';

try {
    // Generar el hash exacto en tu versión actual de PHP para la contraseña 'admin123'
    $password_segura = password_hash('admin123', PASSWORD_DEFAULT);
    
    // Limpiar la tabla e insertar el usuario limpio
    $pdo->exec("TRUNCATE TABLE admins");
    
    $stmt = $pdo->prepare("INSERT INTO admins (usuario, password, nombre) VALUES (:usuario, :password, :nombre)");
    $stmt->execute([
        ':usuario'  => 'admin',
        ':password' => $password_segura,
        ':nombre'   => 'Administrador General'
    ]);
    
    echo "<h1>¡Usuario restablecido con éxito, papu!</h1>";
    echo "<p>El hash generado en tu servidor es: <code>" . $password_segura . "</code></p>";
    echo "<p><a href='login.php'>Ir al Login e intentar entrar</a></p>";

} catch (\PDOException $e) {
    echo "<h1>Error crítico:</h1>" . $e->getMessage();
}