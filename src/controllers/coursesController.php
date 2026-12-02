<?php
$path = explode('/', $_SERVER['REDIRECT_URL']);
$file = $path[2] ?? null;

// default path, list of coursees
if ($file == null) {
    $courseList = (new Models\Course())->getAll();
    renderView('course/list', ['courseList' => $courseList]);

// /cours/nouveau, adding a new course
} elseif ($file == "nouveau") {
    $errors = [];
    $coachList = (new Models\Coach())->getAll();
    if (!empty($_POST)) {
	    $course = new Models\Course();

        try {
            $course->setTitle($_POST['title']);
        } catch (\Exception $e) {
            $error['title'] = $e->getMessage();
        }
        try {
            $course->setRoom($_POST['room']);
        } catch (\Exception $e) {
            $error['title'] = $e->getMessage();
        }
        try {
            $course->setDuration($_POST['duration']);
        } catch (\Exception $e) {
            $error['duration'] = $e->getMessage();
        }
        try {
            $course->setActive(isset($_POST['is_active']) && $_POST['is_active'] == 'on');
            } catch (\Exception $e) {
                $error['is_active'] = $e->getMessage();
        }
        try {
            $coach = (new Models\Coach)->getByID($_POST['coach_id']);
            $course->setCoach($coach);
        } catch (\Exception $e) {
            $error['coach_id'] = $e->getMessage();
        }

        if (empty($error)) {
            try {
                $course->register();
                redirectTo('/courses');
                exit;
            } catch (\Exception $e) {
                $error['global'] = $e->getMessage();
            }
	    }
    }
    renderView('course/registration', ['errors' => $errors, 'coachList' => $coachList]);

// /cours/modification, modifies an existing course
} elseif ($file == "modification" && isset($_GET["id"])) {
    $errors = [];
    $courseID = (int)$_GET["id"];
    $course = NULL;
    try {
        $course = (new Models\Course())->getByID($courseID);
    } catch (\Exception $e) {
        $error['global'] = $e->getMessage();
    }

    if (!empty($_POST)) {
        try {
            $course->setFullName($_POST['fullname']);
        } catch (\Exception $e) {
            $error['fullname'] = $e->getMessage();
        }
        try {
            $course->setSpeciality($_POST['speciality']);
        } catch (\Exception $e) {
            $error['speciality'] = $e->getMessage();
        }

        if (empty($error)) {
            try {
                $course->update();
                redirectTo('/cours');
                exit;
            } catch (\Exception $e) {
                $error['global'] = $e->getMessage();
            }
	    }
    }
    renderView('cours/modification', ['course' => $course, 'errors' => $errors]);

// /cours/supression, deletes an existing course
} elseif ($file == "supression" && isset($_GET["id"])) {
    $courseID = (int)$_GET["id"];
    try {
        $course = (new Models\Course())->getByID($courseID);
        $course->delete();
    } catch (\Exception $e) {
        //
    }

    redirectTo("/cours");
    exit;
} else {
    redirectTo("/404");
    exit;
}
?>