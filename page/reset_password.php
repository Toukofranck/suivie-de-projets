<?php
session_start();
$connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");
$connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST['token']) && isset($_POST['new_password'])) {
    $token = htmlspecialchars($_POST['token']);
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $stmt = $connexion->prepare("SELECT * FROM utilisateur WHERE reset_token = :reset_token AND reset_token_expires > NOW()");
    $stmt->execute(['reset_token' => $token]);

    if ($stmt->rowCount() > 0) {
        $stmt = $connexion->prepare("UPDATE utilisateur SET password = :new_password, reset_token = NULL, reset_token_expires = NULL WHERE reset_token = :reset_token");
        $stmt->execute(['new_password' => $new_password, 'reset_token' => $token]);

        echo "Mot de passe réinitialisé avec succès.";
    } else {
        echo "Le lien de réinitialisation est invalide ou a expiré.";
    }
}
?>
