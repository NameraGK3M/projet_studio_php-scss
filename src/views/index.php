<?php ob_start() ?>

<h1 class="title">Salutation jeune aventurier !</h1>

<p class="description">Les capsules temporelles c bi1</p>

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