<?php

class Livre {
    public string $titre;
    public string $auteur;
    public string $isbn;

    public function __construct(string $titre, string $auteur, string $isbn) {
        $this->titre = $titre;
        $this->auteur = $auteur;
        $this->isbn = $isbn;
    }
}


class Utilisateur {
    public string $nom;
    public string $type; 

    public function __construct(string $nom, string $type) {
        $this->nom = $nom;
        $this->type = $type;
    }
}





class Emprunt {
    public Utilisateur $utilisateur;
    public Livre $livre;

    public DateTime $dateEmprunt;
    public DateTime $dateRetourPrevue;
    public ?DateTime $dateRetourReelle = null;

    public float $penalite = 0;

    public function __construct(Utilisateur $utilisateur, Livre $livre, DateTime $dateRetourPrevue) {
        $this->utilisateur = $utilisateur;
        $this->livre = $livre;

        $this->dateEmprunt = new DateTime();
        $this->dateRetourPrevue = $dateRetourPrevue;
    }

    public function calculerPenalite(): float {
        if (!$this->dateRetourReelle) {
            return 0;
        }

   
        $retard = $this->dateRetourPrevue->diff($this->dateRetourReelle)->days;

        if ($this->dateRetourReelle < $this->dateRetourPrevue) {
            return 0; 
        }

     
        $tarif = $this->utilisateur->type === "etudiant" ? 100 : 50;

        $this->penalite = $retard * $tarif;

        return $this->penalite;
    }

    public function retournerLivre(DateTime $dateRetour) {
        $this->dateRetourReelle = $dateRetour;
        $this->calculerPenalite();
    }
}





$livre = new Livre("Harry Potter", "Frank kamgang", "123-456");
$utilisateur = new Utilisateur("Frank", "etudiant");

$datePrevue = new DateTime("+7 days"); 

$emprunt = new Emprunt($utilisateur, $livre, $datePrevue);


$emprunt->retournerLivre(new DateTime("+10 jours"));

echo "Pénalité : " . $emprunt->penalite . " FCFA";