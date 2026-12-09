<?php ob_start() ?>

<h2>Details de la capsule</h2>

<?php
renderVieu('default', [
	'title' => 'Détails',
	'css' => 'capsule',
	'content' => ob_get_clean(),
]);
?>