<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'staff') {
    die("Accesso negato");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $action = $_POST['action'];
    
    $change = ($action === 'add') ? 1 : -1;
    
    $stmt = $pdo->prepare("UPDATE Ricambi SET quantita_magazzino = GREATEST(0, quantita_magazzino + ?) WHERE id_ricambio = ?");
    $stmt->execute([$change, $id]);
    
    header("Location: gestione_magazzino.php");
    exit();
}
?>
