<?php
$host = 'localhost';
$db = 'login_system';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Error de conexión: " . $e->getMessage());
}

// Función para generar ID de 16 dígitos
function generarIdUnico($pdo) {
    do {
        // Generar 16 números aleatorios
        $id = '';
        for ($i = 0; $i < 16; $i++) {
            $id .= rand(0, 9);
        }
        
        // Verificar si ya existe
        $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $existe = $stmt->fetch();
    } while ($existe); // Repetir si ya existe
    
    return $id;
}
?>