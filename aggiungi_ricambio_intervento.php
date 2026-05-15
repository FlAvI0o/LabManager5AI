<?php 
require_once 'config/db.php';
include 'header.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'staff') {
    header("Location: index.php");
    exit();
}

$id_intervento = $_GET['id'] ?? null;
if (!$id_intervento) die("ID Intervento mancante");

// Fetch intervention info
$stmt = $pdo->prepare("SELECT * FROM Interventi WHERE id_intervento = ?");
$stmt->execute([$id_intervento]);
$intervention = $stmt->fetch();

// Fetch parts
$stmt = $pdo->query("SELECT * FROM Ricambi WHERE quantita_magazzino > 0");
$parts = $stmt->fetchAll();

// Fetch already associated parts
$stmt = $pdo->prepare("
    SELECT ir.*, r.descrizione 
    FROM Interventi_Ricambi ir 
    JOIN Ricambi r ON ir.id_ricambio = r.id_ricambio 
    WHERE ir.id_intervento = ?
");
$stmt->execute([$id_intervento]);
$used_parts = $stmt->fetchAll();
?>

<div class="d-flex h-100">
    <?php include 'sidebar.php'; ?>
    
    <div class="p-4 p-lg-5">
        <header class="mb-5 border-bottom border-secondary-subtle pb-4">
            <h1 class="font-serif-italic text-white">Ricambi Intervento</h1>
            <p class="text-secondary small text-uppercase tracking-widest">Veicolo: <?php echo $intervention['targa_veicolo']; ?></p>
        </header>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card card-custom p-4">
                    <h5 class="small text-accent text-uppercase tracking-widest fw-bold mb-4">Aggiungi Ricambio</h5>
                    <form action="process_add_part.php" method="POST">
                        <input type="hidden" name="id_intervento" value="<?php echo $id_intervento; ?>">
                        <div class="mb-3">
                            <label class="form-label small text-secondary text-uppercase tracking-widest">Seleziona Articolo</label>
                            <select name="id_ricambio" class="form-select form-control-custom" required>
                                <option value="">Scegli...</option>
                                <?php foreach($parts as $p): ?>
                                    <option value="<?php echo $p['id_ricambio']; ?>"><?php echo $p['descrizione']; ?> (Disp: <?php echo $p['quantita_magazzino']; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small text-secondary text-uppercase tracking-widest">Quantità</label>
                            <input type="number" name="quantita" class="form-control form-control-custom" min="1" value="1" required>
                        </div>
                        <button type="submit" class="btn btn-accent w-100 py-3">Aggiungi</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card card-custom overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4">Articolo</th>
                                    <th class="text-center">Quantità</th>
                                    <th class="text-end">Prezzo (Storico)</th>
                                    <th class="text-end px-4">Subtotale</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($used_parts as $up): ?>
                                <tr>
                                    <td class="px-4 py-3"><?php echo $up['descrizione']; ?></td>
                                    <td class="text-center"><?php echo $up['quantita_usata']; ?></td>
                                    <td class="text-end font-monospace">€<?php echo number_format($up['prezzo_unitario_storico'], 2); ?></td>
                                    <td class="text-end px-4 font-monospace fw-bold">€<?php echo number_format($up['quantita_usata'] * $up['prezzo_unitario_storico'], 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($used_parts)): ?>
                                    <tr><td colspan="4" class="text-center py-4 opacity-50">Nessun ricambio associato.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="staff_dashboard.php" class="btn btn-outline-secondary btn-sm">Torna alla Dashboard</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
