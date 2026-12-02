<?php

namespace Models;

use Exception;
use PDO;

class Course extends Database {
    private int $id;
    private string $title;
    private string $room;
    private int $duration_minutes;
    private bool $is_active = FALSE;
    private Coach $coach;

    public function getID() {return $this->id;}
    public function getTitle() {return $this->title;}
    public function getRoom() {return $this->room;}
    public function getDuration() {return $this->duration_minutes;}
    public function getIsActive() {return $this->is_active;}
    public function getCoach() {return $this->coach;}

    // VARCHAR(150)
    public function setTitle(string $title) {
        if (strlen($title) > 150 ) {
            throw new Exception("Le titre doit contenir moins de 150 charactères");
        }
        $this->title = $title;
    }

    // VARCHAR(50)
    public function setRoom(string $room) {
        if (strlen($room) > 50 ) {
            throw new Exception("Le nom de la salle doit contenir moins de 50 charactères");
        }
        $this->room = $room;
    }

    // int
    public function setDuration(int $duration) {
        if ($duration < 1 ) {
            throw new Exception("La durée du cours ne peut pas être inférieure à 1 minute");
        }
        $this->duration_minutes = $duration;
    }

    // tinyint
    public function setActive(bool $is_active) {
        $this->is_active = $is_active;
    }

    // coach
    public function setCoach(Coach $coach) {
        $this->coach = $coach;
    }

    public function getAll() {
        $queryExecute = $this->db->prepare("SELECT * FROM `courses`");

		if (!$queryExecute->execute()) {
            throw new Exception("Erreur lors de la connexion avec la base de données, veuillez réessayer");
        }

        $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);
        if ($data == FALSE) {
            throw new Exception("Erreur lors de la connexion avec la base de données, veuillez réessayer");
        }

        $dataList = [];
        foreach ($data as $index => $courseData) {
            $newCourse = new Course();
            $newCourse->id = $courseData["id"];
            $newCourse->title = $courseData["title"];
            $newCourse->room = $courseData["room"];
            $newCourse->duration_minutes = $courseData["duration_minutes"];
            $newCourse->is_active = $courseData["is_active"] == 1;
            $newCourse->coach = (new Coach())->getByID($courseData["coach_id"]);
            $dataList[] = $newCourse;
        }

        return $dataList;
    }

    public function getByID(int $id) {
        $queryExecute = $this->db->prepare("SELECT * FROM `courses` WHERE `id`=:id");
        $queryExecute->bindValue(':id', $id, PDO::PARAM_INT);

		if (!$queryExecute->execute()) {
            throw new Exception("Erreur lors de la connexion avec la base de données, veuillez réessayer");
        }

        $courseData = $queryExecute->fetch(PDO::FETCH_ASSOC);
        if ($courseData == FALSE) {
            throw new Exception("Erreur lors de la connexion avec la base de données, veuillez réessayer");
        }

        $newCourse = new Course();
        $newCourse->id = $courseData["id"];
        $newCourse->title = $courseData["title"];
        $newCourse->room = $courseData["room"];
        $newCourse->duration_minutes = $courseData["duration_minutes"];
        $newCourse->is_active = $courseData["is_active"] == 1;
        $newCourse->coach = (new Coach())->getByID($courseData["coach_id"]);

        return $newCourse;
    }

    public function register() {
        if ($this->title == NULL || $this->room == NULL || $this->duration_minutes == NULL || $this->coach == NULL) {
            throw new Exception("Le cours doit avoir un titre, une salle, une duration, un coach");
        }

        $queryExecute = $this->db->prepare("INSERT INTO `courses`(`title`, `room`, `duration_minutes`, `is_active`, `coach_id`) VALUES (:title,:room,:duration_minutes,:is_active,:coach_id)");

		$queryExecute->bindValue(':title', $this->title, PDO::PARAM_STR);
		$queryExecute->bindValue(':room', $this->room, PDO::PARAM_STR);
		$queryExecute->bindValue(':duration_minutes', $this->duration_minutes, PDO::PARAM_INT);
		$queryExecute->bindValue(':is_active', $this->is_active ? 1 : 0, PDO::PARAM_INT);
		$queryExecute->bindValue(':coach_id', $this->coach->getID(), PDO::PARAM_INT);

		if (!$queryExecute->execute()) {
            throw new Exception("Erreur lors de la connexion avec la base de données, veuillez réessayer");
        }

        $this->id = $this->db->lastInsertId();
    }

    public function update() {
        if ($this->id == NULL) {
            throw new Exception("Le cours n'existe pas");
        }

        if ($this->title == NULL || $this->room == NULL || $this->duration_minutes == NULL || $this->coach == NULL) {
            throw new Exception("Le cours doit avoir un titre, une salle, une duration, un coach");
        }

        $queryExecute = $this->db->prepare("UPDATE `courses`(`title` = :title, `room` = :room, `duration_minutes` = :duration_minutes, `is_active` = :is_active, `coach_id` = :coach_id) WHERE `id` = :id");

		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);
		$queryExecute->bindValue(':title', $this->title, PDO::PARAM_STR);
		$queryExecute->bindValue(':room', $this->room, PDO::PARAM_STR);
		$queryExecute->bindValue(':duration_minutes', $this->duration_minutes, PDO::PARAM_INT);
		$queryExecute->bindValue(':is_active', $this->is_active ? 1 : 0, PDO::PARAM_INT);
		$queryExecute->bindValue(':coach_id', $this->coach->getID(), PDO::PARAM_INT);

        if (!$queryExecute->execute()) {
            throw new Exception("Erreur lors de la connexion avec la base de données, veuillez réessayer");
        }
    }

    public function delete() {
        if ($this->id == NULL) {
            throw new Exception("Le cours n'existe pas");
        }

        if ($this->title == NULL || $this->room == NULL || $this->duration_minutes == NULL || $this->coach == NULL) {
            throw new Exception("Le cours doit avoir un titre, une salle, une duration, un coach");
        }

        $queryExecute = $this->db->prepare("DELETE FROM `courses` WHERE `id` = :id");
        $queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);

        if (!$queryExecute->execute()) {
            throw new Exception("Erreur lors de la connexion avec la base de données, veuillez réessayer");
        }
    }
}