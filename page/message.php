<?php
include'getmessage.php';
// Connexion à la base de données
$host = "localhost";
$user = "root"; // Ajustez si nécessaire
$pass = ""; // Ajustez si nécessaire
$dbname = "tcheumagam";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Gestion des requêtes AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $receiver = $_POST['receiver'];
    $message = $_POST['message'];

    if (!empty($username) && !empty($receiver) && !empty($message)) {
        $sql = $conn->prepare("INSERT INTO messages (username, receiver, message) VALUES (?, ?, ?)");
        $sql->bind_param("sss", $username, $receiver, $message);
        $sql->execute();
        $sql->close();
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Tous les champs sont obligatoires."]);
    }
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Bidirectionnel</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-size: 10Px;
        }
        #chat-container {
            width: 100%;
            max-width: 700px;
            border-radius: 10px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
        }
        #chat-header {
            background-color: #007bff;
            color: white;
            padding: 10px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
        }
        #chat-box {
            flex: 1;
            padding: 10px;
            overflow-y: auto;
            display: flex;
            flex-direction: column-reverse;
        }
        .message {
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 5px;
            background-color: #f1f1f1;
            max-width: 70%;
        }
        .message.own {
            background-color: #d4edda;
            align-self: flex-end;
        }
        #chat-input {
            display: flex;
            padding: 10px;
            background: #f7f7f7;
        }
        #chat-input input, #chat-input button {
            margin: 5px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        #chat-input input {
            flex: 1;
        }
        #chat-input button {
            background-color: #007bff;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div id="chat-container">
        <div id="chat-header">discusion</div>
        <div id="chat-box"></div>
        <div id="chat-input">
            <input type="text" id="username" placeholder="Votre nom..." required>
            <input type="text" id="chatWith" placeholder="Destinataire..." required>
            <input type="text" id="message" placeholder="Votre message..." required>
            <button onclick="sendMessage()">Envoyer</button>
        </div>
    </div>

    <script>
        function loadMessages() {
            const username = document.getElementById("username").value;
            const chatWith = document.getElementById("chatWith").value;

            fetch(`?username=${username}&chatWith=${chatWith}`)
                .then(response => response.json())
                .then(data => {
                    const chatBox = document.getElementById("chat-box");
                    chatBox.innerHTML = ""; // Réinitialiser les messages
                    data.reverse().forEach(message => {
                        const messageElement = document.createElement("div");
                        messageElement.classList.add("message");
                        if (message.username === username) {
                            messageElement.classList.add("own");
                        }
                        messageElement.innerHTML = `
                            <div><strong>${message.username}</strong>: ${message.message}</div>
                            <div class="meta">${new Date(message.timestamp).toLocaleString()}</div>
                        `;
                        chatBox.appendChild(messageElement);
                    });
                });
        }

        function sendMessage() {
            const username = document.getElementById("username").value;
            const receiver = document.getElementById("chatWith").value;
            const message = document.getElementById("message").value;

            if (username && receiver && message) {
                const formData = new FormData();
                formData.append("username", username);
                formData.append("receiver", receiver);
                formData.append("message", message);

                fetch("", { method: "POST", body: formData })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === "success") {
                            document.getElementById("message").value = ""; // Réinitialiser le champ message
                            loadMessages(); // Charger les nouveaux messages
                        } else {
                            alert(data.message || "Erreur d'envoi.");
                        }
                    });
            } else {
                alert("Veuillez remplir tous les champs.");
            }
        }

        // Rafraîchir automatiquement toutes les secondes
        setInterval(loadMessages, 1000);

        // Charger les messages au démarrage
        document.addEventListener("DOMContentLoaded", loadMessages);
    </script>
</body>
</html>
