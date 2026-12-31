<?php

class Client {
    private string $nom;
    private string $prenom;
    private string $telephone;

    public function __construct(string $nom, string $prenom, string $telephone){
        $this->validerNom($nom);
        $this->nom = $nom;

        $this->validerPrenom($prenom);
        $this->prenom = $prenom;

        $this->validerTelephone($telephone);
        $this->telephone = $telephone;
    }

    private function validerNom(string $nom) {
        if(mb_strlen($nom) < 2 || mb_strlen($nom) > 40){
            throw new Exception("Invalid nom.");
        }
    }

    private function validerPrenom(string $prenom) {
        if(mb_strlen($prenom) < 2 || mb_strlen($prenom) > 40){
            throw new Exception("Invalid prenom.");
        }
    }

    private function validerTelephone(string $telephone){
        if (!preg_match('/^06[0-9]{8}$/', $telephone)){
            throw new Exception("Invalid Telephone.");
        }
    }

    public function nomComplet() :string{
        return $this->prenom . " " . $this->nom;
    }
    public function getNom() :string{
        return $this->nom;
    }
    public function getPrenom() :string{
        return $this->prenom;
    }
    public function getTelephone() :string{
        return $this->telephone;
    }
}