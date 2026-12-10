<?php ob_start();

$isOpen = new DateTime('now') >= new DateTime($capsule['date_ouverture']);
$themeName = $themes[$capsule['id_theme']]['nom_theme'] ?? 'Aucun thème';

?>

<h2>Details de la capsule</h2>

<div class="card__capsule__detail">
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
</div>

<div class="button">
    <button onclick='window.open("/wall", "_self")'>Retour</button>
</div>

<?php
renderTemplate('default', [
	'title' => 'Détails',
	'css' => 'pageCapsule',
	'content' => ob_get_clean(),
]);
?>