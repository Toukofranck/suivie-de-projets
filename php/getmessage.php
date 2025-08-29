<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $connexion->query("SELECT * FROM messages ORDER BY id DESC");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    displayMessages($messages);
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}

function displayMessages($messages, $reply_to = null) {
    foreach ($messages as $message) {
        if ($message['reply_to'] == $reply_to) {
            echo "<div class='message'>";
            echo "<span class='username'>" . htmlspecialchars($message['username']) . "</span>: ";
            echo htmlspecialchars($message['message']) . "<br>";
            echo "<span class='timestamp'>" . $message['timestamp'] . "</span>";
            echo " <button onclick='replyToMessage(" . $message['id'] . ")'>Répondre</button>";

            // Afficher les réponses
            echo "<div class='reply'>";
            displayMessages($messages, $message['id']);
            echo "</div>";

            echo "</div>";
        }
    }
}


?>

