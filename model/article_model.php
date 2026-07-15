<?php

// Récupérer TOUS les articles pour la page d'accueil
function get_all_articles($db) {
    $req = $db->query("SELECT a.*, c.libelle AS categorie_nom 
                       FROM Article a 
                       JOIN Categorie c ON a.categorie = c.id 
                       ORDER BY a.id DESC");
    return $req->fetchAll();
}

// Récupérer les articles d'une seule catégorie (
function get_articles_by_categorie($db, $id_categorie) {
    $req = $db->prepare("SELECT a.*, c.libelle AS categorie_nom 
                         FROM Article a 
                         JOIN Categorie c ON a.categorie = c.id 
                         WHERE a.categorie = ? 
                         ORDER BY a.id DESC");
    $req->execute([$id_categorie]);
    return $req->fetchAll();
}
?>