<?php

namespace Models;

use Exception;
use PDO;

class Theme extends Database {
    private int $id_name;
    private string $nom_theme;

    public function getIdName(): int{return $this->id_name;}
    public function getNomTheme(): string{return $this->nom_theme;}

    public function setNomTheme(string $nom_theme): void{
        if (strlen($nom_theme) > 30) {
            throw new Exception('Le nom du thème ne peux pas avoir plus de 30 caractères');
        }
        $this->nom_theme = htmlspecialchars($nom_theme);
    }
}