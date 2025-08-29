<?PHP
$connexion =  new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");
session_start();
if (isset($_POST['send'])) {
  $libelle = htmlspecialchars($_POST['libele']);
  $date = htmlspecialchars($_POST['date']);
  $date1 = htmlspecialchars($_POST['date1']);
  $moi =  htmlspecialchars($_POST['moi']);
  // Préparer et lier la requête d'insertion
  $stmt = $connexion->prepare("INSERT INTO tache (	libele_tache,date_debut_tache, date_fin_tache) VALUES (?, ?, ?)");
  $stmt->execute(array($libelle, $date, $date1));
  // Définir les paramètres et exécuter
  $stmt->execute();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>page d'ajout de tache </title>
  <link rel="stylesheet" href="../css/inscription.css">

</head>

<body>
  <div class="lo">
    <form class="mb-3" action="" method="POST"  enctype="multipart/form-data" >
      
      <div class="word">
        <label for="login" class="form-label"> libele</label>

        <input type="text" class="form-control" name="libele" placeholder=" entrez le libele de votre tache" required>
      </div>
      <div class="word">
        <label for="date" class="form-label"> date debut </label>

        <input type="date" class="form-control" name="date" placeholder="" required>
      </div>
      <div class="word">
        <label for="date fin" class="form-label"> date fin</label>

        <input type="date" class="form-control" name="date1" placeholder="entrez votre numero" required>
      </div>

      <select name="moi" id="slte">
        <?php
        $connexion =  new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");
        $stmt = $connexion->prepare("SELECT * FROM projet ");
        $stmt->execute();
        foreach ($stmt as $table) {

          echo '<option value="'. $table['id_projet'] .'">' . $table['nature_projet'] . '</option>';
        }
        ?>



      </select style margin-left 25%><br>
      <br>

      <button type="submit"  class="btn btn-primary d-grid w-100" name="send" class="btn"> valider </button>

  </div>



</body>

</html>