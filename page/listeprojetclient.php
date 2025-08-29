<?php
session_start();
$connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");
$id_utilisateur = $_SESSION['utilisateur']['id_utilisateur'];
$stmt = $connexion->prepare(
    "SELECT p.*, u.nom, u.prenom
     FROM projet p, utilisateur u
     WHERE p.id_utilisateur = u.id_utilisateur 
     AND u.id_utilisateur = :id_utilisateur
     ORDER BY p.date_fin_projet ASC;"
);
$stmt->bindParam(':id_utilisateur', $id_utilisateur);
$stmt->execute();
$datas = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['id_projet']) && isset($_POST['utilisateur'])) {
    $id_projet = $_POST['id_projet'];
    $id_technicien = $_POST['utilisateur'];
    $stmt = $connexion->prepare("UPDATE projet SET id_utilisateur = ? WHERE id_projet = ?");
    $stmt->execute(array($id_technicien, $id_projet));
    header('Location: listeprojet.php');
}
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>| b-construction SARL liste des clients Enregistrés</title>
    <meta name="description" content="" />
    <link rel="icon" type="image/x-icon" href="../sneat-1.0.0/assets/img/favicon/favicon.ico" />
    <link rel="stylesheet" href="../sneat-1.0.0/assets/vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="../sneat-1.0.0/assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../sneat-1.0.0/assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../sneat-1.0.0/assets/css/demo.css" />
    <link rel="stylesheet" href="../sneat-1.0.0/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <script src="../sneat-1.0.0/assets/vendor/js/helpers.js"></script>
    <script src="../sneat-1.0.0/assets/js/config.js"></script>
</head>
<body>
    <table class="table card-table">
        <h1 class="mb-4">liste des projets enregistres</h1>
        <button onclick="window.location.href='../sneat-1.0.0/html/dashbordclient.php'"
            style="background-color:rgb(63, 102, 130); color: white; padding: 10px 20px; border: none; cursor: pointer; font-size: 16px; border-radius: 5px; margin:7px; text-align: center;">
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
            <!-- <td>technicien en charge</td> -->
            <td>Action</td>
        </tr>

        <?php
        if (!empty($datas)) {
            foreach ($datas as $data) {
        ?>
                <tr>
                    <td><?php echo ($data['id_projet']) ?></td>
                    <td><?php echo ($data['nature_projet']) ?></td>
                    <td><?php echo ($data['cout_projet']) ?></td>
                    <td><?php echo ($data['date_debut_projet']) ?></td>
                    <td><?php echo ($data['date_fin_projet']) ?></td>
                    <td><?php echo ($data['description_projet']) ?></td>
                    <td><?php echo ($data['fiche_plan']) ?></td>
                    <td><?php echo ($data['superficie']) ?></td>
                    <td><?php echo ($data['type_projet']) ?></td>
                    <td><?php echo ($data['status_projet']) ?></td>
                    <!-- <td><php
                    if($data['nomTech'] == null){
                        echo "pas de technicien en charge";
                    }else{
                        echo ($data['nomTech'])." ".$data['prenomTech'] ;
                    }
                    ?></td> -->
                    <td data-label="option">
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="listeTacheProjets.php?id=<?php echo ($data['id_projet']) ?>">👁 voir ses taches</a>
                            </div>
                            <button class="dropdown-item" onclick="window.print()">Imprimer</button>
                        </div>
                    </td>
                </tr>
                <!-- <tr id="technicien-list-<php echo $data['id_projet']; ?>" style="display:none;">
                    <td colspan="11">
                        <form action="listeprojet.php" method="post" style="display:flex; justify-content: center; align-items: center;" id="technicien-<?php echo $data['id_projet']; ?>">
                            <input type="hidden" name="id_projet" value="<php echo $data['id_projet']; ?>">
                            <select style="width: 30%; height:2em; margin-left:20%;" name="technicien"  ?>">
                            <php foreach ($techniciens as $technicien) { ?>
                                <option value="<php echo $technicien['idTech']; ?>">
                                    <php echo $technicien['idTech']."-".$technicien['nomTech'] . ' ' . $technicien['prenomTech']; ?>
                                </option>
                            <php } ?>
                        </select>
                        <button type="submit" value="Ajouter" name="ajouter" class="btn-primary">Ajouter</button>
                        </form>
                    </td>
                </tr> -->
        <?php
            }
        }
        ?>
    </table>

    <script>
    function toggleTechnicienList(idProjet) {
        var list = document.getElementById('technicien-list-' + idProjet);
        if (list.style.display === 'none') {
            list.style.display = 'table-row';
        } else {
            list.style.display = 'none';
        }
    }
    </script>

    <script src="../sneat-1.0.0/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../sneat-1.0.0/assets/vendor/libs/popper/popper.js"></script>
    <script src="../sneat-1.0.0/assets/vendor/js/bootstrap.js"></script>
    <script src="../sneat-1.0.0/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../sneat-1.0.0/assets/vendor/js/menu.js"></script>
    <script src="../sneat-1.0.0/assets/js/main.js"></script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>
</html>
