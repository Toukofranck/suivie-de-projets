<?php
// Connexion à la base de données
$host = "localhost";
$user = "root"; // Ajustez si nécessaire
$pass = ""; // Ajustez si nécessaire
$dbname = "tcheumagam";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $currentUser = $_GET['username'];
    $chatWith = $_GET['chatWith'];

    $sql = $conn->prepare("SELECT username, message, timestamp FROM messages WHERE (username = ? AND receiver = ?) OR (receiver = ? AND  username = ?) ORDER BY timestamp ASC");
    $sql->bind_param("ssss", $currentUser, $chatWith, $currentUser, $chatWith);
    $sql->execute();
    $result = $sql->get_result();

    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
    echo json_encode($messages);
    $sql->close();
    exit;
}
?>