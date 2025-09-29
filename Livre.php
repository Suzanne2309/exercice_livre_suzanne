<?php

class Livre{
    private string $_titre;
    private int $_nbPages;
    private int $_anParution;
    private float $_prix; //float indique que c'est une entité à décimale
    private Auteur $_auteur; //On crée ici l'attribut OBJECT(Auteur : on lui indique que ce sera l'object de la classe Auteur)

    //On défini la méthode magique du constructor
    public function __construct($titre, $nbPages, $anParution, $prix, Auteur $auteur){ //en plus des attributs de Livre, à chaque livre on va créer l'attribut auteur qui lui correspond (on relie La classe Auteur à la Classe Livre, ou plus prcisément à la nouvelle instance de cette classe qui sera crée)  
        $this->_titre = $titre;
        $this->_nbPages = $nbPages;
        $this->_anParution = $anParution;
        $this->_prix = $prix;
        $this->_auteur = $auteur;
        $auteur->ajouterLivre($this); //On indique ici au constructor que la nouvelle instance qu'on est entrain de créer($this), doit être ajouté(methode ajouterLivre) dans la bibliothèque de la classe Auteur correspondante($auteur)
    }

    //On crée les getter et setteur pour chaque attribut de la classe
    /* Titre */
    public function getTitre(){
        return $this->_titre;
    }
    public function setTitre(){
        $this->_titre = $titre;
    }
    /* Nombres de pages */
    public function getNbPages(){
        return $this->_nbPages;
    }
    public function setNbPages(){
        $this->_nbPages = $nbPages;
    }
    /* Année de parution */
    public function getAnParution(){
        return $this->_anParution;
    }
    public function setAnParution(){
        $this->_anParution = $anParution;
    }
    /* Prix */
    public function getPrix(){
        return $this->_prix;
    }
    public function setPrix(){
        $this->_prix = $prix;
    }
    /* Auteur */
    public function getAuteur(){
        return $this->_auteur;
    }
    public function setTitulaire(){
        $this->_auteur = $auteur;
    }

    //On définit la méthode magique toString
    public function __toString():string {
        return "" . $this->_titre . " (" . $this->_anParution . ") : " . $this->_nbPages . " pages / " . $this->_prix . " € <br>";
    }
}
