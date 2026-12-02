<?php
ob_start();
?>

<h1>Liste des cours</h1>

<a href="/cours/nouveau">Ajouter un course</a>

<div id="courseContainer">
	<?php foreach ($courseList as $index => $course) {
		renderTemplate("courseCard", ['course' => $course]);
	} ?>
</div>


<?php
renderTemplate('default', [
	'title' => 'Cours',
	'css' => 'courses',
	'content' => ob_get_clean(),
]);
?>