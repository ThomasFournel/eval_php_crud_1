<?php ob_start();?>

<?php if (isset($errors["global"])) : ?>
    <p class="global_error"><?= $errors["global"] ?></p>
<?php endif; ?>

<form action="" method="post">
    <?php renderTemplate("formInput", [
        "text" => "Titre",
        "name" => "title",
        "value" => isset($_POST["title"]) ? $_POST["title"] : "",
        "error" => isset($errors["title"]) ? $errors["title"] : ""
    ]) ?>

    <?php renderTemplate("formInput", [
        "text" => "Salle",
        "name" => "room",
        "value" => isset($_POST["room"]) ? $_POST["room"] : "",
        "error" => isset($errors["room"]) ? $errors["room"] : ""
    ]) ?>

    <?php renderTemplate("formInput", [
        "text" => "Duration (en minutes)",
        "name" => "duration",
        "value" => isset($_POST["duration"]) ? $_POST["duration"] : "",
        "error" => isset($errors["duration"]) ? $errors["duration"] : "",
        "type" => "number"
    ]) ?>

    <?php renderTemplate("formInput", [
        "text" => "En cours",
        "name" => "is_active",
        "value" => isset($_POST["is_active"]) ? $_POST["is_active"] : "",
        "error" => isset($errors["is_active"]) ? $errors["is_active"] : "",
        "type" => "checkbox",
        "required" => false
    ]) ?>

    <label for="coach_id">Coach</label>
    <select name="coach_id" id="coach_id">
        <?php foreach ($coachList as $index => $coach) : ?>
            <option value="<?= $coach->getID() ?>"><?= $coach->getFullName() ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Créer</button>
</form>
<?php
renderTemplate('default', [
	'title' => 'Ajouter un nouveau coach',
	'css' => 'coachRegistration',
	'content' => ob_get_clean(),
]);
?>