<?php
require 'config.php';

$action = $_POST['action'] ?? '';

if ($action === 'register') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hashear contraseña de acceso
    $hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
        $stmt->execute([$username, $hash]);
        echo json_encode(['success' => true, 'message' => 'Usuario registrado. Ahora inicia sesión.']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'El usuario ya existe o error de BD.']);
    }

} elseif ($action === 'login') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            echo json_encode(['success' => true, 'redirect' => 'dashboard.php']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Credenciales incorrectas.']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error de servidor.']);
    }
} elseif ($action === 'logout') {
    session_destroy();
    echo json_encode(['success' => true, 'redirect' => 'index.php']);
}
?>
