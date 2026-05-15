<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'staff') {
    die("Accesso negato");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targa = $_POST['targa'];
    $descrizione = $_POST['descrizione'];
    $id_mechanic = $_SESSION['user_id'];
    
    // Check if vehicle exists
    $stmt = $pdo->prepare("SELECT targa FROM Veicoli WHERE targa = ?");
    $stmt->execute([$targa]);
    if (!$stmt->fetch()) {
        // In a real app we'd create the vehicle or show an error
        die("Veicolo non trovato nel database.");
    }

    $stmt = $pdo->prepare("
        INSERT INTO Interventi (data_apertura, descrizione_problema, stato, targa_veicolo, id_meccanico_responsabile, ore_lavoro, prezzo_orario_manodopera)
        VALUES (NOW(), ?, 'in attesa', ?, ?, 0, 45.00)
    ");
    $stmt->execute([$descrizione, $targa, $id_mechanic]);
    
    header("Location: staff_dashboard.php");
    exit();
}
?>
