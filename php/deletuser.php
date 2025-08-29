<?php
$connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");

if (isset($_GET['id'])) {
    $id_utilisateur = intval($_GET['id']);
    $stmt = $connexion->prepare("DELETE FROM utilisateur WHERE id_utilisateur = :id_utilisateur");
    $stmt->bindParam(':id_utilisateur', $id_utilisateur);

    if ($stmt->execute()) {
        header("Location:../page/listeclient.php");
        exit;
    } else {
        echo "Erreur lors de la suppression de l'utilisateur.";
    }
} else {
    echo "ID de l'utilisateur non fourni.";
}
?>
