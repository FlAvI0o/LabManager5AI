<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'staff') {
    die("Accesso negato");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $ore = (float)$_POST['ore'];
    
    $stmt = $pdo->prepare("UPDATE Interventi SET ore_lavoro = ? WHERE id_intervento = ?");
    $stmt->execute([$ore, $id]);
    
    header("Location: staff_dashboard.php");
    exit();
}
?>
