<?php

// 1. Inclusion de la connexion et des fichiers modèles
require_once 'config/db.php';
require_once 'model/article_model.php';
require_once 'model/categorie_model.php';

// 2. Récupération des catégories pour le menu du Header
$categories = get_all_categories($db);

// 3. Logique de filtrage par catégorie via l'URL
if (isset($_GET['categorie']) && !empty($_GET['categorie'])) {
    $id_cat = intval($_GET['categorie']);
    $articles = get_articles_by_categorie($db, $id_cat);
    $categorie_active = $id_cat; 
} else {
    $articles = get_all_articles($db);
    $categorie_active = 'accueil'; 
}

// 4. Assemblage et affichage des vues
include 'view/header.php';
include 'view/liste_articles.php';
?>