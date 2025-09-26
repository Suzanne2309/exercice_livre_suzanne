<?php

class Auteur{
    private string $_nom;
    private string $_prenom;
    private array $_livres; //On crée l'attribut livres en indiquant que ce sera un tableau (array), ce sera donc la collection des livres
    // ajouter la date de naissance et faire une foinction perso qui calcule l'âge de l'auteur



    public function __construct($nom, $prenom){
        $this->_nom = $nom;
        $this->_prenom = $prenom;
        $this->_livres = []; //Lorsqu'on crée un nouveau auteur, le tableau livres sera alors vide ([sans rien dedans])
    }

    //Getter et Setter
    /* Nom */
    public function getNom(){
        return $this->_nom;
    }
    public function setNom(){
        $this->_nom = $nom;
    }
    /* Prénom */
    public function getPrenom(){
        return $this->_prenom;
    }
    public function setPrenom(){
        $this->_prenom = $prenom;
    }

    public function ajouterLivre(Livre $livre){ //Cette méthode va permettre qu'à chaque nouveau livre crée, il sera push dans la collection Livres(tableau d'Auteur)

        $this->_livres[] = $livre; // je push l'objet $livre dans le tableaux de _livres[] de l'auteur ([] Il ets important car sinon le nouveau object livre viendrait juste écraser l'ancien)
    }

    public function afficherBibliographie(){

    }

    public function __toString():string {
        return "Livres de " . $this->_nom . " " . $this->_prenom . "<br>";
    }
};
