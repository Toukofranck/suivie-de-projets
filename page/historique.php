
<?php
session_start();


$connexion =  new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");
// Récupérer l'ID de l'utilisateur
$id_utilisateur = $_SESSION["technicien"]['idTech'];

// Récupérer l'historique de connexion depuis la base de données
$stmt = "SELECT * FROM historique_connexion WHERE user_id='$id_utilisateur' ORDER BY timestamp DESC";
$result = $connexion->query($stmt);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Historique de Connexion</title>
</head>
<link rel="stylesheet" href="../php/traitementh.php">
<body>
   
    <h1>Historique de Connexion</h1>

    <?php
    //  include'../php/traitementh.php';
    if ($result->rowCount() > 0) {
        echo "<table border='1'>";
        echo "<tr><th>Timestamp</th><th>Adresse IP</th><th>Navigateur</th></tr>";
        
        // Afficher les données
        while($row = $result->fetch()) {
            echo "<tr><td>".$row['timestamp']."</td><td>".$row['adresse_ip']."</td><td>".$row['navigateur']."</td></tr>";
        }
        
        echo "</table>";
    } else {
        echo "Aucun historique de connexion trouvé.";
    }

    ?>

    


