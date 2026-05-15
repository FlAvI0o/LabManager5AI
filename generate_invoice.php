<?php
require_once 'config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_intervento'])) {
    $id_intervento = $_POST['id_intervento'];

    // 1. Calcolo il totale (Manodopera + Ricambi)
    $query = "SELECT 
                (i.ore_lavoro * i.prezzo_orario_manodopera) as costo_manodopera,
                IFNULL(SUM(ir.quantita_usata * ir.prezzo_unitario_storico), 0) as costo_ricambi
              FROM Interventi i
              LEFT JOIN Interventi_Ricambi ir ON i.id_intervento = ir.id_intervento
              WHERE i.id_intervento = ?
              GROUP BY i.id_intervento";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_intervento);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    
    $totale = $res['costo_manodopera'] + $res['costo_ricambi'];

    // 2. Inserisco la fattura
    $stmt_f = $conn->prepare("INSERT INTO Fatture (importo_totale, id_intervento) VALUES (?, ?)");
    $stmt_f->bind_param("di", $totale, $id_intervento); // "d" per decimal/double, "i" per integer

    if ($stmt_f->execute()) {
        header("Location: staff_dashboard.php?success=invoice");
    } else {
        header("Location: staff_dashboard.php?error=invoice_exists");
    }
    exit();
}