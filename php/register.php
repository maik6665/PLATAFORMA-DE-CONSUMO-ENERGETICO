<?php
// php/register.php
require_once __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validaciones básicas
    if (empty($nombre) || empty($email) || empty($password)) {
        die('Faltan datos obligatorios.');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Email inválido.');
    }

    // Hashear la contraseña
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Preparar inserción (consulta preparada)
        $sql = "INSERT INTO users (nombre, email, password_hash) VALUES (:nombre, :email, :password_hash) RETURNING id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre' => $nombre,
            ':email' => $email,
            ':password_hash' => $password_hash
        ]);

        // Obtener id del usuario nuevo
        $row = $stmt->fetch();
        $newUserId = $row['id'] ?? null;

        // Opcional: iniciar sesión (crear sesión PHP)
        session_start();
        $_SESSION['user_id'] = $newUserId;
        $_SESSION['user_name'] = $nombre;

        // Redirigir a dashboard (puedes usar una página que lea la sesión)
        header('Location: ../dashboard.html');
        exit;
    } catch (PDOException $e) {
        // Si el email ya existe, Postgres lanzará error por UNIQUE
        if (strpos($e->getMessage(), 'unique') !== false || strpos($e->getMessage(), 'duplicate key') !== false) {
            die('El correo ya está registrado. Intenta iniciar sesión.');
        }
        // En desarrollo: ver el mensaje
        die('Error en registro: ' . $e->getMessage());
    }
} else {
    die('Método no permitido.');
}
