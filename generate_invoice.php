<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'staff') {
    die("Accesso negato");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_intervento = $_POST['id'];
    
    // Fetch intervention details
    $stmt = $pdo->prepare("SELECT * FROM Interventi WHERE id_intervento = ?");
    $stmt->execute([$id_intervento]);
    $intervention = $stmt->fetch();
    
    if (!$intervention || $intervention['stato'] !== 'completato') {
        die("Impossibile generare fattura per interventi non completati.");
    }
    
    // Calculate total
    $manodopera = $intervention['ore_lavoro'] * $intervention['prezzo_orario_manodopera'];
    
    // Fetch parts used
    $stmt = $pdo->prepare("SELECT SUM(quantita_usata * prezzo_unitario_storico) as total_parts FROM Interventi_Ricambi WHERE id_intervento = ?");
    $stmt->execute([$id_intervento]);
    $parts_total = $stmt->fetch()['total_parts'] ?? 0;
    
    $totale = $manodopera + $parts_total;
    
    // Create Invoice
    $stmt = $pdo->prepare("INSERT INTO Fatture (data_emissione, importo_totale, id_intervento) VALUES (NOW(), ?, ?)");
    $stmt->execute([$totale, $id_intervento]);
    
    header("Location: staff_dashboard.php?invoice_success=1");
    exit();
}
?>
