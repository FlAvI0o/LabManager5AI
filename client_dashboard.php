<?php 
require_once 'config/db.php';
include 'header.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'client') {
    header("Location: index.php");
    exit();
}

$id_cliente = $_SESSION['user_id'];

// Fetch vehicles
$stmt = $pdo->prepare("SELECT * FROM Veicoli WHERE id_cliente = ?");
$stmt->execute([$id_cliente]);
$vehicles = $stmt->fetchAll();

// Fetch interventions
$stmt = $pdo->prepare("
    SELECT i.*, v.marca, v.modello 
    FROM Interventi i 
    JOIN Veicoli v ON i.targa_veicolo = v.targa 
    WHERE v.id_cliente = ? 
    ORDER BY i.data_apertura DESC
");
$stmt->execute([$id_cliente]);
$interventions = $stmt->fetchAll();
?>

<div class="d-flex h-100">
    <?php include 'sidebar.php'; ?>
    
    <div class="p-4 p-lg-5">
        <header class="mb-5 border-bottom border-secondary-subtle pb-4">
            <h1 class="font-serif-italic text-white">Il Tuo Garage</h1>
            <p class="text-secondary small text-uppercase tracking-widest">Monitoraggio in tempo reale delle prestazioni e manutenzioni.</p>
        </header>

        <!-- Veicoli -->
        <section class="mb-5">
            <h2 class="small text-accent text-uppercase tracking-widest fw-bold mb-4">I Tuoi Veicoli</h2>
            <div class="row g-4">
                <?php foreach($vehicles as $v): ?>
                <div class="col-md-6 col-xl-4">
                    <div class="card card-custom p-4 h-100 border-subtle">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div>
                                <h5 class="fw-bold mb-0"><?php echo $v['marca'] . ' ' . $v['modello']; ?></h5>
                                <span class="text-secondary small tracking-wider"><?php echo $v['anno']; ?></span>
                            </div>
                            <span class="bg-black text-accent border border-accent border-opacity-25 rounded px-2 py-1 small font-monospace fw-bold"><?php echo $v['targa']; ?></span>
                        </div>
                        <div class="mt-auto pt-4 border-top border-secondary-subtle border-opacity-10">
                            <div class="progress bg-black" style="height: 2px;">
                                <div class="progress-bar bg-accent" role="progressbar" style="width: 35%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if(empty($vehicles)): ?>
                    <div class="col-12"><p class="text-secondary italic">Nessun veicolo registrato.</p></div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Interventi -->
        <section>
            <h2 class="small text-accent text-uppercase tracking-widest fw-bold mb-4">Cronologia Interventi</h2>
            <div class="card card-custom overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">Veicolo</th>
                                <th>Data Apertura</th>
                                <th>Descrizione</th>
                                <th class="text-end px-4">Stato</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($interventions as $i): ?>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-bold"><?php echo $i['marca'] . ' ' . $i['modello']; ?></div>
                                    <div class="small text-secondary font-monospace"><?php echo $i['targa_veicolo']; ?></div>
                                </td>
                                <td><?php echo date('d M Y', strtotime($i['data_apertura'])); ?></td>
                                <td class="small opacity-75"><?php echo $i['descrizione_problema']; ?></td>
                                <td class="text-end px-4">
                                    <?php 
                                        $statusClass = '';
                                        if($i['stato'] == 'completato') $statusClass = 'status-complete';
                                        elseif($i['stato'] == 'in lavorazione') $statusClass = 'status-working';
                                        else $statusClass = 'status-waiting';
                                    ?>
                                    <span class="status-pill <?php echo $statusClass; ?>"><?php echo $i['stato']; ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($interventions)): ?>
                                <tr><td colspan="4" class="text-center py-5 opacity-50 italic">Nessuna attività registrata.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>

<?php include 'footer.php'; ?>
