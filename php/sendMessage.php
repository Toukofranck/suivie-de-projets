<?php
try {
    $connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = htmlspecialchars($_POST['username']);
        $message = htmlspecialchars($_POST['message']);
        $reply_to = $_POST['reply_to'] ? intval($_POST['reply_to']) : null;
        $stmt = $connexion->prepare("INSERT INTO messages (username, message, reply_to) VALUES (:username, :message, :reply_to)");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':message', $message);
        $stmt->bindParam(':reply_to', $reply_to);
        $stmt->execute();
    }
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
