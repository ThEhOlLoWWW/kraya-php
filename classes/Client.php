<?php

class Client {
    public string $nom;
    public string $prenom;

    public function __construct(string $nom, string $prenom){
        $this->nom = $nom;
        $this->prenom = $prenom;
    }
    public function nomComplet() :string{
        return $this->prenom . " " . $this->nom;
    }
}