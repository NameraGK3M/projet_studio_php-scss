<?php

namespace Models;

use Exception;
use PDO;

class Capsule extends Database {
    private int $id_capsule;
    private string $titre;
    private string $message;
    private string $auteur;
    private string $date_creation;
    private string $date_ouverture;
    private string $destinataire;
    private int $id_theme;

    public function getIdCapsule(): int{return $this->id_capsule;}
    public function getTitre(): string{return $this->titre;}
    public function getMessage(): string{return $this->message;}
    public function getAuteur(): string{return $this->auteur;}
    public function getDateCreation(): string{return $this->date_creation;}
    public function getDateOuverture(): string{return $this->date_ouverture;}
    public function getDestinataire(): string{return $this->destinataire;}
    public function getIdTheme(): int{return $this->id_theme;}

    public function setTitre(string $titre): void{
        $titre = trim($titre);
        if ($titre === '') {
            throw new Exception('Le titre est obligatoire');
        }
        if (strlen($titre) > 100) {
            throw new Exception('Le titre ne peux pas avoir plus de 100 caractères');
        }
        $this->titre = $titre;
    }
    public function setMessage(string $message): void{
        $message = trim($message);
        if ($message === '') {
            throw new Exception('Le message est obligatoire');
        }
        $this->message = $message;
    }
    public function setAuteur(string $auteur): void{
        $auteur = trim($auteur);
        if ($auteur === '') {
            throw new Exception('L\'auteur est obligatoire');
        }
        if (strlen($auteur) > 50) {
            throw new Exception('L\'auteur ne peux pas avoir plus de 50 caractères');
        }
        $this->auteur = $auteur;
    }
    public function setDateOuverture(string $date_ouverture): void{
        if ($date_ouverture === '') {
            throw new Exception('La date d\'ouverture est obligatoire');
        }
        $this->date_ouverture = $date_ouverture;
    }
    public function setDestinataire(string $destinataire): void{
        $destinataire = trim($destinataire);
        if ($destinataire === '') {
            throw new Exception('Le destinataire est obligatoire');
        }
        $this->destinataire = $destinataire;
    }
    public function setIdTheme(int $id_theme): void{
        if ($id_theme <= 0) {
            throw new Exception('Veuillez choisir un thème valide');
        }
        $this->id_theme = $id_theme;
    }

    public function getAllCapsules(): array {
        $queryExecute = $this->db->prepare("SELECT * FROM capsule");
        $queryExecute->execute();
        $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

        return $data;
    }

    public function isOpen(): bool {
        $currentDate = time();
        if ($currentDate >= $this->date_ouverture) {
            return true;
        }
        return false;
    }

    public function getById(int $id_capsule): ?array {
        $queryExecute = $this->db->prepare("SELECT * FROM capsule WHERE id_capsule = :id_capsule");
        $queryExecute->bindParam(':id_capsule', $id_capsule);
        $queryExecute->execute();
        $data = $queryExecute->fetch(PDO::FETCH_ASSOC);

        return $data;
    }

    public function getThemes(): array {
        $queryExecute = $this->db->prepare("SELECT id_theme, nom_theme FROM theme");
        $queryExecute->execute();
        $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

        return $data;
    }

    public function createCapsule() : void {
        $queryExecute = $this->db->prepare("INSERT INTO capsule (titre, message, auteur, date_ouverture, destinataire, id_theme) VALUES (:titre, :message, :auteur, :date_ouverture, :destinataire, :id_theme)");
        $queryExecute->bindValue(':titre', $this->titre, PDO::PARAM_STR);
        $queryExecute->bindValue(':message', $this->message, PDO::PARAM_STR);
        $queryExecute->bindValue(':auteur', $this->auteur, PDO::PARAM_STR);
        $queryExecute->bindValue(':date_ouverture', $this->date_ouverture, PDO::PARAM_STR);
        $queryExecute->bindValue(':destinataire', $this->destinataire, PDO::PARAM_STR);
        $queryExecute->bindValue(':id_theme', $this->id_theme, PDO::PARAM_INT);

        if (!$queryExecute->execute()) {
			throw new Exception("Pas de capsule créée");
		}
    }
}