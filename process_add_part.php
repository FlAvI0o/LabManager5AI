<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'staff') {
    die("Accesso negato");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_intervento = $_POST['id_intervento'];
    $id_ricambio = $_POST['id_ricambio'];
    $quantita = (int)$_POST['quantita'];
    
    // Fetch current price and stock
    $stmt = $conn->prepare("SELECT prezzo_unitario, quantita_magazzino FROM Ricambi WHERE id_ricambio = ?");
    $stmt->bind_param("i", $id_ricambio);
    $stmt->execute();
    $part = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if (!$part || $part['quantita_magazzino'] < $quantita) {
        die("Quantità non disponibile in magazzino.");
    }
    
    // Start Transaction con mysqli
    $conn->begin_transaction();
    try {
        // Add to Interventi_Ricambi ("iiid" sta per intero, intero, intero, double)
        $stmt_insert = $conn->prepare("INSERT INTO Interventi_Ricambi (id_intervento, id_ricambio, quantita_usata, prezzo_unitario_storico) VALUES (?, ?, ?, ?)");
        $stmt_insert->bind_param("iiid", $id_intervento, $id_ricambio, $quantita, $part['prezzo_unitario']);
        $stmt_insert->execute();
        $stmt_insert->close();
        
        // Update stock
        $stmt_update = $conn->prepare("UPDATE Ricambi SET quantita_magazzino = quantita_magazzino - ? WHERE id_ricambio = ?");
        $stmt_update->bind_param("ii", $quantita, $id_ricambio);
        $stmt_update->execute();
        $stmt_update->close();
        
        $conn->commit();
    } catch (Exception $e) {
        $conn->rollback();
        die("Errore durante l'operazione: " . $e->getMessage());
    }
    
    header("Location: aggiungi_ricambio_intervento.php?id=$id_intervento");
    exit();
}
?>