<?php

use Models\Capsule;

$capsuleModel = new Capsule();
$capsules = $capsuleModel->getAllCapsules();
$themes = $capsuleModel->getThemes();

renderView('wall', [
	'capsules' => $capsules,
	'themes' => $themes
]);