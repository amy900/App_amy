<?php
// 1. Activation maximale des rapports d'erreurs PHP au tout début du fichier
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// 2. Connexion et modèles sécurisés par des vérifications d'existence
if (!file_exists('config/db.php')) {
    die("Fichier manquant : config/db.php");
}
require_once 'config/db.php';

if (!file_exists('model/article_model.php')) {
    die("Fichier manquant : model/article_model.php");
}
require_once 'model/article_model.php';

if (!file_exists('model/categorie_model.php')) {
    die("Fichier manquant : model/categorie_model.php");
}
require_once 'model/categorie_model.php';

// 3. Récupération des données
try {
    $categories = get_all_categories($db);
    $articles = get_all_articles($db);
} catch (Exception $e) {
    die("Erreur lors de la récupération des données : " . $e->getMessage());
}

$categorie_active = 'admin';

// 4. Chargement des vues avec vérification
if (!file_exists('view/header.php')) {
    die("Fichier de vue manquant : view/header.php");
}
include 'view/header.php';

if (!file_exists('view/admin_liste.php')) {
    die("Fichier de vue manquant : view/admin_liste.php");
}
include 'view/admin_liste.php';
?>