<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'staff') {
    die("Accesso negato");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Aggiunto controllo nel caso in cui i campi non siano settati correttamente
    $id = $_POST['id'] ?? null;
    $action = $_POST['action'] ?? null;
    
    // Nel tuo file originale "gestione_magazzino.php" che avevi convertito, 
    // l'input si chiamava "nuova_quantita" e "id_ricambio". 
    // Manteniamo qui la logica di update_stock originale:
    if ($id && $action) {
        $change = ($action === 'add') ? 1 : -1;
        
        // Passaggio a mysqli con $conn
        $stmt = $conn->prepare("UPDATE Ricambi SET quantita_magazzino = GREATEST(0, quantita_magazzino + ?) WHERE id_ricambio = ?");
        // "ii" perché sia il cambio (+1/-1) che l'id sono interi
        $stmt->bind_param("ii", $change, $id);
        
        $stmt->execute();
        $stmt->close();
    }
    
    header("Location: gestione_magazzino.php");
    exit();
}
?>