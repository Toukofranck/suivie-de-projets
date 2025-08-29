<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=
    , initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/ajoutprojet.css">
</head>

<body>

    <div class="ajout">
        <form action="../php/ajoutprojettraitement.php" method="POST" id="myform" enctype="multipart/form-data">
            <h1> AJOUT
                PROJETS
            </h1>
            <hr>
            <label for="nature" class="form-label" > nature</label>
            <input type="text" class="form-control" name="nature" id="lname" placeholder="entrez  la nature de votre projet" required>
            <label for="cout" class="form-label" > cout </label>
            <input type="text" class="form-control" name="cout" id="fname" placeholder="entrez le cout de votre projet " required>
            <label for="date" class="form-label"> date debut </label>
            <input type="date" class="form-control" name="date" id="dt" required>
            <label for="date" class="form-label"> date fin </label>
            <input type="date"  class="form-control" name="datef" id="dt" required>
            <label for="description projet" class="form-label"> description projet </label>
            <input type="text" class="form-control" name="description" placeholder="description de votre maison" required>
            <label for="superficie" class="form-label"> superficie </label>
            <input type="text" class="form-control" name="superficie" placeholder=" entrez la superficie du terrain" id="">
            <label for="date" class="form-label"> fichier de localisation </label>
            <input type="file" class="form-control" name="file" id="fil" placeholder="choisir le fichier image">

            <select name="moi" class="form-label">
                <?php
                  $connexion =  new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");
                  $status='client';
                  $stmt = $connexion->prepare("SELECT * FROM utilisateur where status_utilisateur =:status");
               $stmt->execute(['status' => $status]);
               foreach($stmt as $table){
               echo'<option value="'.$table['id_utilisateur'].'">'.$table['nom'].'</option>';


               }
    


                ?>
                

            </select>


            <select id="slt" name="genre" class="form-label">type

                <label for="type"> type</label>
                <option value="construction" class="form-control" name="">construction</option>
                <option value="ammenagement" name="">ammenagement</option>
               
                <option value="reabilitation" name="">reabilitation </option>
            </select>

            <button type="submit" id="btn"  name="envoyer"> envoyer</button>



        </form>
    </div>


</body>

</html>