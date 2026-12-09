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
    private string $daye_ouverture;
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
        if (strlen($titre) > 100) {
            throw new Exception('Le titre ne peux pas avoir plus de 100 caractères');
        }
        $this->titre = htmlspecialchars($titre);
    }
    public function setMessage(string $message): void{
        $this->message = htmlspecialchars($message);
    }
    public function setAuteur(string $auteur): void{
        if (strlen($auteur) > 50) {
            throw new Exception('L\'auteur ne peux pas avoir plus de 50 caractères');
        }
        $this->auteur = htmlspecialchars($auteur);
    }
    public function setDateOuverture(string $date_ouverture): void{
        $this->date_ouverture = $date_ouverture;
    }
    public function setDestinataire(string $destinataire): void{
        $this->destinataire = htmlspecialchars($destinataire);
    }
    public function setIdTheme(int $id_theme): void{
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
}