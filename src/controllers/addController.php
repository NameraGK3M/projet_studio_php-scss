<?php

use Models\Capsule;

$capsuleModel = new Capsule();
$capsules = $capsuleModel->getAllCapsules();
$themes = $capsuleModel->getThemes();

$capsule = new Capsule();
$error = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

	try {
		$capsule->setTitre($_POST['titre']);
	} catch (\Exception $e) {
		$error['titre'] = $e->getMessage();
	}
	try {
		$capsule->setMessage($_POST['message']);
	} catch (\Exception $e) {
		$error['message'] = $e->getMessage();
	}
	try {
		$capsule->setAuteur($_POST['auteur']);
	} catch (\Exception $e) {
		$error['auteur'] = $e->getMessage();
	}
    try {
		$capsule->setDateOuverture($_POST['date_ouverture']);
	} catch (\Exception $e) {
		$error['date_ouverture'] = $e->getMessage();
	}
    try {
		$capsule->setDestinataire($_POST['destinataire']);
	} catch (\Exception $e) {
		$error['destinataire'] = $e->getMessage();
	}
    try {
		$capsule->setIdTheme($_POST['theme'] ?? 0);
	} catch (\Exception $e) {
		$error['theme'] = $e->getMessage();
	}

	if (empty($error)) {
		try {
            $capsule->createCapsule();
			header('Location: /wall');
			exit;
		} catch (\Exception $e) {
            $error['global'] = $e->getMessage();
		}
	}
}

renderView('add', [
    'capsule' => $capsule,
    'capsules' => $capsules,
    'error' => $error,
    'themes' => $themes,
]);