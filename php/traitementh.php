<?php
session_start();

// // Connexion à la base de données
// $servername = "localhost";
// $username = "votre_nom_utilisateur";
// $password = "votre_mot_de_passe";
// $dbname = "votre_nom_de_base";

// $conn = new mysqli($servername, $username, $password, $dbname);

// // Vérifier la connexion
// if ($conn->connect_error) {
//     die("Connexion échouée : " . $conn->connect_error);
// }
$connexion =  new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");
// Fonction pour obtenir l'adresse IP de l'utilisateur
function  getIPAddress()
 {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

// Exemple de connexion utilisateur (remplacez par votre propre logique de connexion)
// $user_id = 1; // Par exemple, ID de l'utilisateur connecté
$id_utilisateur = $_SESSION['id_utilisateur'];

// Récupérer les informations de connexion
$ip_address = getIPAddress();
$navigateur = $_SERVER['HTTP_USER_AGENT'];

// Enregistrer l'historique de connexion dans la base de données
$stmt= "INSERT INTO historique_connexion (user_id, adresse_ip, navigateur) VALUES ('$user_id', '$ip_address', '$navigateur')";

if ($conn->query($stmt) === TRUE) {
    echo "Historique de connexion enregistré avec succès";
} else {
    echo "Erreur d'enregistrement de l'historique : " . $conn->error;
}

// Fermer la connexion
$conn->close();
?>
