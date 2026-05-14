<?php
$host = "mysql"; // Cambiato da localhost a 127.0.0.1
$dbname = "db_5ai_03"; // Il nome che vedo nel tuo screenshot di MySQL Workbench
$user = "lab_5ai";
$pass = "sql5ai"; 

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Errore connessione DB: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>