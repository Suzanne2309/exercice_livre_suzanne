<?php

class Livre{
    private string $_titre;
    private int $_nbPages;
    private int $_anParution;
    private float $_prix;
    private Auteur $_auteur;

    //On défini la méthode magique du constructor
    public function __construct($titre, $nbPages, $anParution, $prix, Auteur $auteur){
        $this->_titre = $titre;
        $this->_nbPages = $nbPages;
        $this->_anParution = $anParution;
        $this->_prix = $prix;
        $this->_auteur = $auteur;
        $auteur->ajouterLivre($this);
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

    //On définit la méthode magique toString
    public function __toString():string {
        return "" . $this->_titre . " (" . $this->_anParution . ") : " . $this->_nbPages . " pages / " . $this->_prix . " € <br>";
    }
};
