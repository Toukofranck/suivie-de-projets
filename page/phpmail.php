<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

session_start();
$connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");
$connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST['email'])) {
    $email = htmlspecialchars($_POST['email']);
    $stmt = $connexion->prepare("SELECT * FROM utilisateur WHERE email = :email");
    $stmt->execute(['email' => $email]);

    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $reset_token = bin2hex(random_bytes(16));
        $reset_link = "http://localhost/password_reset_form.php?token=$reset_token";

        // Sauvegarder le token dans la base de données avec une durée de validité
        $stmt = $connexion->prepare("UPDATE utilisateur SET reset_token = :reset_token, reset_token_expires = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE email = :email");
        $stmt->execute(['reset_token' => $reset_token, 'email' => $email]);

        // Envoi de l'e-mail
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.example.com'; // Remplacez par votre serveur SMTP
            $mail->SMTPAuth = true;
            $mail->Username = 'votre_email@example.com'; // Remplacez par votre adresse e-mail
            $mail->Password = 'votre_mot_de_passe'; // Remplacez par votre mot de passe
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('votre_email@example.com', 'Votre Nom');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Réinitialisation du mot de passe';
            $mail->Body = "Cliquez sur le lien suivant pour réinitialiser votre mot de passe : <a href='$reset_link'>$reset_link</a>";

            $mail->send();
            echo 'Un e-mail de réinitialisation a été envoyé.';
        } catch (Exception $e) {
            echo "Erreur lors de l'envoi de l'e-mail: {$mail->ErrorInfo}";
        }
    } else {
        echo "Adresse e-mail non trouvée.";
    }
}
?>

