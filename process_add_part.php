<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'staff') {
    die("Accesso negato");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_intervento = $_POST['id_intervento'];
    $id_ricambio = $_POST['id_ricambio'];
    $quantita = $_POST['quantita'];
    
    // Fetch current price and stock
    $stmt = $pdo->prepare("SELECT prezzo_unitario, quantita_magazzino FROM Ricambi WHERE id_ricambio = ?");
    $stmt->execute([$id_ricambio]);
    $part = $stmt->fetch();
    
    if (!$part || $part['quantita_magazzino'] < $quantita) {
        die("Quantità non disponibile in magazzino.");
    }
    
    // Start Transaction
    $pdo->beginTransaction();
    try {
        // Add to Interventi_Ricambi
        $stmt = $pdo->prepare("INSERT INTO Interventi_Ricambi (id_intervento, id_ricambio, quantita_usata, prezzo_unitario_storico) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id_intervento, $id_ricambio, $quantita, $part['prezzo_unitario']]);
        
        // Update stock
        $stmt = $pdo->prepare("UPDATE Ricambi SET quantita_magazzino = quantita_magazzino - ? WHERE id_ricambio = ?");
        $stmt->execute([$quantita, $id_ricambio]);
        
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Errore durante l'operazione: " . $e->getMessage());
    }
    
    header("Location: aggiungi_ricambio_intervento.php?id=$id_intervento");
    exit();
}
?>
