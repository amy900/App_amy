<?php


// 1. On démarre la session pour pouvoir y accéder
session_start();

// 2. On vide toutes les variables de session
$_SESSION = array();

// 3. On détruit la session
session_destroy();

// 4. Redirection vers la page d'accueil publique
header('Location: index.php');
exit();
?>