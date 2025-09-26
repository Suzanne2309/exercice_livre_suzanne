<?php
include "Livre.php";
include "Auteur.php";


$auteur1 = new Auteur("King", "Stephen", "1947-09-21"); //On crée l'auteur avant ces livres

$oeuvre1 = new Livre("Ca", 1138, 1986, 20, $auteur1);
$oeuvre2 = new Livre("Simetierre", 374, 1983, 15, $auteur1);
$oeuvre3 = new Livre("Le Fléau", 823, 1978, 14, $auteur1);
$oeuvre4 = new Livre("Shining", 447, 1977, 16, $auteur1);


var_dump($auteur1);

$auteur1->afficherBibliographie();

echo $auteur1;

// echo $auteur1->afficherBibliographie;

// On crée un attribut static pour qu'elle reste propre à sa class, pour créer le tableau dans lequel on va push chaque nouvelle oeuvre(Livre) crée
//un auteur va avoir un tableau de livres 

//Dependency Injection : On injecte les dependences dans le constructor de la class dépendante : on injecte les infos de la class que l'ont veut relier au constructor auquel on veut la relier
//un livre (class a relier) sera relié à un auteur (la classe auquel on relie/class dépendante) 

//Maintenant on utiliser ajouter la fonction prédéfinies arraypush dans le constructor de Livre pour que celui-ci puisse push la nouvelle oeuvre dans le tableau d'Auteur
//quand on crée un livre , LORS DE SA CONSTRUCTION on le push dans le tableau de livres de l'auteur
