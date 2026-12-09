<?php

$adress = $capsule['titre'];
$adress = str_replace(" ", "_", $adress);

$isOpen = new DateTime('now') >= new DateTime($capsule['date_ouverture']);

?>
<!-- onclick='window.open("/capsule/<?= $adress ?>", "_self")' -->

<div class="card__capsule">
    <p>Date de création : <?= $capsule['date_creation'] ?></p>
    <p>Titre : <?= $capsule['titre'] ?></p>
    <p>Thème : <?= $capsule['id_theme'] ?></p>
    <p>De : <?= $capsule['auteur'] ?></p>
    <p>Pour : <?= $capsule['destinataire'] ?></p>
    <p class="tag-<?= $isOpen ? "ouvert" : "fermer"?>">État : <?= $isOpen ? "Ouvert" : "Fermer"?></p>
    <?php if (!$isOpen): ?>
        <p>La capsule s'ouvrira le : <?= $capsule['date_ouverture'] ?></p>
    <?php else: ?>
        <p>Message : <?= $capsule['message'] ?></p>
    <?php endif; ?>
    <button onclick='window.open("/capsule", "_self")'>Détails</button>
</div>