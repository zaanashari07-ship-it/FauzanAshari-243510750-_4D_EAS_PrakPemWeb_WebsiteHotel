<?php
// api/users.php
require_once '../config/database.php';

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true);

switch($action) {
    case 'register':
        register($pdo, $input);
        break;
    case 'login':
        login($pdo, $input);
        break;
    case 'get':
        getUser($pdo, $_GET['id'] ?? null);
        break;
    case 'update':
        updateUser($pdo, $input);
        break;
    case 'list':
        listUsers($pdo);
        break;
    default:
        sendResponse(false, null, 'Invalid action');
}

function register($pdo, $data) {
    $name = trim($data['name'] ?? '');
    $email = trim(strtolower($data['email'] ?? ''));
    $password = $data['password'] ?? '';
    $role = $data['role'] ?? 'user';

    if (empty($name) || empty($email) || empty($password)) {
        sendResponse(false, null, 'Semua field harus diisi');
    }

    if (strlen($password) < 6) {
        sendResponse(false, null, 'Password minimal 6 karakter');
    }

    // Cek email sudah terdaftar
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        sendResponse(false, null, 'Email sudah terdaftar');
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $success = $stmt->execute([$name, $email, $hashedPassword, $role]);

    if ($success) {
        $userId = $pdo->lastInsertId();
        sendResponse(true, ['id' => $userId, 'name' => $name, 'email' => $email, 'role' => $role], 'Registrasi berhasil');
    } else {
        sendResponse(false, null, 'Registrasi gagal');
    }
}

function login($pdo, $data) {
    $email = trim(strtolower($data['email'] ?? ''));
    $password = $data['password'] ?? '';

    if (empty($email) || empty($password)) {
        sendResponse(false, null, 'Email dan password harus diisi');
    }

    $stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        sendResponse(false, null, 'Email tidak ditemukan');
    }

    if (!password_verify($password, $user['password'])) {
        sendResponse(false, null, 'Password salah');
    }

    unset($user['password']);
    sendResponse(true, $user, 'Login berhasil');
}

function getUser($pdo, $id) {
    if (!$id) {
        sendResponse(false, null, 'ID user diperlukan');
    }

    $stmt = $pdo->prepare("SELECT id, name, email, role, created_at FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if ($user) {
        sendResponse(true, $user, 'Data user ditemukan');
    } else {
        sendResponse(false, null, 'User tidak ditemukan');
    }
}

function updateUser($pdo, $data) {
    $id = $data['id'] ?? null;
    $name = trim($data['name'] ?? '');
    $email = trim(strtolower($data['email'] ?? ''));
    $role = $data['role'] ?? 'user';

    if (!$id || empty($name) || empty($email)) {
        sendResponse(false, null, 'Data tidak lengkap');
    }

    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
    $success = $stmt->execute([$name, $email, $role, $id]);

    if ($success) {
        sendResponse(true, null, 'User berhasil diupdate');
    } else {
        sendResponse(false, null, 'Gagal update user');
    }
}

function listUsers($pdo) {
    $stmt = $pdo->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
    sendResponse(true, $users, 'Data user berhasil dimuat');
}
?>