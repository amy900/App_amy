<?php

session_start();

// Sécurité : si l'utilisateur n'est pas connecté, redirection
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

// 1. Connexion et modèles
require_once 'config/db.php';
require_once 'model/article_model.php';
require_once 'model/categorie_model.php';

// 2. Traitement du formulaire lors de la soumission (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $contenu = trim($_POST['contenu']);
    $id_categorie = intval($_POST['categorie']);

    // Vérification rapide que les champs ne sont pas vides
    if (!empty($titre) && !empty($contenu) && $id_categorie > 0) {
        add_article($db, $titre, $contenu, $id_categorie);
        
        // Redirection vers l'administration après l'ajout
        header('Location: admin.php');
        exit();
    } else {
        $erreur = "Veuillez remplir tous les champs du formulaire.";
    }
}

// 3. Récupération des catégories pour remplir la liste déroulante (le <select>)
$categories = get_all_categories($db);
$categorie_active = 'admin'; // Pour le menu

// 4. Affichage
include 'view/header.php';
include 'view/ajout_article.php';
?>