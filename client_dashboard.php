<?php
session_start(); // 1. Prima di tutto avvio la sessione
require_once 'config/db.php';

// 2. Faccio i controlli di sicurezza e gli eventuali redirect
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'client') {
    header("Location: index.php");
    exit();
}

// 3. SOLO ORA, dopo i controlli, includo l'header che inizia a stampare la pagina
include 'header.php';

$client_id = $_SESSION['user_id'];

// Query per i veicoli del cliente
$stmt_v = $conn->prepare("SELECT * FROM Veicoli WHERE id_cliente = ?");
$stmt_v->bind_param("i", $client_id);
$stmt_v->execute();
$veicoli = $stmt_v->get_result()->fetch_all(MYSQLI_ASSOC);

// Query per gli interventi associati ai veicoli del cliente
$query_i = "SELECT i.*, v.marca, v.modello 
            FROM Interventi i 
            JOIN Veicoli v ON i.targa_veicolo = v.targa 
            WHERE v.id_cliente = ? 
            ORDER BY i.data_apertura DESC";
$stmt_i = $conn->prepare($query_i);
$stmt_i->bind_param("i", $client_id);
$stmt_i->execute();
$interventi = $stmt_i->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<div class="container mt-4">
    <h2 class="mb-4 text-amber">I Miei Veicoli</h2>
    <div class="row mb-5">
        <?php foreach ($veicoli as $v): ?>
            <div class="col-md-4">
                <div class="card bg-surface border-secondary">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $v['marca'] . " " . $v['modello']; ?></h5>
                        <p class="card-text text-muted">Targa: <?php echo $v['targa']; ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <h2 class="mb-4 text-amber">Stato Interventi</h2>
    <div class="table-responsive">
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Veicolo</th>
                    <th>Problema</th>
                    <th>Stato</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($interventi as $i): ?>
                <tr>
                    <td><?php echo $i['data_apertura']; ?></td>
                    <td><?php echo $i['marca'] . " " . $i['modello']; ?></td>
                    <td><?php echo $i['descrizione_problema']; ?></td>
                    <td>
                        <span class="badge <?php 
                            echo ($i['stato'] == 'completato') ? 'bg-success' : (($i['stato'] == 'in lavorazione') ? 'bg-warning' : 'bg-secondary'); 
                        ?>">
                            <?php echo strtoupper($i['stato']); ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>