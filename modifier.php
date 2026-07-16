<?php

<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}




// 1. Connexion et modèles
require_once 'config/db.php';
require_once 'model/article_model.php';
require_once 'model/categorie_model.php';

// 2. Vérification de la présence de l'ID dans l'URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: admin.php');
    exit();
}

$id_article = intval($_GET['id']);
$article = get_article_by_id($db, $id_article);

// Si l'article n'existe pas en base de données
if (!$article) {
    header('Location: admin.php');
    exit();
}

// 3. Traitement de la modification lors de la soumission (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $contenu = trim($_POST['contenu']);
    $id_categorie = intval($_POST['categorie']);

    if (!empty($titre) && !empty($contenu) && $id_categorie > 0) {
        update_article($db, $id_article, $titre, $contenu, $id_categorie);
        
        // Redirection vers la liste d'administration
        header('Location: admin.php');
        exit();
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}

// 4. Récupération des données pour alimenter les listes du formulaire
$categories = get_all_categories($db);
$categorie_active = 'admin';

// 5. Affichage des vues
include 'view/header.php';
include 'view/modification_article.php';
?>