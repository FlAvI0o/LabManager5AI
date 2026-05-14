<?php
$current = basename($_SERVER["PHP_SELF"]);

$menu = [
    "Dashboard" => "index.php",
    "Prenota PC" => "prenota.php",
    "Le mie prenotazioni" => "mie_prenotazioni.php",
    "PC (admin)" => "pc.php",
    "Utenti (admin)" => "utenti.php"
];
?>

<aside class="sidebar">

    <div class="sidebar-title">MENU</div>

    <?php foreach ($menu as $nome => $link): ?>

        <?php $active = ($current == $link) ? "active" : ""; ?>

        <a href="<?= $link ?>" class="<?= $active ?>">
            <?= $nome ?>
        </a>

    <?php endforeach; ?>

</aside>