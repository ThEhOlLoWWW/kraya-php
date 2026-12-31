<?php

class Client
{
    private ?int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;
    private ?string $email;
    private ?string $ville;
    private ?string $datePermis;

    public function __construct(string $nom, string $prenom, string $telephone, ?string $email = null, ?string $ville = null, ?string $datePermis = null, ?int $id = null)
    {
        $this->id = $id;

        $this->validerNom($nom);
        $this->nom = $nom;

        $this->validerPrenom($prenom);
        $this->prenom = $prenom;

        $this->validerTelephone($telephone);
        $this->telephone = $telephone;

        $this->validerEmail($email);
        $this->email = $email;

        $this->ville = $ville;

        $this->validerDatePermis($datePermis);
        $this->datePermis = $datePermis;
    }

    private function validerNom(string $nom): void
    {
        if (mb_strlen($nom) < 2 || mb_strlen($nom) > 40) {
            throw new Exception("Invalid nom.");
        }
    }

    private function validerPrenom(string $prenom): void
    {
        if (mb_strlen($prenom) < 2 || mb_strlen($prenom) > 40) {
            throw new Exception("Invalid prenom.");
        }
    }

    private function validerTelephone(string $telephone): void
    {
        if (!preg_match('/^06[0-9]{8}$/', $telephone)) {
            throw new Exception("Invalid Telephone.");
        }
    }

    private function validerEmail(?string $email): void
    {
        if ($email !== null && $email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("L'adresse email est invalide.");
        }
    }

    private function validerDatePermis(?string $datePermis): void
    {
        if ($datePermis !== null && $datePermis !== '') {
            $date = DateTime::createFromFormat('!Y-m-d', $datePermis);

            if (!$date || $date->format('Y-m-d') !== $datePermis) {
                throw new Exception("La date du permis est invalide.");
            }
        }
    }

    public function nomComplet(): string
    {
        return $this->prenom . " " . $this->nom;
    }
    public function getNom(): string
    {
        return $this->nom;
    }
    public function getPrenom(): string
    {
        return $this->prenom;
    }
    public function getTelephone(): string
    {
        return $this->telephone;
    }
    public function getEmail(): ?string
    {
        return $this->email;
    }
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getVille(): ?string
    {
        return $this->ville;
    }
    public function getDatePermis(): ?string
    {
        return $this->datePermis;
    }
}
