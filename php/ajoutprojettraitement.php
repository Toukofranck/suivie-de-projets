<?php
session_start();
ob_start(); // Démarrer la mise en mémoire tampon de sortie

$connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");
$connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST['envoyer'])) {
    $nature = htmlspecialchars($_POST['nature']);
    $cout = htmlspecialchars($_POST['cout']);
    $date = htmlspecialchars($_POST['date']);
    $datef = htmlspecialchars($_POST['datefin']);
    $superficie = htmlspecialchars($_POST['superficie']);
    $description = htmlspecialchars($_POST['description']);
    $moi = htmlspecialchars($_POST['moi']);
    $status = htmlspecialchars($_POST['status']);
    $genre = htmlspecialchars($_POST['genre']);
    
    $fiche = $_FILES['file']['name'];
    $ext = pathinfo($fiche, PATHINFO_EXTENSION);
    $new_fiche = uniqid() . '.' . $ext; // Générer un nom unique pour le fichier
    move_uploaded_file($_FILES['file']['tmp_name'], '../image/' . $new_fiche);
    
    $stmt = $connexion->prepare("INSERT INTO projet (nature_projet, cout_projet, date_debut_projet, date_fin_projet, description_projet, id_utilisateur, fiche_plan, superficie, status_projet, type_projet) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute(array($nature, $cout, $date, $datef, $description, $moi, $new_fiche, $superficie, $status, $genre));
    
    echo "Succès !";
    header('Location: ../page/listeprojet.php');
    ob_end_flush(); // Fin de la mise en mémoire tampon de sortie et vidage de la sortie
    exit;
}

$id_projet = $_SESSION['id_projet'];
?>

