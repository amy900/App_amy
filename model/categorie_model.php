<?php

// Récupérer toutes les catégories triées par ordre alphabétique
function get_all_categories($db) {
    $req = $db->query("SELECT * FROM Categorie ORDER BY libelle ASC");
    return $req->fetchAll();
}
?>