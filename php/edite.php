<!--  php 
// $connexion =  new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");

// if(isset($_POST['envoyer'])) {   
//     $nature = htmlspecialchars($_POST['nature']);
//     $cout = htmlspecialchars($_POST['cout']);
//     $date = htmlspecialchars($_POST['date']);
//     $datef = htmlspecialchars($_POST['datef']);
//     $superficie = htmlspecialchars($_POST['superficie']);
//     $description =  htmlspecialchars($_POST['description']);
//     $moi =  htmlspecialchars($_POST['moi']);
//     $fiche = $_FILES['file']['name'];
//     $genre =  htmlspecialchars($_POST['genre']);
    
//     $ext=pathinfo($fiche,PATHINFO_EXTENSION);
//     $new_fiche=$fiche;
//     move_uploaded_file($_FILES['file']['tmp_name'], '../image/'.$new_fiche);


// }
// $stmt = $connexion->prepare(" UPDATE  projet SET nature_projet='$nature_projet',cout_projet='$cout_projet', date_debut_projet='$datedebut', date_fin_projet='$datefin', description_projet='$description',fiche_plan='$fiche_plan',superficie='$superficie',type_projet='$type_projet' where id_projet = '$id_projet' ");

// if ($stmt->execute()=== true) {
   
//     header ("location: ../page/ajoutprojet.php");

// }; -->
<?php
$connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");

// Récupérer les données du projet à modifier
$id_projet = $_GET['id'];
$stmt = $connexion->prepare("SELECT * FROM projet WHERE id_projet = :id_projet");
$stmt->bindParam(':id_projet', $id_projet);
$stmt->execute();
$projet = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Projet</title>
</head>
<link rel="stylesheet" href="../css/ajoutprojet.css">
<body>
    <div class="yes">
    <h1>Mise a jours de information du Projet</h1>
    <hr>
    <form  class="mb-3" action="" method="post" enctype="multipart/form-data">
        <input type="hidden" class="form-control "name="id_projet" value="<?php echo $projet['id_projet']; ?>">
        <label for="nature" class="form-label">Nature du Projet :</label>
        <input type="text" class="form-control" id="nature" name="nature" value="<?php echo $projet['nature_projet']; ?>" required><br><br>

        <label for="cout" class="form-label">Coût du Projet :</label>
        <input type="text" class="form-control" id="cout" name="cout" value="<?php echo $projet['cout_projet']; ?>" required><br><br>

        <label for="date" class="form-label">Date de Début :</label>
        <input type="date" class="form-control "id="date" name="date" value="<?php echo $projet['date_debut_projet']; ?>" required><br><br>

        <label for="datef" class="form-label">Date de Fin :</label>
        <input type="date" class="form-control" id="datef" name="datef" value="<?php echo $projet['date_fin_projet']; ?>" required><br><br>

        <label for="superficie" class="form-label">Superficie :</label>
        <input type="text" class="form-control" id="superficie" name="superficie" value="<?php echo $projet['superficie']; ?>" required><br><br>

        <label for="description" class="form-label">Description :</label>
        <textarea id="description" name="description" required><?php echo $projet['description_projet']; ?></textarea><br><br>

        <label for="file" class="form-label">Fiche Plan :</label>
        <input type="file" class="form-control "id="file" name="file"><br><br>

        <label for="genre" class="form-label">Type de Projet :</label>
        <input type="text" class="form-control "id="genre" name="genre" value="<?php echo $projet['type_projet']; ?>" required><br><br>

        <button type="submit" id="btn"  name="envoyer"> modifier </button>
    </form>
    </div>
    <?php
    // Traitement du formulaire
    if (isset($_POST['envoyer'])) {
        $nature = htmlspecialchars($_POST['nature']);
        $cout = htmlspecialchars($_POST['cout']);
        $date = htmlspecialchars($_POST['date']);
        $datef = htmlspecialchars($_POST['datef']);
        $superficie = htmlspecialchars($_POST['superficie']);
        $description = htmlspecialchars($_POST['description']);
        $id_projet = htmlspecialchars($_POST['id_projet']);
        $fiche = $_FILES['file']['name'];
        $genre = htmlspecialchars($_POST['genre']);

        $ext = pathinfo($fiche, PATHINFO_EXTENSION);
        $new_fiche = $fiche;
        move_uploaded_file($_FILES['file']['tmp_name'], '../image/' . $new_fiche);

        $stmt = $connexion->prepare("UPDATE projet SET nature_projet = :nature_projet, cout_projet = :cout_projet, date_debut_projet = :date_debut_projet, date_fin_projet = :date_fin_projet, description_projet = :description_projet, fiche_plan = :fiche_plan, superficie = :superficie, type_projet = :type_projet WHERE id_projet = :id_projet");

        $stmt->bindParam(':nature_projet', $nature);
        $stmt->bindParam(':cout_projet', $cout);
        $stmt->bindParam(':date_debut_projet', $date);
        $stmt->bindParam(':date_fin_projet', $datef);
        $stmt->bindParam(':description_projet', $description);
        $stmt->bindParam(':fiche_plan', $new_fiche);
        $stmt->bindParam(':superficie', $superficie);
        $stmt->bindParam(':type_projet', $genre);
        $stmt->bindParam(':id_projet', $id_projet);

        if ($stmt->execute()) {
            header("Location: ../page/listeprojet.php");
        } else {
            echo "Une erreur est survenue lors de la mise à jour.";
        }
    }
    ?>
</body>
</html>


