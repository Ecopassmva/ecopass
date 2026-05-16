<?php
session_start();

// Configuración de Base de Datos (viene de Docker)
define('DB_HOST', getenv('DB_HOST') ?: 'db');
define('DB_NAME', getenv('DB_NAME') ?: 'ecopass_db');
define('DB_USER', getenv('DB_USER') ?: 'ecopass_user');
define('DB_PASS', getenv('DB_PASSWORD') ?: '');

// CLAVE DE ENCRYPTACIÓN (En producción, esto debe ser muy segura y única por usuario)
// Para este proyecto educativo, la usamos globalmente desde una variable de entorno o constante
define('ENCRYPTION_KEY', '@3c0p4ss1357924680');

// Conexión PDO
function getDBConnection() {
    try {
        $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (\PDOException $e) {
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }
}

// Función para Encriptar (AES-256-CBC)
function encryptData($data, $key) {
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
    $encrypted = openssl_encrypt($data, 'aes-256-cbc', $key, 0, $iv);
    return [
        'encrypted' => base64_encode($encrypted),
        'iv' => base64_encode($iv)
    ];
}

// Función para Desencriptar
function decryptData($encryptedData, $iv, $key) {
    $raw_iv = base64_decode($iv);
    $raw_enc = base64_decode($encryptedData);
    return openssl_decrypt($raw_enc, 'aes-256-cbc', $key, 0, $raw_iv);
}

// Verificar si el usuario está logueado
function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
}
?>
