<?php
New-Item logout.php

// 1. Démarrage de la session et restriction d'accès
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

// 2. Connexion et modèles
require_once 'config/db.php';
require_once 'model/article_model.php';

// 3. Récupération et sécurisation de l'ID à supprimer
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_article = intval($_GET['id']);
    
    // Appel de la fonction de suppression dans le modèle
    delete_article_by_id($db, $id_article);
}

// 4. Redirection automatique vers l'espace d'administration
header('Location: admin.php');
exit();
?>