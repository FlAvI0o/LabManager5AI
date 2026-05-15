<?php 
require_once 'config/db.php';
include 'header.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'staff') {
    header("Location: index.php");
    exit();
}

// Fetch all interventions con mysqli
$result = $conn->query("SELECT * FROM Interventi ORDER BY data_apertura DESC");
$interventions = $result->fetch_all(MYSQLI_ASSOC);
?>

<div class="d-flex h-100">
    <?php include 'sidebar.php'; ?>
    
    <div class="p-4 p-lg-5 flex-grow-1">
        <header class="mb-5 border-bottom border-secondary-subtle pb-4 d-flex justify-content-between align-items-end">
            <div>
                <h1 class="font-serif-italic text-white">Gestione Officina</h1>
                <p class="text-secondary small text-uppercase tracking-widest">Pannello di controllo operativo per lo staff.</p>
            </div>
            <button class="btn btn-accent px-4 py-2" data-bs-toggle="modal" data-bs-target="#newInterventionModal">
                + Nuovo
            </button>
        </header>

        <section>
            <div class="card card-custom overflow-hidden border-secondary border-opacity-25 bg-transparent">
                <div class="table-responsive">
                    <table class="table table-custom mb-0 table-dark table-hover">
                        <thead>
                            <tr>
                                <th class="px-4 border-secondary border-opacity-25">Targa / Data</th>
                                <th class="border-secondary border-opacity-25">Problematica</th>
                                <th class="text-center border-secondary border-opacity-25">Stato Lavoro</th>
                                <th class="text-center border-secondary border-opacity-25">Ore</th>
                                <th class="text-end px-4 border-secondary border-opacity-25">Strumenti</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($interventions as $i): ?>
                            <tr>
                                <td class="px-4 py-3 border-secondary border-opacity-25">
                                    <div class="fw-bold font-monospace text-accent"><?php echo $i['targa_veicolo']; ?></div>
                                    <div class="small text-secondary font-serif-italic">Aperto: <?php echo date('d/m/Y', strtotime($i['data_apertura'])); ?></div>
                                </td>
                                <td class="border-secondary border-opacity-25"><p class="small mb-0 text-truncate" style="max-width: 200px;"><?php echo $i['descrizione_problema']; ?></p></td>
                                <td class="text-center border-secondary border-opacity-25">
                                    <form action="update_intervention.php" method="POST" class="d-inline">
                                        <input type="hidden" name="id" value="<?php echo $i['id_intervento']; ?>">
                                        <select name="stato" class="bg-black text-[#E0E0E0] border border-secondary border-opacity-25 rounded small p-1" onchange="this.form.submit()">
                                            <option value="in attesa" <?php echo $i['stato'] == 'in attesa' ? 'selected' : ''; ?>>In Attesa</option>
                                            <option value="in lavorazione" <?php echo $i['stato'] == 'in lavorazione' ? 'selected' : ''; ?>>Lavorazione</option>
                                            <option value="completato" <?php echo $i['stato'] == 'completato' ? 'selected' : ''; ?>>Completato</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="text-center border-secondary border-opacity-25">
                                    <form action="update_hours.php" method="POST" class="d-inline">
                                        <input type="hidden" name="id" value="<?php echo $i['id_intervento']; ?>">
                                        <input type="number" name="ore" step="0.5" min="0" value="<?php echo $i['ore_lavoro']; ?>" 
                                            class="bg-black text-white border border-secondary border-opacity-25 rounded small text-center w-50"
                                            onblur="this.form.submit()">
                                    </form>
                                </td>
                                <td class="text-end px-4 border-secondary border-opacity-25">
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-secondary border-0" title="Dettagli"><i class="bi bi-info-circle"></i></button>
                                        <a href="aggiungi_ricambio_intervento.php?id=<?php echo $i['id_intervento']; ?>" class="btn btn-sm btn-outline-accent border-0" title="Magazzino"><i class="bi bi-box-seam"></i></a>
                                        <form action="generate_invoice.php" method="POST" class="d-inline">
                                            <input type="hidden" name="id_intervento" value="<?php echo $i['id_intervento']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-success border-0 <?php echo $i['stato'] != 'completato' ? 'disabled' : ''; ?>" title="Fattura"><i class="bi bi-file-earmark-text"></i></button>
                                        </form>
                                    </div>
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

<div class="modal fade" id="newInterventionModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content card-custom bg-black border border-secondary">
      <div class="modal-header border-bottom border-secondary-subtle">
        <h5 class="modal-title font-serif-italic text-white">Nuovo Intervento</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <form action="create_intervention.php" method="POST">
             <div class="mb-3">
                 <label class="form-label small text-uppercase tracking-widest text-secondary">Targa Veicolo</label>
                 <input type="text" name="targa" class="form-control form-control-custom bg-dark text-white border-secondary" required>
             </div>
             <div class="mb-3">
                 <label class="form-label small text-uppercase tracking-widest text-secondary">Descrizione Problema</label>
                 <textarea name="descrizione" class="form-control form-control-custom bg-dark text-white border-secondary" rows="3"></textarea>
             </div>
             <button type="submit" class="btn btn-accent w-100 py-3 mt-4 text-dark fw-bold">Registra Intervento</button>
        </form>
      </div>
    </div>
  </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<?php include 'footer.php'; ?>