<?php include 'header.php'; ?>
<head>
    <link rel="icon" type="image/png" href="immagini/logo_sporcodiesel.png">
    <style>
        body {
                background-image: url('immagini/logo_gemini.png');
                background-repeat: no-repeat;
                background-size: cover;
                background-position: center;
            }
    </style>

</head>
<div class="container d-flex align-items-center justify-content-center flex-grow-1">
    <div class="w-100" style="max-width: 400px; position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 9999;">
        <div class="text-center mb-5">
            <h1 class="font-serif-italic display-4 mb-0">TERRONE</h1>
            <p class="text-accent tracking-widest small fw-bold mb-0 text-uppercase">Officina Meccanica</p>
        </div>

        <div class="card card-custom p-4" >
            <h5 class="text-center mb-4 small text-uppercase tracking-widest text-secondary">Accesso al Portale</h5>
            
            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger py-2 small border-0 bg-danger bg-opacity-25 text-danger">
                    Credenziali non valide o errore di sistema.
                </div>
            <?php endif; ?>

            <form action="login_process.php" method="POST">
                <div class="mb-3">
                    <label class="form-label small text-secondary text-uppercase tracking-widest">Email</label>
                    <input type="email" name="email" class="form-control form-control-custom" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small text-secondary text-uppercase tracking-widest">Password</label>
                    <input type="password" name="password" class="form-control form-control-custom" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label small text-secondary text-uppercase tracking-widest">Tipo Account</label>
                    <select name="type" class="form-select form-control-custom">
                        <option value="client">Area Cliente</option>
                        <option value="staff">Area Staff</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-accent w-100 py-3 shadow-lg">Accedi</button>
            </form>
        </div>
        
        <p class="text-center mt-4 small text-secondary opacity-50 text-uppercase tracking-widest">
            Manutenzione Avanzata per Veicoli d'Eccellenza
        </p>
    </div>
</div>