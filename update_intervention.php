<?php
include 'header.php';
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'staff') {
    die("Accesso negato");
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: staff_dashboard.php");
    exit();
}

// Recupero i dati dell'intervento (Usando mysqli)
$stmt = $conn->prepare("SELECT i.*, v.marca, v.modello FROM Interventi i JOIN Veicoli v ON i.targa_veicolo = v.targa WHERE i.id_intervento = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$intervento = $stmt->get_result()->fetch_assoc();

if (!$intervento) {
    die("Intervento non trovato.");
}

// Logica per aggiornare lo stato o le ore se il form viene inviato
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nuovo_stato = $_POST['stato'];
    $ore = $_POST['ore_lavoro'];
    
    $update = $conn->prepare("UPDATE Interventi SET stato = ?, ore_lavoro = ? WHERE id_intervento = ?");
    $update->bind_param("sdi", $nuovo_stato, $ore, $id);
    
    if ($update->execute()) {
        echo "<div class='alert alert-success'>Aggiornato con successo!</div>";
        // Ricarico i dati aggiornati
        $intervento['stato'] = $nuovo_stato;
        $intervento['ore_lavoro'] = $ore;
    }
}
?>

<div class="container mt-4">
    <h2 class="text-amber">Gestione Intervento #<?php echo $id; ?></h2>
    <p class="text-muted"><?php echo $intervento['marca'] . " " . $intervento['modello']; ?></p>

    <div class="card bg-surface border-secondary">
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label text-light">Stato Intervento</label>
                    <select name="stato" class="form-select bg-dark text-light border-secondary">
                        <option value="in attesa" <?php if($intervento['stato'] == 'in attesa') echo 'selected'; ?>>In attesa</option>
                        <option value="in lavorazione" <?php if($intervento['stato'] == 'in lavorazione') echo 'selected'; ?>>In lavorazione</option>
                        <option value="completato" <?php if($intervento['stato'] == 'completato') echo 'selected'; ?>>Completato</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light">Ore di lavoro</label>
                    <input type="number" step="0.5" name="ore_lavoro" class="form-control bg-dark text-light border-secondary" value="<?php echo $intervento['ore_lavoro']; ?>">
                </div>
                <button type="submit" class="btn btn-amber">Salva Modifiche</button>
                <a href="staff_dashboard.php" class="btn btn-outline-light">Torna alla Dashboard</a>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>