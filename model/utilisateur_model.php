<?php

// Récupérer un utilisateur par son nom d'utilisateur (username)
function get_user_by_username($db, $username) {
    $req = $db->prepare("SELECT * FROM Utilisateur WHERE username = ?");
    $req->execute([$username]);
    return $req->fetch();
}
?>