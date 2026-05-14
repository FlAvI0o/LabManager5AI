<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';

// PROTEZIONE: Se l'utente non è in sessione, torna al login (se hai file separati)
// Oppure usa i dati passati via GET per il quick-login
if (isset($_GET['login_role'])) {
    $_SESSION['user'] = [
        'nome' => $_GET['login_role'] === 'admin' ? 'Admin' : 'Giuseppe',
        'role' => $_GET['login_role']
    ];
    header("Location: dashboard.php");
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'] ?? null;
$activeTab = $_GET['tab'] ?? 'dashboard';

// --- Recupero Dati dal Database ---
$interventi = [];
$totFatturato = 0;
$clientiTotali = 0;

if ($user) {
    // 1. Query avanzata: unisce le tabelle per ricreare la vista attesa dal front-end
    // Usa i ricambi come "problema" e l'esistenza della fattura come "stato"
    $sql = "
        SELECT 
            i.id_intervento, 
            i.data, 
            v.targa, 
            v.marca, 
            COALESCE(GROUP_CONCAT(r.tipo SEPARATOR ', '), 'Controllo generale') AS problema,
            IF(f.id_fattura IS NOT NULL, 'completato', 'in lavorazione') AS stato
        FROM Intervento i
        JOIN Veicolo v ON i.targa = v.targa
        LEFT JOIN Intervento_Ricambio ir ON i.id_intervento = ir.id_intervento
        LEFT JOIN Ricambio r ON ir.id_ricambio = r.id_ricambio
        LEFT JOIN Fattura f ON i.id_intervento = f.id_intervento
        GROUP BY i.id_intervento, i.data, v.targa, v.marca, f.id_fattura
        ORDER BY i.data DESC 
        LIMIT 10
    ";
    
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $interventi[] = $row;
        }
    }

    // 2. Query per il totale fatturato
    $sqlFatturato = "SELECT SUM(importo) as totale FROM Fattura";
    $resFatturato = $conn->query($sqlFatturato);
    if ($resFatturato && $row = $resFatturato->fetch_assoc()) {
        $totFatturato = $row['totale'] ?? 0;
    }

    // 3. Query per il numero di clienti
    $sqlClienti = "SELECT COUNT(id_cliente) as tot_clienti FROM Cliente";
    $resClienti = $conn->query($sqlClienti);
    if ($resClienti && $row = $resClienti->fetch_assoc()) {
        $clientiTotali = $row['tot_clienti'] ?? 0;
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoMaster Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

<?php if (!$user): ?>
    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-slate-100 text-center">
            <div class="inline-block p-3 bg-indigo-600 rounded-xl text-white mb-6">
                <i data-lucide="wrench" class="w-8 h-8"></i>
            </div>
            <h2 class="text-2xl font-bold mb-8">Accesso AutoMaster Pro</h2>
            <div class="space-y-4">
                <a href="?login_role=admin" class="block w-full py-3 bg-slate-900 text-white rounded-lg font-bold text-xs uppercase tracking-widest hover:bg-slate-800">Accedi come Staff</a>
                <a href="?login_role=client" class="block w-full py-3 bg-white text-slate-900 border border-slate-200 rounded-lg font-bold text-xs uppercase tracking-widest hover:bg-slate-50">Accedi come Cliente</a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="min-h-screen flex flex-col md:flex-row">
        <aside class="w-full md:w-64 bg-slate-900 text-slate-300 flex flex-col border-r border-slate-800 shrink-0">
            <div class="p-6 flex items-center gap-3 text-white">
                <i data-lucide="wrench" class="text-indigo-400 w-6 h-6"></i>
                <span class="font-black text-xl uppercase italic tracking-tighter">AutoMaster</span>
            </div>
            <nav class="flex-1 px-4 py-4 space-y-2">
                <a href="?tab=dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl <?= $activeTab === 'dashboard' ? 'bg-indigo-600 text-white shadow-lg' : 'hover:bg-slate-800' ?>">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
                </a>
                <?php if ($user['role'] === 'admin'): ?>
                <a href="?tab=interventi" class="flex items-center gap-3 px-4 py-3 rounded-xl <?= $activeTab === 'interventi' ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' ?>">
                    <i data-lucide="wrench" class="w-5 h-5"></i> Interventi
                </a>
                <a href="?tab=magazzino" class="flex items-center gap-3 px-4 py-3 rounded-xl <?= $activeTab === 'magazzino' ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' ?>">
                    <i data-lucide="package" class="w-5 h-5"></i> Magazzino
                </a>
                <?php endif; ?>
            </nav>
            <div class="p-6 border-t border-slate-800">
                <a href="?logout=true" class="flex items-center gap-3 px-4 py-2 text-red-400 font-bold text-xs uppercase tracking-widest">
                    <i data-lucide="log-out" class="w-4 h-4"></i> Scollegati
                </a>
            </div>
        </aside>

        <main class="flex-1">
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-8">
                <h1 class="text-xs font-black uppercase tracking-[0.2em] text-slate-400 italic">
                    <?= str_replace('-', ' ', $activeTab) ?>
                </h1>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full uppercase"><?= $user['role'] ?></span>
                </div>
            </header>

            <div class="p-8">
                <?php if ($activeTab === 'dashboard'): ?>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <?= renderStatCard('wrench', 'Interventi Registrati', count($interventi), 'blue') ?>
                        <?= renderStatCard('users', 'Clienti in Anagrafica', $clientiTotali, 'amber') ?>
                        <?= renderStatCard('package', 'Ricambi Usati', '4', 'red') ?>
                        <?= renderStatCard('file-text', 'Fatturato Globale', '€ ' . number_format($totFatturato, 2, ',', '.'), 'emerald') ?>
                    </div>

                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                        <h3 class="font-bold mb-6">Storico Interventi DB</h3>
                        <div class="space-y-4">
                            <?php if (empty($interventi)): ?>
                                <p class="text-sm text-slate-500 italic p-4">Nessun intervento registrato.</p>
                            <?php else: ?>
                                <?php foreach ($interventi as $i): ?>
                                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl border border-transparent hover:border-slate-200 transition-all">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-lg bg-white border flex items-center justify-center text-slate-400">
                                            <i data-lucide="car" class="w-5 h-5"></i>
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm uppercase tracking-tighter">
                                                <?= htmlspecialchars($i['targa']) ?> <span class="text-slate-400 font-normal"><?= htmlspecialchars($i['marca']) ?></span>
                                            </p>
                                            <p class="text-[10px] font-bold text-slate-400 uppercase">
                                                Intervento: <?= htmlspecialchars($i['problema']) ?>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex flex-col items-end gap-1">
                                        <?= renderStatusBadge($i['stato']) ?>
                                        <span class="text-[10px] text-slate-400 font-mono"><?= date('d/m/Y', strtotime($i['data'])) ?></span>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="h-64 flex items-center justify-center border-2 border-dashed border-slate-200 rounded-3xl text-slate-300 font-bold uppercase tracking-widest italic">
                        Sezione <?= $activeTab ?> pronta per l'integrazione
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
<?php endif; ?>

<script>lucide.createIcons();</script>
</body>
</html>