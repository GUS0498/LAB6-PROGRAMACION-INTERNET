<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Procesar actualización de datos
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar'])) {
    $nuevo_carnet = trim($_POST['carnet']);
    $nuevo_email = trim($_POST['email_o_celular']);
    
    $errors = [];
    
    // Validar carnet
    if (empty($nuevo_carnet)) {
        $errors[] = "El carnet es requerido";
    } elseif (!preg_match('/^[0-9]+$/', $nuevo_carnet)) {
        $errors[] = "El carnet debe contener solo números";
    }
    
    // Validar email/celular
    if (empty($nuevo_email)) {
        $errors[] = "El email o celular es requerido";
    }
    
    // Actualizar si no hay errores
    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE users SET carnet = ?, email_o_celular = ? WHERE id = ?");
        if ($stmt->execute([$nuevo_carnet, $nuevo_email, $_SESSION['user_id']])) {
            $success = "✅ Datos actualizados correctamente";
        } else {
            $errors[] = "❌ Error al actualizar";
        }
    }
}

// Obtener información del usuario
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .welcome-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .welcome-card h2 {
            color: #333;
            font-size: 28px;
        }
        
        .id-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 10px;
            font-size: 24px;
            font-family: monospace;
            letter-spacing: 3px;
            margin: 15px 0;
        }
        
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .card h3 {
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        .info-item {
            margin-bottom: 15px;
        }
        
        .info-label {
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
        }
        
        .info-value {
            color: #333;
            font-size: 18px;
            font-weight: bold;
            word-break: break-all;
            background: #f8f9fa;
            padding: 8px;
            border-radius: 5px;
        }
        
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 16px;
        }
        
        input:focus {
            border-color: #667eea;
            outline: none;
        }
        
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
        }
        
        button:hover {
            background: #5a67d8;
        }
        
        .logout-btn {
            display: inline-block;
            padding: 12px 30px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 20px;
        }
        
        .logout-btn:hover {
            background: #c82333;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
        
        @media (max-width: 768px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="welcome-card">
            <h2>¡Bienvenido, <?php echo htmlspecialchars($user['username']); ?>!</h2>
            <div class="id-badge">
                🆔 <?php echo $user['id']; ?>
            </div>
        </div>
        
        <div class="grid-2">
            <!-- Tarjeta de Información Actual -->
            <div class="card">
                <h3>📋 Información Actual</h3>
                
                <div class="info-item">
                    <div class="info-label">ID (16 dígitos)</div>
                    <div class="info-value"><?php echo $user['id']; ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Usuario</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['username']); ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Carnet</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['carnet']); ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Email/Celular</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['email_o_celular']); ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Registro</div>
                    <div class="info-value"><?php echo date('d/m/Y H:i:s', strtotime($user['created_at'])); ?></div>
                </div>
            </div>
            
            <!-- Tarjeta de Actualización -->
            <div class="card">
                <h3>✏️ Actualizar Datos</h3>
                
                <?php if (isset($errors) && !empty($errors)): ?>
                    <?php foreach ($errors as $error): ?>
                        <div class="error">❌ <?php echo $error; ?></div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <?php if (isset($success)): ?>
                    <div class="success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <label>🆔 Carnet de Identidad</label>
                    <input type="text" name="carnet" value="<?php echo htmlspecialchars($user['carnet']); ?>" required>
                    
                    <label>📧 Email o Celular</label>
                    <input type="text" name="email_o_celular" value="<?php echo htmlspecialchars($user['email_o_celular']); ?>" required>
                    
                    <button type="submit" name="actualizar">Actualizar Datos</button>
                </form>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="logout.php" class="logout-btn">🔓 Cerrar Sesión</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>