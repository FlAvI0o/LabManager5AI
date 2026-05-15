<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'staff') {
    die("Accesso negato");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $stato = $_POST['stato'];
    
    $data_chiusura = null;
    if ($stato === 'completato') {
        $data_chiusura = date('Y-m-d H:i:s');
    }
    
    $stmt = $pdo->prepare("UPDATE Interventi SET stato = ?, data_chiusura = ? WHERE id_intervento = ?");
    $stmt->execute([$stato, $data_chiusura, $id]);
    
    header("Location: staff_dashboard.php");
    exit();
}
?>
