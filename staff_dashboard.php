<?php
include 'header.php';
require_once 'config/db.php';

// Controllo accesso: solo lo staff può entrare
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'staff') {
    header("Location: index.php");
    exit();
}

// Query per recuperare tutti gli interventi con i dettagli del veicolo e del cliente
$query = "SELECT i.*, v.marca, v.modello, v.targa, c.nome, c.cognome 
          FROM Interventi i 
          JOIN Veicoli v ON i.targa_veicolo = v.targa 
          JOIN Clienti c ON v.id_cliente = c.id_cliente 
          ORDER BY i.data_apertura DESC";

$result = $conn->query($query);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-amber">Pannello Controllo Staff</h2>
        <a href="create_intervention.php" class="btn btn-outline-amber">Nuovo Intervento</a>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-hover border-secondary">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data</th>
                    <th>Cliente</th>
                    <th>Veicolo</th>
                    <th>Stato</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $row['id_intervento']; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($row['data_apertura'])); ?></td>
                    <td><?php echo $row['nome'] . " " . $row['cognome']; ?></td>
                    <td><?php echo $row['marca'] . " " . $row['modello'] . " (" . $row['targa'] . ")"; ?></td>
                    <td>
                        <span class="badge <?php 
                            if($row['stato'] == 'completato') echo 'bg-success';
                            elseif($row['stato'] == 'in lavorazione') echo 'bg-warning text-dark';
                            else echo 'bg-secondary';
                        ?>">
                            <?php echo strtoupper($row['stato']); ?>
                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="update_intervention.php?id=<?php echo $row['id_intervento']; ?>" class="btn btn-outline-light">Gestisci</a>
                            <?php if ($row['stato'] == 'completato'): ?>
                                <form action="generate_invoice.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="id_intervento" value="<?php echo $row['id_intervento']; ?>">
                                    <button type="submit" class="btn btn-amber">Fattura</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>