<?php ob_start() ?>

<h1 class="title">Salutation jeune aventurier !</h1>

<p class="description">Les capsules temporelles c bi1</p>

<p class="description">Certains mots valent la peine d'attendre. Dépose un message, adresse-le à la personne de ton choix et verrouille-le jusqu'à une date précise. Scellée, la capsule affiche son compte à rebours ; ouverte, elle dévoile ton mot. Souvenir, objectif, humour ou défi : à toi de choisir l'instant juste.</p>

<div class="button">
	<button onclick='window.open("/wall", "_self")'>Voir les Capsules</button>
</div>

<div class="button index">
	<button onclick='window.open("/add", "_self")'>Créer votre propre capsule</button>
</div>

<?php
renderTemplate('default', [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>