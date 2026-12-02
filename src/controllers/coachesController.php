<?php
$path = explode('/', $_SERVER['REDIRECT_URL']);
$file = $path[2] ?? null;

// default path, list of coaches
if ($file == null) {
    $coachList = (new Models\Coach())->getAll();
    renderView('coach/list', ['coachList' => $coachList]);

// /coaches/nouveau, adding a new coach
} elseif ($file == "nouveau") {
    $errors = [];
    if (!empty($_POST)) {
	    $coach = new Models\Coach();

        try {
            $coach->setFullName($_POST['fullname']);
        } catch (\Exception $e) {
            $error['fullname'] = $e->getMessage();
        }
        try {
            $coach->setSpeciality($_POST['speciality']);
        } catch (\Exception $e) {
            $error['speciality'] = $e->getMessage();
        }

        if (empty($error)) {
            try {
                $coach->register();
                redirectTo('/coaches');
                exit;
            } catch (\Exception $e) {
                $error['global'] = $e->getMessage();
            }
	    }
    }
    renderView('coach/registration', ['errors' => $errors]);

// /coaches/modification, modifies an existing coach
} elseif ($file == "modification" && isset($_GET["id"])) {
    $errors = [];
    $coachID = (int)$_GET["id"];
    $coach = NULL;
    try {
        $coach = (new Models\Coach())->getByID($coachID);
    } catch (\Exception $e) {
        $error['global'] = $e->getMessage();
    }

    if (!empty($_POST)) {
        try {
            $coach->setFullName($_POST['fullname']);
        } catch (\Exception $e) {
            $error['fullname'] = $e->getMessage();
        }
        try {
            $coach->setSpeciality($_POST['speciality']);
        } catch (\Exception $e) {
            $error['speciality'] = $e->getMessage();
        }

        if (empty($error)) {
            try {
                $coach->update();
                redirectTo('/coaches');
                exit;
            } catch (\Exception $e) {
                $error['global'] = $e->getMessage();
            }
	    }
    }
    renderView('coach/modification', ['coach' => $coach, 'errors' => $errors]);

// /coaches/supression, deletes an existing coach
} elseif ($file == "supression" && isset($_GET["id"])) {
    $coachID = (int)$_GET["id"];
    try {
        $coach = (new Models\Coach())->getByID($coachID);
        $coach->delete();
    } catch (\Exception $e) {
        //
    }

    redirectTo("/coaches");
    exit;
} else {
    redirectTo("/404");
    exit;
}
?>