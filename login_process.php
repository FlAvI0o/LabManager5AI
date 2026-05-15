<?php
session_start();
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $type = $_POST['type'];

    if ($type === 'client') {
        $stmt = $pdo->prepare("SELECT * FROM Clienti WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id_cliente'];
            $_SESSION['user_type'] = 'client';
            $_SESSION['user_name'] = $user['nome'] . ' ' . $user['cognome'];
            header("Location: client_dashboard.php");
            exit();
        }
    } else {
        $stmt = $pdo->prepare("SELECT * FROM Personale WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id_staff'];
            $_SESSION['user_type'] = 'staff';
            $_SESSION['user_role'] = $user['ruolo'];
            $_SESSION['user_name'] = $user['nome'] . ' ' . $user['cognome'];
            header("Location: staff_dashboard.php");
            exit();
        }
    }

    header("Location: index.php?error=1");
    exit();
}
?>
