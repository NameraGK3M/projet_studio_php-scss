<?php

$isOpen = new DateTime('now') >= new DateTime($capsule['date_ouverture']);
$themeName = $themes[$capsule['id_theme']]['nom_theme'] ?? 'Aucun thème';

?>

<div class="card__capsule">
    <p>Date de création : <?= $capsule['date_creation'] ?></p>
    <p>Titre : <?= $capsule['titre'] ?></p>
    <p>Thème : <?= $themeName ?></p>
    <p>De : <?= $capsule['auteur'] ?></p>
    <p>Pour : <?= $capsule['destinataire'] ?></p>
    <p class="tag-<?= $isOpen ? "ouvert" : "fermer"?>">État : <?= $isOpen ? "Ouvert" : "Fermé"?></p>
    <?php if (!$isOpen): ?>
        <p>La capsule s'ouvrira le : <?= $capsule['date_ouverture'] ?></p>
    <?php else: ?>
        <p>Message : <?= $capsule['message'] ?></p>
    <?php endif; ?>
    <button onclick='window.open("/capsule?id=<?= $capsule["id_capsule"] ?>", "_self")'>Détails</button>
</div>