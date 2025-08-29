<?php
session_start();

// Connexion à la base de données
$connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");

function sendResetEmail($to, $token) {
    $subject = 'Réinitialisation de Mot de Passe';
    $message = "Cliquez sur ce lien pour réinitialiser votre mot de passe : https://votredomaine.com/reset_password.php?token=" . $token;
    $headers = 'From: noreply@votredomaine.com' . "\r\n" .
               'Reply-To: noreply@votredomaine.com' . "\r\n" .
               'X-Mailer: PHP/' . phpversion();

    return mail($to, $subject, $message, $headers);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
    $email = $_POST['email'];
    $token = bin2hex(random_bytes(16));
    $expiration = date('Y-m-d H:i:s', strtotime('+1 hour'));

    // Rechercher l'utilisateur par email
    $stmt = $connexion->prepare("SELECT id_utilisateur FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Insérer le jeton de réinitialisation dans la table reset_tokens
        $stmt = $connexion->prepare("INSERT INTO reset_tokens (id_utilisateur, token, expiration) VALUES (?, ?, ?)");
        $stmt->execute([$user['id_utilisateur'], $token, $expiration]);

        if (sendResetEmail($email, $token)) {
            $message = 'Un email de réinitialisation de mot de passe a été envoyé à votre adresse email.';
        } else {
            $message = 'Une erreur est survenue lors de l\'envoi de l\'email.';
        }
    } else {
        $message = 'Aucun utilisateur trouvé avec cet email.';
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['password'])) {
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $stmt = $connexion->prepare("UPDATE utilisateur SET pass_word = ? WHERE id_utilisateur = ?");
    $stmt->execute([$password, $_SESSION['reset_user_id']]);
    echo 'Votre mot de passe a été réinitialisé avec succès.';

    // Supprimer le jeton de réinitialisation utilisé
    $stmt = $connexion->prepare("DELETE FROM reset_tokens WHERE id_utilisateur = ?");
    $stmt->execute([$_SESSION['reset_user_id']]);
    
    unset($_SESSION['reset_user_id']);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réinitialisation de Mot de Passe</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php if (isset($message)) echo "<p>$message</p>"; ?>

    <h2>Demande de Réinitialisation de Mot de Passe</h2>
    <form action="" method="post">
        <label for="email">Adresse Email :</label>
        <input type="email" id="email" name="email" required>
        <button type="submit">Envoyer</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['token'])) {
        $token = $_GET['token'];
        $stmt = $connexion->prepare("SELECT * FROM reset_tokens WHERE token = ? AND expiration > NOW()");
        $stmt->execute([$token]);
        $resetToken = $stmt->fetch();

        if ($resetToken) {
            $_SESSION['reset_user_id'] = $resetToken['id_utilisateur'];
    ?>
            <h2>Réinitialisation de Mot de Passe</h2>
            <form action="" method="post">
                <label for="password">Nouveau Mot de Passe :</label>
                <input type="password" id="password" name="password" required>
                <button type="submit">Réinitialiser</button>
            </form>
    <?php
        } else {
            echo 'Jeton invalide ou expiré.';
        }
    }
    ?>
</body>
</html>
