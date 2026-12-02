<?php

namespace Models;

use Exception;
use PDO;

class Coach extends Database {
    private int $id;
    private string $full_name;
    private string $specialty;

    public function getID() {return $this->id;}
    public function getFullName() {return $this->full_name;}
    public function getSpeciality() {return $this->specialty;}

    // VARCHAR(100)
    public function setFullName(string $full_name) {
        if (strlen($full_name) > 100 ) {
            throw new Exception("Le nom doit contenir moins de 100 charactères");
        }

        $this->full_name = $full_name;
    }

    // VARCHAR(100)
    public function setSpeciality(string $specialty) {
        if (strlen($specialty) > 100 ) {
            throw new Exception("La spécialité doit contenir moins de 100 charactères");
        }

        $this->specialty = $specialty;
    }

    public function getAll() {
        $queryExecute = $this->db->prepare("SELECT * FROM `coaches`");

		if (!$queryExecute->execute()) {
            throw new Exception("Erreur lors de la connexion avec la base de données, veuillez réessayer");
        }

        $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);
        if ($data == FALSE) {
            throw new Exception("Erreur lors de la connexion avec la base de données, veuillez réessayer");
        }

        $dataList = [];
        foreach ($data as $index => $coachData) {
            $newCoach = new Coach();
            $newCoach->id = $coachData["id"];
            $newCoach->full_name = $coachData["full_name"];
            $newCoach->specialty = $coachData["specialty"];
            $dataList[] = $newCoach;
        }

        return $dataList;
    }

    public function getByID(int $id) {
        $queryExecute = $this->db->prepare("SELECT * FROM `coaches` WHERE `id`=:id");
        $queryExecute->bindValue(':id', $id, PDO::PARAM_INT);

		if (!$queryExecute->execute()) {
            throw new Exception("Erreur lors de la connexion avec la base de données, veuillez réessayer");
        }

        $coachData = $queryExecute->fetch(PDO::FETCH_ASSOC);
        if ($coachData == FALSE) {
            throw new Exception("Erreur lors de la connexion avec la base de données, veuillez réessayer");
        }

        $newCoach = new Coach();
        $newCoach->id = $coachData["id"];
        $newCoach->full_name = $coachData["full_name"];
        $newCoach->specialty = $coachData["specialty"];

        return $newCoach;
    }

    public function register() {
        if ($this->full_name == NULL || $this->specialty == NULL) {
            throw new Exception("Le coach doit avoir un nom et une spécialité");
        }

        $queryExecute = $this->db->prepare("INSERT INTO `coaches`(`full_name`, `specialty`) VALUES (:full_name, :specialty)");

		$queryExecute->bindValue(':full_name', $this->full_name, PDO::PARAM_STR);
		$queryExecute->bindValue(':specialty', $this->specialty, PDO::PARAM_STR);

		if (!$queryExecute->execute()) {
            throw new Exception("Erreur lors de la connexion avec la base de données, veuillez réessayer");
        }

        $this->id = $this->db->lastInsertId();
    }

    public function update() {
        if ($this->id == NULL) {
            throw new Exception("Le coach n'existe pas");
        }

        if ($this->full_name == NULL || $this->specialty == NULL) {
            throw new Exception("Le coach doit avoir un nom et une spécialité");
        }

        $queryExecute = $this->db->prepare("UPDATE `coaches` SET `full_name`= :full_name, `specialty`= :specialty WHERE `id` = :id");

        $queryExecute->bindValue(':full_name', $this->full_name, PDO::PARAM_STR);
		$queryExecute->bindValue(':specialty', $this->specialty, PDO::PARAM_STR);
        $queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);

        if (!$queryExecute->execute()) {
            throw new Exception("Erreur lors de la connexion avec la base de données, veuillez réessayer");
        }
    }

    public function delete() {
        if ($this->id == NULL) {
            throw new Exception("Le coach n'existe pas");
        }

        if ($this->full_name == NULL || $this->specialty == NULL) {
            throw new Exception("Le coach doit avoir un nom et une spécialité");
        }

        $queryExecute = $this->db->prepare("DELETE FROM `coaches` WHERE `id` = :id");
        $queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);

        if (!$queryExecute->execute()) {
            throw new Exception("Erreur lors de la connexion avec la base de données, veuillez réessayer");
        }
    }
}