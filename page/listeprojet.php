<?php
session_start();
$connexion =  new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");;
$stmt = $connexion->prepare(
    "SELECT * FROM technicien"
);
$stmt->execute();
$techniciens = $stmt->fetchAll(PDO::FETCH_ASSOC);
$stmt = $connexion->prepare(
    "SELECT p.*, t.nomTech, t.prenomTech
FROM projet p
LEFT JOIN technicien t ON p.idTech = t.idTech
ORDER BY p.date_fin_projet ASC;
");
$stmt->execute();

?>

<?php
if(isset($_POST['id_projet']) && isset($_POST['technicien'])){
    $id_projet = $_POST['id_projet'];
    $id_technicien = $_POST['technicien'];
    $stmt = $connexion->prepare("UPDATE projet SET idTech = ? WHERE id_projet = ?");
    $stmt->execute(array($id_technicien, $id_projet));
    header('Location: listeprojet.php');
}
?>
<!DOCTYPE html>

<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>| b-construction SARL liste des clients Enregistrés</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../sneat-1.0.0/assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="../sneat-1.0.0/assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../sneat-1.0.0/assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../sneat-1.0.0/assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../sneat-1.0.0/assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../sneat-1.0.0/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="../sneat-1.0.0/assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="../sneat-1.0.0/assets/js/config.js"></script>
  </head>

<body>
    <!-- <div class="touko">
        <div>
            <img src="../image/logo bridge contruction.jpg" alt="">
        </div>
        <div class="th">
            <h1>Dashboard</h1>
        </div>

        <input type="search" placeholder=" recherche...">

        <img id="jph" src="../image/photo_2024-08-08_01-00-13.jpg" alt="profil">

    </div> -->








<table class="table card-table">
    <h1 class="mb-4">liste des projets enregistres</h1>
    <button onclick="window.location.href='../sneat-1.0.0/html/indexe.php'"
         style="background-color:rgb(63, 102, 130); 
         color: white; padding: 10px 20px; border: none;
          cursor: pointer; font-size: 16px; border-radius: 5px;
          margin:7px;
           text-align: center;">
            Retour 
        </button>
    <tr class="table-danger">
        <td>numero</td>
        <td>nature</td>
        <td>cout</td>
        <td>date de debut</td>
        <td>date de fin</td>
        <td>description</td>
        <td>fiche du plan</td>
        <td>superficie</td>
        <td>type du projet</td>
        <td>status du projet</td>
        <td>chef projet</td>
        <td>Action</td>
    </tr>

    <?php
    if ($stmt->rowCount() != 0) {
        $datas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($datas as $key => $data) {
    ?>
            <tr>
                <td><?php echo ($data['id_projet']) ?></td>
                <td><?php echo ($data['nature_projet']) ?></td>
                <td><?php echo ($data['cout_projet']) ?></td>
                <td><?php echo ($data['date_debut_projet']) ?></td>
                <td><?php echo ($data['date_fin_projet']) ?></td>
                <td><?php echo ($data['description_projet']) ?></td>
                <td><img src="../image/' . htmlspecialchars($projet['fiche_plan']) . '" alt="Image" width="100"></td>
                <!-- <td><php echo ($data['fiche_plan']) ?></td> -->
                <td><?php echo ($data['superficie']) ?></td>
                <td><?php echo ($data['type_projet']) ?></td>
                <td><?php echo ($data['status_projet']) ?></td>
                <td><?php
                if($data['nomTech'] == null){
                    echo "pas de technicien en charge";
                }else{
                    echo ($data['nomTech'])." ".$data['prenomTech'] ;
                }
                ?></td>
                <td data-label="option">
                    <div class="dropdown">
                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="../php/edites.php?id=<?php echo ($data['id_projet']) ?>">✏ modifier</a>
                            <a class="dropdown-item" href="../php/delete.php?id=<?php echo ($data['id_projet']) ?>">🗑supprimer</a>
                            <span class="dropdown-item" onclick="toggleTechnicienList(<?php echo $data['id_projet']; ?>)">👷‍♂️ ajouter technicien</span>
                            <a class="dropdown-item" href="tacheA.php?id=<?php echo ($data['id_projet']) ?>">👷‍♂️ ajouter une tache<a>
                            
                            <a class="dropdown-item" href="listeTacheProjet.php?id=<?php echo ($data['id_projet']) ?>">👁 voir ses taches</a>
                        </div>
                        <button class="dropdown-item" onclick="window.print()">Imprimer</button>
                    </div>
                </td>
            </tr>
            <tr id="technicien-list-<?php echo $data['id_projet']; ?>" style="display:none;">
                <td colspan="11">
                    <form action="listeprojet.php" method="post" style="display:flex; justify-content: center; align-items: center;" id="technicien-<?php echo $data['id_projet']; ?>">
                        <input type="hidden" name="id_projet" value="<?php echo $data['id_projet']; ?>">
                        <select style="width: 30%; height:2em; margin-left:20%;" name="technicien"  ?>">
                        <?php foreach ($techniciens as $technicien) { ?>
                            <option value="<?php echo $technicien['idTech']; ?>">
                                <?php echo $technicien['idTech']."-".$technicien['nomTech'] . ' ' . $technicien['prenomTech']; ?>
                            </option>
                        <?php } ?>
                    </select>
                    <button type="submit" value="Ajouter" name="ajouter" class="btn-primary">Ajouter</button>
                    <!-- <button class="btn-danger" type="reset">Annuler</button> -->
                    </form>
                </td>
            </tr>
    <?php
        }
    }
    ?>
</table>

<script>
function toggleTechnicienList(idProjet) {
    var list = document.getElementById('technicien-list-' + idProjet);
    var btnSAnnuler=document.querySelectorAll('.btn-danger');
    if (list.style.display === 'none') {
        list.style.display = 'table-row';
    } else {
        list.style.display = 'none';
    }
}

// btnSAnnuler.forEach(btn => {
//     btn.addEventListener('click', function() {
//         list.style.display = 'none';
//     });
// });
</script>



    <script src="../sneat-1.0.0/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../sneat-1.0.0/assets/vendor/libs/popper/popper.js"></script>
    <script src="../sneat-1.0.0/assets/vendor/js/bootstrap.js"></script>
    <script src="../sneat-1.0.0/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../sneat-1.0.0/assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->
    <script src="../sneat-1.0.0/assets/js/main.js"></script>

    <!-- Page JS -->

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>


</body>

</html>