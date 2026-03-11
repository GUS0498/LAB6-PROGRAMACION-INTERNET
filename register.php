<?php
session_start();
require 'db.php';

function validarCelular($celular) {
    return preg_match('/^[+]?[0-9]{10,15}$|^[0-9]{2,3}[- ]?[0-9]{4}[- ]?[0-9]{4}$/', $celular);
}

function validarContrasena($password) {
    if (strlen($password) < 6 || strlen($password) > 12) {
        return false;
    }
    if (!preg_match('/[A-Z]/', $password)) {
        return false;
    }
    if (!preg_match('/[0-9]/', $password)) {
        return false;
    }
    if (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
        return false;
    }
    return true;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $carnet = trim($_POST['carnet']);
    $email_o_celular = trim($_POST['email_o_celular']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    $errors = [];
    
    // Validar usuario
    if (empty($username)) {
        $errors[] = "El nombre de usuario es requerido";
    }
    
    // Validar carnet
    if (empty($carnet)) {
        $errors[] = "El carnet de identidad es requerido";
    } elseif (!preg_match('/^[0-9]+$/', $carnet)) {
        $errors[] = "El carnet debe contener solo números";
    }
    
    // Validar email o celular
    if (empty($email_o_celular)) {
        $errors[] = "El email o número de celular es requerido";
    } else {
        $es_email = filter_var($email_o_celular, FILTER_VALIDATE_EMAIL);
        $es_celular = validarCelular($email_o_celular);
        
        if (!$es_email && !$es_celular) {
            $errors[] = "Debes ingresar un email válido o un número de celular válido";
        }
    }
    
    // Validar contraseña
    if (empty($password)) {
        $errors[] = "La contraseña es requerida";
    } elseif (!validarContrasena($password)) {
        $errors[] = "La contraseña debe tener: 6-12 caracteres, mayúscula, número y carácter especial";
    }
    
    // Confirmar contraseña
    if ($password != $confirm_password) {
        $errors[] = "Las contraseñas no coinciden";
    }
    
    // Verificar si ya existe
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email_o_celular = ?");
        $stmt->execute([$username, $email_o_celular]);
        
        if ($stmt->rowCount() > 0) {
            $errors[] = "El nombre de usuario o email/celular ya está registrado";
        }
    }
    
    // Guardar en BD
    if (empty($errors)) {
        // Generar ID único de 16 dígitos
        $id = generarIdUnico($pdo);
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO users (id, username, carnet, email_o_celular, password) VALUES (?, ?, ?, ?, ?)");
        
        try {
            $stmt->execute([$id, $username, $carnet, $email_o_celular, $hash]);
            $_SESSION['success'] = "✅ ¡Registro exitoso! Tu ID es: " . $id;
            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            $errors[] = "❌ Error en el registro: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container { 
            background: white; 
            padding: 40px; 
            max-width: 500px; 
            width: 100%;
            border-radius: 10px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1); 
        }
        h1 { text-align: center; color: #333; margin-bottom: 30px; }
        input, select { 
            width: 100%; 
            padding: 12px; 
            margin: 10px 0; 
            border: 2px solid #e0e0e0; 
            border-radius: 5px; 
            font-size: 16px;
        }
        input:focus { border-color: #667eea; outline: none; }
        button { 
            width: 100%; 
            padding: 12px; 
            background: #667eea; 
            color: white; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
        }
        button:hover { background: #5a67d8; }
        .error-box { 
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .success-box { 
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .links { text-align: center; margin-top: 20px; }
        .links a { color: #667eea; text-decoration: none; }
        .links a:hover { text-decoration: underline; }
        label { font-weight: bold; color: #555; display: block; margin-top: 10px; }
        .id-preview {
            background: #e8f4fd;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            text-align: center;
            font-family: monospace;
            font-size: 18px;
            color: #0066cc;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Crear Cuenta</h1>
        
        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <?php foreach ($errors as $error): ?>
                    <p>❌ <?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="success-box">
                <?php echo $_SESSION['success']; ?>
                <?php unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <label>👤 Nombre de Usuario</label>
            <input type="text" name="username" placeholder="Ej: juan_perez" required>
            
            <label>🆔 Carnet de Identidad</label>
            <input type="text" name="carnet" placeholder="Ej: 12345678" required>
            
            <label>📧 Email o 📱 Celular</label>
            <input type="text" name="email_o_celular" placeholder="Ej: correo@email.com o 71234567" required>
            
            <label>🔒 Contraseña</label>
            <input type="password" name="password" placeholder="6-12 caracteres, mayúscula, número, especial" required>
            
            <label>🔒 Confirmar Contraseña</label>
            <input type="password" name="confirm_password" placeholder="Repite tu contraseña" required>
            
            <div class="id-preview">
                ⚡ Tu ID será generado automáticamente (16 dígitos)
            </div>
            
            <button type="submit">📝 Registrarse</button>
        </form>
        
        <div class="links">
            <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
        </div>
    </div>
</body>
</html>