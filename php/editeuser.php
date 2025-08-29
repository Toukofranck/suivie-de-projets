<?php
$connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");

// Récupérer les données de l'utilisateur à modifier
$id_utilisateur = $_GET['id'];
$stmt = $connexion->prepare("SELECT * FROM utilisateur WHERE id_utilisateur = :id_utilisateur");
$stmt->bindParam(':id_utilisateur', $id_utilisateur);
$stmt->execute();
$utilisateur = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Utilisateur</title>
</head>

<link rel="stylesheet" href="../css/editeuser.css">
   
   
<body>
   
    <div class="yes">
    
    <hr>
    <form  class="mb-3" action="" method="post" enctype="multipart/form-data">
    <h1>Modification des informations</h1>
        <input type="hidden" name="id_utilisateur" value="<?php echo $utilisateur['id_utilisateur']; ?>">
        <label for="nom"  class="form-label">Nom :</label><br>
        <input type="text" id="nom" class="form-control" name="nom" value="<?php echo $utilisateur['nom']; ?>" required><br><br>

        <label for="prenom"  class="form-label" >Prénom :</label><br>
        <input type="text" id="prenom" class="form-control" name="prenom" value="<?php echo $utilisateur['prenom']; ?>" required><br><br>

        <label for="email"  class="form-label" >Email :</label><br>
        <input type="email" id="email" class="form-control" name="email" value="<?php echo $utilisateur['email']; ?>" required><br><br>

        <label for="password"  class="form-label" >Mot de passe :</label><br>
        <input type="password" id="password" class="form-control" name="password"><br><br>

        <label for="numero" class="form-label" >Téléphone :</label><br>
        <input type="text" id="numero" class="form-control" name="numero" value="<?php echo $utilisateur['telephone']; ?>" required><br><br>

        <button type="submit" class="btn btn-primary d-grid w-100" id="btn" name="envoyer">Modifier</button>
    </form>
    </div>
    <?php
    // Traitement du formulaire
    if (isset($_POST['envoyer'])) {
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $email = htmlspecialchars($_POST['email']);
        $password = !empty($_POST['password']) ? sha1($_POST['password']) : $utilisateur['pass_word'];
        $telephone = htmlspecialchars($_POST['numero']);
        $id_utilisateur = htmlspecialchars($_POST['id_utilisateur']);

        $stmt = $connexion->prepare("UPDATE utilisateur SET nom = :nom, prenom = :prenom, email = :email, pass_word = :pass_word, telephone = :telephone WHERE id_utilisateur = :id_utilisateur");

        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':prenom', $prenom);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':pass_word', $password);
        $stmt->bindParam(':telephone', $telephone);
        $stmt->bindParam(':id_utilisateur', $id_utilisateur);

        if ($stmt->execute()) {
            header("Location: ../page/listeclient.php");
        } else {
            echo "Une erreur est survenue lors de la mise à jour.";
        }
    }
    ?>
</body>
</html>
