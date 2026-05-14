<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "OfficinaMeccanica";

// Crea la connessione
$conn = new mysqli($host, $user, $pass, $db);

// Verifica se ci sono errori di connessione
if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
}

// Opzionale: imposta il charset per evitare problemi con accenti e simboli
$conn->set_charset("utf8mb4");

session_start();

$error = null;

$users = [
    'admin' => ['pass' => '1234', 'role' => 'admin', 'nome' => 'Responsabile'],
    'client' => ['pass' => '1234', 'role' => 'client', 'nome' => 'Giuseppe']
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = strtolower($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (isset($users[$username]) && $users[$username]['pass'] === $password) {
        // Salviamo l'intero array dell'utente in sessione
        $_SESSION["user"] = [
            'nome' => $users[$username]['nome'],
            'role' => $users[$username]['role']
        ];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Credenziali non valide";
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login - AutoMaster Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css"> </head>
<body class="login-page bg-slate-50">

<div class="login-left bg-slate-900 text-white flex items-center justify-center min-h-screen">
    <div class="hero text-center">
        <div class="hero-badge bg-indigo-600 w-16 h-16 rounded-2xl flex items-center justify-center text-2xl font-black mx-auto mb-4 shadow-lg">AM</div>
        <h1 class="text-4xl font-black tracking-tighter italic uppercase">AutoMaster Pro</h1>
        <p class="text-slate-400 mt-2">Gestione Officina & Magazzino</p>
    </div>
</div>

<div class="login-right flex items-center justify-center min-h-screen p-6">
    <div class="login-box bg-white p-8 rounded-3xl shadow-xl w-full max-w-sm border border-slate-100">
        <h2 class="text-2xl font-bold text-slate-800 mb-6">Accesso Sistema</h2>

        <?php if ($error): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm font-bold mb-4 border border-red-100">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Username</label>
                <input type="text" name="username" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 transition-all" placeholder="es: admin" required>
            </div>
            <div>
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Password</label>
                <input type="password" name="password" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 transition-all" placeholder="••••••••" required>
            </div>
            <button type="submit" class="w-full py-4 bg-slate-900 text-white rounded-xl font-black uppercase tracking-widest text-xs hover:bg-indigo-600 transition-all shadow-lg shadow-slate-200">
                Entra nell'officina
            </button>
        </form>
    </div>
</div>

</body>
</html>