<?php ob_start() ?>

<h1 class="title">Les capsules temporelles</h1>

<div class="container__capsules">
    <?php foreach ($capsules as $capsule) {
        renderTemplate('tempCapsule', [
            'capsule' => $capsule,
			'themes' => $themes,
        ]);
	}?>
</div>

<div class="button accueil">
	<button onclick='window.open("/index", "_self")'>Retour à l'accueil</button>
</div>

<?php
renderTemplate('default', [
	'title' => 'Les capsules',
	'css' => 'wall',
	'content' => ob_get_clean(),
]);
?>