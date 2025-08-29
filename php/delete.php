<?php
$connexion =  new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");



if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $_id_utilisateur = $_GET['id'];
}
$stmt = $connexion->prepare("DELETE FROM projet where id_projet=$_id_utilisateur");

if ($stmt->execute()) {
    echo " suppression executer avec succes . $_id_utilisateur";
    header ("location: ../page/listeprojet.php");
} else {
    echo "erreur lors de suppression de la ligne .";
}
