<?php

use Models\Capsule;

$capsuleModel = new Capsule();
$themes = $capsuleModel->getThemes();

$id = $_GET['id'] ?? 0;

if ($id == 0) {
    renderView('404');
    exit;
}

$capsule = $capsuleModel->getById(intval($id));

if ($capsule == null) {
    renderView('404');
    exit;
}

renderView('capsule', [
    'capsule' => $capsule,
    'themes' => $themes
])
?>