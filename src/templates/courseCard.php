<div class="courseCard">
    <h3 class="courseCard__name"><?= $course->getTitle() ?></h3>
    <p class="courseCard__room">A <?= $course->getRoom() ?></p>
    <p class="courseCard__coach">Avec <?= $course->getCoach()->getFullName() ?></p>
    <div class="courseCard__buttonContainer">
        <a class="courseCard__button-modify" href="/cours/modification?id=<?= $course->getID() ?>">Modifer</a>
        <a class="courseCard__button-delete" href="/cours/supression?id=<?= $course->getID() ?>">Supprimer</a>
    </div>
</div>