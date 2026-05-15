<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'staff') {
    die("Accesso negato");
}

$id_intervento = $_GET['id'] ?? null;
if (!$id_intervento) {
    header("Location: staff_dashboard.php");
    exit();
}

include 'header.php';

// Recupero dati intervento (con mysqli)
$stmt = $conn->prepare("SELECT i.*, v.marca, v.modello FROM Interventi i JOIN Veicoli v ON i.targa_veicolo = v.targa WHERE id_intervento = ?");
$stmt->bind_param("i", $id_intervento);
$stmt->execute();
$intervento = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Recupero tutti i ricambi per il menu a tendina
$ricambi_result = $conn->query("SELECT * FROM Ricambi WHERE quantita_magazzino > 0 ORDER BY descrizione ASC");

// Recupero i ricambi già usati in questo intervento
$usati_stmt = $conn->prepare("
    SELECT ir.*, r.descrizione 
    FROM Interventi_Ricambi ir 
    JOIN Ricambi r ON ir.id_ricambio = r.id_ricambio 
    WHERE ir.id_intervento = ?
");
$usati_stmt->bind_param("i", $id_intervento);
$usati_stmt->execute();
$ricambi_usati = $usati_stmt->get_result();
?>

<div class="container mt-4">
    <h2 class="text-amber">Aggiungi Ricambi all'Intervento #<?php echo $id_intervento; ?></h2>
    <p class="text-muted"><?php echo $intervento['marca'] . " " . $intervento['modello']; ?></p>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card bg-surface border-secondary">
                <div class="card-body">
                    <form action="process_add_part.php" method="POST">
                        <input type="hidden" name="id_intervento" value="<?php echo $id_intervento; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label text-light">Seleziona Ricambio</label>
                            <select name="id_ricambio" class="form-select bg-dark text-light border-secondary" required>
                                <option value="">Scegli dal magazzino...</option>
                                <?php while($r = $ricambi_result->fetch_assoc()): ?>
                                    <option value="<?php echo $r['id_ricambio']; ?>">
                                        <?php echo $r['descrizione']; ?> (Disp: <?php echo $r['quantita_magazzino']; ?> - €<?php echo $r['prezzo_unitario']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-light">Quantità da usare</label>
                            <input type="number" name="quantita" class="form-control bg-dark text-light border-secondary" min="1" value="1" required>
                        </div>
                        
                        <button type="submit" class="btn btn-amber">Aggiungi all'intervento</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <h4 class="text-light mb-3">Ricambi già assegnati</h4>
            <ul class="list-group list-group-flush">
                <?php while($usato = $ricambi_usati->fetch_assoc()): ?>
                    <li class="list-group-item bg-dark text-light border-secondary d-flex justify-content-between align-items-center">
                        <?php echo $usato['descrizione']; ?>
                        <span class="badge bg-secondary rounded-pill">Q.tà: <?php echo $usato['quantita_usata']; ?></span>
                    </li>
                <?php endwhile; ?>
                <?php if($ricambi_usati->num_rows === 0): ?>
                    <li class="list-group-item bg-dark text-muted border-secondary">Nessun ricambio ancora assegnato.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
    <div class="mt-4">
        <a href="staff_dashboard.php" class="btn btn-outline-light">Torna alla Dashboard</a>
    </div>
</div>

<?php 
$usati_stmt->close();
include 'footer.php'; 
?>