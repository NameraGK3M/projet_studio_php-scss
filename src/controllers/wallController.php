<?php

use Models\Capsule;

$capsuleModel = new Capsule();
$capsules = $capsuleModel->getAllCapsules();

renderView('wall', [
	'capsules' => $capsules
]);