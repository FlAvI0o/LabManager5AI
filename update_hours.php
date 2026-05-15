<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'staff') {
    die("Accesso negato");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $ore = (float)$_POST['ore'];
    
    // Passaggio a mysqli con $conn
    $stmt = $conn->prepare("UPDATE Interventi SET ore_lavoro = ? WHERE id_intervento = ?");
    // "d" per double/float (ore), "i" per integer (id)
    $stmt->bind_param("di", $ore, $id);
    
    if ($stmt->execute()) {
        $stmt->close();
        header("Location: staff_dashboard.php");
        exit();
    } else {
        die("Errore nell'aggiornamento delle ore: " . $conn->error);
    }
}
?>