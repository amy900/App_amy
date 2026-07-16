<?php
// model/article_model.php

// Récupérer TOUS les articles pour l'accueil et l'administration
function get_all_articles($db) {
    $req = $db->query("SELECT a.*, c.libelle AS categorie_nom 
                       FROM Article a 
                       JOIN Categorie c ON a.categorie = c.id 
                       ORDER BY a.id DESC");
    return $req->fetchAll();
}

// Récupérer les articles d'une seule catégorie 
function get_articles_by_categorie($db, $id_categorie) {
    $req = $db->prepare("SELECT a.*, c.libelle AS categorie_nom 
                         FROM Article a 
                         JOIN Categorie c ON a.categorie = c.id 
                         WHERE a.categorie = ? 
                         ORDER BY a.id DESC");
    $req->execute([$id_categorie]);
    return $req->fetchAll();
}

// Récupérer un seul article par son ID (Déclaré UNE seule fois)
function get_article_by_id($db, $id_article) {
    $req = $db->prepare("SELECT a.*, c.libelle AS categorie_nom 
                         FROM Article a 
                         JOIN Categorie c ON a.categorie = c.id 
                         WHERE a.id = ?");
    $req->execute([$id_article]);
    return $req->fetch();
}

// Ajouter un nouvel article dans la base de données
function add_article($db, $titre, $contenu, $id_categorie) {
    $req = $db->prepare("INSERT INTO Article (titre, contenu, categorie) VALUES (?, ?, ?)");
    $req->execute([$titre, $contenu, $id_categorie]);
}

// Modifier un article existant
function update_article($db, $id, $titre, $contenu, $id_categorie) {
    $req = $db->prepare("UPDATE Article SET titre = ?, contenu = ?, categorie = ? WHERE id = ?");
    $req->execute([$titre, $contenu, $id_categorie, $id]);
}
?>