<?php
// login.php

// 1. Démarrage de la session PHP pour maintenir la connexion active
session_start();

// Si l'utilisateur est déjà connecté, on le redirige directement vers l'admin
if (isset($_SESSION['user'])) {
    header('Location: admin.php');
    exit();
}

// 2. Connexion et modèles
require_once 'config/db.php';
require_once 'model/utilisateur_model.php';
require_once 'model/categorie_model.php';

// On récupère les catégories uniquement pour afficher le menu du header
$categories = get_all_categories($db);
$categorie_active = 'connexion';

// 3. Traitement de la soumission du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        // On va chercher l'utilisateur en base de données
        $user = get_user_by_username($db, $username);

        // Si l'utilisateur existe ET que le mot de passe correspond au hash en BDD
        if ($user && password_verify($password, $user['password'])) {
            // Connexion réussie : on stocke ses infos dans la session
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role']
            ];

            // Redirection vers l'espace d'administration
            header('Location: admin.php');
            exit();
        } else {
            $erreur = "Identifiants incorrects.";
        }
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}

// 4. Affichage des vues
include 'view/header.php';
include 'view/connexion.php';
?>