<?php ob_start() ?>

<?php if (isset($errors["global"])) : ?>
    <p class="global_error"><?= $errors["global"] ?></p>
<?php endif; ?>

<form action="" method="post">
    <?php renderTemplate("formInput", [
        "text" => "Nom entier",
        "name" => "fullname",
        "value" => isset($_POST["fullname"]) ? $_POST["fullname"] : "",
        "error" => isset($errors["fullname"]) ? $errors["fullname"] : ""
    ]) ?>

    <?php renderTemplate("formInput", [
        "text" => "Spécialité",
        "name" => "speciality",
        "value" => isset($_POST["speciality"]) ? $_POST["speciality"] : "",
        "error" => isset($errors["speciality"]) ? $errors["speciality"] : ""
    ]) ?>

    <button type="submit">Créer</button>
</form>

<?php
renderTemplate('default', [
	'title' => 'Ajouter un nouveau cours',
	'css' => 'coursesRegistration',
	'content' => ob_get_clean(),
]);
?>
