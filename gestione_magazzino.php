<?php 
require_once 'config/db.php';
include 'header.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'staff') {
    header("Location: index.php");
    exit();
}

// Fetch all parts
$stmt = $pdo->query("SELECT * FROM Ricambi ORDER BY descrizione ASC");
$parts = $stmt->fetchAll();
?>

<div class="d-flex h-100">
    <?php include 'sidebar.php'; ?>
    
    <div class="p-4 p-lg-5">
        <header class="mb-5 border-bottom border-secondary-subtle pb-4">
            <h1 class="font-serif-italic text-white">Magazzino Ricambi</h1>
            <p class="text-secondary small text-uppercase tracking-widest">Gestione inventario e logistica componenti.</p>
        </header>

        <section>
            <div class="card card-custom overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">Descrizione Ricambio</th>
                                <th>Logistica/Fornitore</th>
                                <th class="text-center">Giacenza</th>
                                <th class="text-end">Prezzo Unitario</th>
                                <th class="text-end px-4">Inventario</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($parts as $p): ?>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-bold"><?php echo $p['descrizione']; ?></div>
                                    <div class="small text-secondary tracking-widest" style="font-size: 9px;">ID: RC-<?php echo str_pad($p['id_ricambio'], 4, '0', STR_PAD_LEFT); ?></div>
                                </td>
                                <td class="small opacity-75 italic font-serif"><?php echo $p['fornitore']; ?></td>
                                <td class="text-center">
                                    <span class="fw-bold font-monospace <?php echo $p['quantita_magazzino'] < 5 ? 'text-danger animate-pulse' : ''; ?>">
                                        <?php echo str_pad($p['quantita_magazzino'], 2, '0', STR_PAD_LEFT); ?>
                                    </span>
                                </td>
                                <td class="text-end text-accent font-monospace fw-bold">€<?php echo number_format($p['prezzo_unitario'], 2); ?></td>
                                <td class="text-end px-4">
                                    <form action="update_stock.php" method="POST" class="d-flex justify-content-end gap-1">
                                        <input type="hidden" name="id" value="<?php echo $p['id_ricambio']; ?>">
                                        <button name="action" value="sub" class="btn btn-sm btn-outline-secondary border-secondary border-opacity-25 py-0 px-2">-</button>
                                        <button name="action" value="add" class="btn btn-sm btn-outline-secondary border-secondary border-opacity-25 py-0 px-2">+</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>

<?php include 'footer.php'; ?>
