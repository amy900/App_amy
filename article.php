<?php

// 1. Connexion et modèles
require_once 'config/db.php';
require_once 'model/article_model.php';
require_once 'model/categorie_model.php';

// On récupère toutes les catégories pour le menu du header
$categories = get_all_categories($db);

// 2. Récupération de l'ID de l'article depuis l'URL
$article_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$article = null;

if ($article_id > 0) {
    $article = get_article_by_id($db, $article_id);
}

// Si l'article n'existe pas en base de données, on redirige vers l'accueil
if (!$article) {
    header('Location: index.php');
    exit();
}

// Définir la catégorie active pour le menu (optionnel)
$categorie_active = $article['categorie'];

// 3. Affichage des vues
include 'view/header.php';
include 'view/article_unique.php';
?>