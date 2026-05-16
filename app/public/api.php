<?php
require 'config.php';
checkAuth(); // Solo usuarios logueados

$action = $_POST['action'] ?? '';
$pdo = getDBConnection();
$user_id = $_SESSION['user_id'];

if ($action === 'add_password') {
    $service = $_POST['service'];
    $svc_user = $_POST['svc_user'];
    $svc_pass = $_POST['svc_pass'];

    // ENCRYPTAR LA CONTRASEÑA
    $enc = encryptData($svc_pass, ENCRYPTION_KEY);

    $stmt = $pdo->prepare("INSERT INTO vault (user_id, service_name, service_user, service_pass_encrypted, iv) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $service, $svc_user, $enc['encrypted'], $enc['iv']]);

    echo json_encode(['success' => true]);

} elseif ($action === 'get_passwords') {
    $stmt = $pdo->prepare("SELECT * FROM vault WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $passwords = $stmt->fetchAll();

    // Desencriptar para mostrar (solo en memoria)
    foreach ($passwords as &$pass) {
        $pass['service_pass'] = decryptData($pass['service_pass_encrypted'], $pass['iv'], ENCRYPTION_KEY);
        unset($pass['service_pass_encrypted']); // No enviar la versión encriptada al frontend
        unset($pass['iv']);
    }

    echo json_encode(['success' => true, 'data' => $passwords]);

} elseif ($action === 'delete_password') {
    $id = $_POST['id'];
    // Verificar que pertenece al usuario
    $stmt = $pdo->prepare("DELETE FROM vault WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    echo json_encode(['success' => true]);
}

// CÁLCULO DE AHORRO DE PAPEL
// Lógica: 1 contraseña guardada = 0.5 gramos de papel ahorrado (aprox media hoja impresa)
elseif ($action === 'get_stats') {
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM vault WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $total = $stmt->fetch()['total'];

    $grams_saved = $total * 0.5;
    $trees_saved = $total / 10000; // 1 arbol = ~10000 hojas aprox

    echo json_encode([
        'success' => true,
        'total_passwords' => $total,
        'paper_saved_grams' => $grams_saved,
        'trees_saved' => number_format($trees_saved, 5)
    ]);
}
?>
