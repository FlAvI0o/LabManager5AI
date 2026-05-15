<?php
include 'header.php';
require_once 'config/db.php';

if ($_SESSION['user_type'] !== 'staff') {
    die("Accesso negato.");
}

// Recupero tutti i ricambi
$result = $conn->query("SELECT * FROM Ricambi ORDER BY descrizione ASC");
?>

<div class="container mt-4">
    <h2 class="mb-4 text-amber">Magazzino Ricambi</h2>
    <table class="table table-dark">
        <thead>
            <tr>
                <th>Descrizione</th>
                <th>Fornitore</th>
                <th>Giacenza</th>
                <th>Prezzo Unitario</th>
                <th>Azione</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($r = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $r['descrizione']; ?></td>
                <td><?php echo $r['fornitore']; ?></td>
                <td class="<?php echo ($r['quantita_magazzino'] < 5) ? 'text-danger fw-bold' : ''; ?>">
                    <?php echo $r['quantita_magazzino']; ?>
                </td>
                <td>€ <?php echo number_format($r['prezzo_unitario'], 2); ?></td>
                <td>
                    <form action="update_stock.php" method="POST" class="d-flex">
                        <input type="hidden" name="id_ricambio" value="<?php echo $r['id_ricambio']; ?>">
                        <input type="number" name="nuova_quantita" class="form-control form-control-sm me-2" style="width: 80px;">
                        <button type="submit" class="btn btn-amber btn-sm">Aggiorna</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>