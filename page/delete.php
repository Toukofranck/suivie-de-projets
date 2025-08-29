<?php
session_start();
try {
    $connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $user = isset($_SESSION['utilisateur']) ? $_SESSION['utilisateur'] : null;
} catch (PDOException $e) {
    echo 'Erreur : ' . $e->getMessage();
    echo 'N° : ' . $e->getCode();
    die();
}
if(isset($_GET['id'])){
    $id=$_GET['id'];
    $supp=$connexion->prepare("DELETE FROM demande WHERE id_demande=$id");
    $supp->execute();
    header('Location:listedema.php');
}
?>