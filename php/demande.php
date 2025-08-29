<?php
session_start();
$connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");

// Vérification de la connexion
if (!$connexion) {
    die("Connexion échouée : " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nature = $_POST['nature'];
    $date_debut = $_POST['date'];
    $date_fin = $_POST['datefin'];
    $description = $_POST['descript'];
    $superficie = $_POST['superficie'];
    $cout = $_POST['cout'];
    $id_utilisateur = $_SESSION['utilisateur']['id_utilisateur'];

    // Insertion de la demande dans la base de données
    $sql = "INSERT INTO demande (nature_demande, date_debut, date_fin, description_demande, superficie_terrain, cout_demande, id_utilisateur)
            VALUES (:nature, :date_debut, :date_fin, :description, :superficie, :cout, :id_utilisateur)";
    
    $stmt = $connexion->prepare($sql);
    $stmt->bindParam(':nature', $nature);
    $stmt->bindParam(':date_debut', $date_debut);
    $stmt->bindParam(':date_fin', $date_fin);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':superficie', $superficie);
    $stmt->bindParam(':cout', $cout);
    $stmt->bindParam(':id_utilisateur', $id_utilisateur);

    if ($stmt->execute()) {
        // Envoi de la notification par e-mail à l'administrateur
        $to = "tcheumagam@icloud.com"; // Remplacez par l'adresse e-mail de l'administrateur
        $subject = "Nouvelle demande de projet enregistrée";
        $message = "Une nouvelle demande de projet a été enregistrée.\n\n" .
                   "Nature : $nature\n" .
                   "Date de début : $date_debut\n" .
                   "Date de fin : $date_fin\n" .
                   "Description : $description\n" .
                   "Superficie : $superficie\n" .
                   "Coût : $cout\n";

        $headers = "From: patrickestecoot@gmail.com"; // Remplacez par l'adresse e-mail d'expéditeur

        mail($to, $subject, $message, $headers);

        header("Location: ../page/listedema.php"); // Redirection après enregistrement
    } else {
        echo "Erreur lors de l'enregistrement de la demande.";
    }
}
?>
