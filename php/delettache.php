<?php
$connexion =  new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");



if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $_id_tache = $_GET['id'];
}
$stmt = $connexion->prepare("DELETE FROM tache where id_tache=$_id_tache");

if ($stmt->execute()) {
    echo " suppression executer avec succes . $_id_tache";
    header ("location: ../page/listetache.php");
} else {
    echo "erreur lors de suppression de la ligne .";
}