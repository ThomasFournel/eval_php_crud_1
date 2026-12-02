<div class="coachCard">
    <h3 class="coachCard__name"><?= $coach->getFullName() ?></h3>
    <p class="coachCard__text">Spécialist(e) en <?= $coach->getSpeciality() ?></p>
    <div class="coachCard__buttonContainer">
        <a class="coachCard__button-modify" href="/coaches/modification?id=<?= $coach->getID() ?>">Modifer</a>
        <a class="coachCard__button-delete" href="/coaches/supression?id=<?= $coach->getID() ?>">Supprimer</a>
    </div>
</div>