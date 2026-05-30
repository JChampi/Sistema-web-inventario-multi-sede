<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../core/Database.php';

$db = new Database();
$hash = password_hash('Admin123', PASSWORD_DEFAULT);

$db->query("UPDATE usuarios SET password_hash = :hash WHERE email = 'admin@empresa.com'");
$db->bind(':hash', $hash);

if ($db->execute()) {
    echo "<h1 style='color: green;'>¡Contraseña actualizada con éxito!</h1>";
    echo "<p>La contraseña para <b>admin@empresa.com</b> ahora es: <b>Admin123</b></p>";
    echo "<a href='".BASE_URL."'>Volver al Login</a>";
} else {
    echo "Hubo un error al actualizar la contraseña.";
}
