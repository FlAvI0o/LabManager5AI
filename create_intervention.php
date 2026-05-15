<?php
session_start();
require_once 'config/db.php';

// Controllo accesso: solo lo staff può creare interventi
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'staff') {
    header("Location: index.php");
    exit();
}

$errore = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targa = strtoupper(trim($_POST['targa']));
    $descrizione = trim($_POST['descrizione']);
    $id_meccanico = $_SESSION['user_id']; // Prende l'ID di chi è loggato (Tommaso o Flavio)
    
    // 1. Verifichiamo se la targa esiste nel database (Usando $conn invece di $pdo)
    $stmt_check = $conn->prepare("SELECT targa FROM Veicoli WHERE targa = ?");
    $stmt_check->bind_param("s", $targa);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows === 0) {
        $errore = "Attenzione: La targa <strong>$targa</strong> non è registrata. Registra prima il veicolo!";
    } else {
        // 2. Se esiste, creiamo l'intervento
        $stmt_insert = $conn->prepare("
            INSERT INTO Interventi (data_apertura, descrizione_problema, stato, targa_veicolo, id_meccanico_responsabile, ore_lavoro, prezzo_orario_manodopera)
            VALUES (NOW(), ?, 'in attesa', ?, ?, 0, 45.00)
        ");
        $stmt_insert->bind_param("ssi", $descrizione, $targa, $id_meccanico);
        
        if($stmt_insert->execute()) {
            header("Location: staff_dashboard.php?success=1");
            exit();
        } else {
            $errore = "Errore tecnico durante il salvataggio: " . $conn->error;
        }
        $stmt_insert->close();
    }
    $stmt_check->close();
}

include 'header.php'; 
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <header class="mb-4">
                <h1 class="font-serif-italic text-white">Nuovo Intervento</h1>
                <p class="text-secondary small text-uppercase tracking-widest">Inserimento dati riparazione per veicolo registrato.</p>
            </header>

            <?php if($errore): ?>
                <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger small mb-4">
                    <?php echo $errore; ?>
                </div>
            <?php endif; ?>

            <div class="card card-custom border-secondary border-opacity-25 bg-transparent p-4">
                <form method="POST" action="">
                    <div class="mb-4">
                        <label class="form-label small text-uppercase tracking-widest text-secondary">Targa del Veicolo</label>
                        <input type="text" name="targa" class="form-control form-control-custom bg-dark text-white border-secondary border-opacity-50" 
                               placeholder="ES. AB123CD" required style="text-transform: uppercase;">
                    </div>

                    <div class="mb-4">
                        <label class="form-label small text-uppercase tracking-widest text-secondary">Descrizione del Guasto</label>
                        <textarea name="descrizione" class="form-control form-control-custom bg-dark text-white border-secondary border-opacity-50" 
                                  rows="5" placeholder="Descrivi il problema riscontrato..." required></textarea>
                    </div>

                    <div class="d-flex gap-3 mt-5">
                        <button type="submit" class="btn btn-accent px-5 py-2">Apri Pratica</button>
                        <a href="staff_dashboard.php" class="btn btn-outline-secondary px-4 py-2 border-0">Annulla</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>