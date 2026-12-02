<?php
ob_start();
?>

<h1>Liste des coach</h1>

<a href="/coaches/nouveau">Ajouter un coach</a>

<div id="coachContainer">
	<?php foreach ($coachList as $index => $coach) {
		renderTemplate("coachCard", ['coach' => $coach]);
	} ?>
</div>


<?php
renderTemplate('default', [
	'title' => 'Coaches',
	'css' => 'coaches',
	'content' => ob_get_clean(),
]);
?>