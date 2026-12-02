<?php if (isset($error)) : ?>
    <p><?= $error ?></p>
<?php endif; ?>
<label for="<?= $name ?>"><?=$text?></label>
<input
    <?= isset($required) && !$required ? "" : 'required'?>
    type="<?= isset($type) ? $type : 'text'?>"
    name="<?= $name ?>" id="<?= $name ?>"
    value=<?= isset($value) ? $value : ""?>
>