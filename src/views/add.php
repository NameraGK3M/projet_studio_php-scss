<?php ob_start() ?>

<h1>Ajouter votre capsule !</h1>

<form method="post">

    <label for="titre">Titre :</label>
    <input type="text" id="titre" name="titre" class="opt__add">
    <?php if (isset($error['titre'])) : ?>
        <p class="style-error"><?= ($error['titre']) ?></p>
    <?php endif ?>
    <br>


    <label for="message">Message :</label>
    <textarea type="text" id="message" name="message" class="opt__add"> </textarea>
    <?php if (isset($error['message'])) : ?>
        <p class="style-error"><?= ($error['message']) ?></p>
    <?php endif ?>
    <br>



    <label for="auteur">Auteur :</label>
    <input type="text" id="auteur" name="auteur" class="opt__add">
    <?php if (isset($error['auteur'])) : ?>
        <p class="style-error"><?= ($error['auteur']) ?></p>
    <?php endif ?>
    <br>



    <label for="date_ouverture">Date d'ouverture :</label>
    <input type="date" id="date_ouverture" name="date_ouverture" class="opt__add">
    <?php if (isset($error['date_ouverture'])) : ?>
        <p class="style-error"><?= ($error['date_ouverture']) ?></p>
    <?php endif ?>
    <br>


    <label for="destinataire">Destinataire :</label>
    <input type="text" id="destinataire" name="destinataire" class="opt__add">
    <?php if (isset($error['destinataire'])) : ?>
        <p class="style-error"><?= ($error['destinataire']) ?></p>
    <?php endif ?>
    <br>


    <label for="theme">Thème :</label>
    <select id="theme" name="theme" class="opt__add">
        <?php foreach ($themes as $theme) : ?>
            <option value="<?= htmlspecialchars($theme['id_theme']) ?>">
                <?= htmlspecialchars($theme['nom_theme']) ?>
            </option>
        <?php endforeach ?>
    </select>
    <?php if (isset($error['theme'])) : ?>
        <p class="style-error"><?= ($error['theme']) ?></p>
    <?php endif ?>
    <br>

    <button type="submit" id="submit">Ajouet votre capsule</button>
</form>

<div class="button index">
	<button onclick='window.open("/index", "_self")'>Revenir à l'accueil</button>
</div>

<div class="button">
	<button onclick='window.open("/wall", "_self")'>Voir toutes les capsules</button>
</div>

<?php
renderTemplate('default', [
	'title' => 'Ajout',
	'css' => 'add',
	'content' => ob_get_clean(),
    'capsule' => $capsule,
    'capsules' => $capsules,
    'error' => $error,
    'themes' => $themes,
]);
?>