<?php

use Models\Capsule;
$capsuleModel = new Capsule();
$capsules = $capsuleModel->getAllCapsules();

$path = $_SERVER['REDIRECT_URL'];
$capsuleName = explode('/', $path)[2];

$capsule = $capsuleModel->getTitre($capsuleName);

if ($capsule == null) {
    renderView('404');
    exit;
}

renderView('capsule', [
    'capsules' => $capsules
])

?>