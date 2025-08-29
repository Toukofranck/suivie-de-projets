<?php
session_start();

$connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");
$id_utilisateur = $_SESSION['utilisateur']['id_utilisateur'];
$stmt = $connexion->prepare(
    "SELECT p.*, u.nom, u.prenom
     FROM projet p, utilisateur u
     WHERE p.id_utilisateur = u.id_utilisateur 
     AND u.id_utilisateur = :id_utilisateur
     AND p.status_projet IN ('termine', 'En attente')
     ORDER BY p.date_fin_projet ASC;"
);
$stmt->bindParam(':id_utilisateur', $id_utilisateur);
$stmt->execute();
$datas = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        <h1 class="mb-4">Liste des projets enregistrés</h1>
        <tr class="table-danger">
            <td>Numéro</td>
            <td>Nature</td>
            <td>Coût</td>
            <td>Date de début</td>
            <td>Date de fin</td>
            <td>Description</td>
            <td>Fiche du plan</td>
            <td>Superficie</td>
            <td>Type du projet</td>
            <td>Statut du projet</td>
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
                    <td data-label="option">
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="listeTacheProjet.php?id=<?php echo ($data['id_projet']) ?>">👁 Voir ses tâches</a>
                            </div>
                            <button class="dropdown-item" onclick="window.print()">Imprimer</button>
                        </div>
                    </td>
                </tr>
        <?php
            }
        }
        ?>
    </table>

    <script src="../sneat-1.0.0/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../sneat-1.0.0/assets/vendor/libs/popper/popper.js"></script>
    <script src="../sneat-1.0.0/assets/vendor/js/bootstrap.js"></script>
    <script src="../sneat-1.0.0/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../sneat-1.0.0/assets/vendor/js/menu.js"></script>
    <script src="../sneat-1.0.0/assets/js/main.js"></script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>
</html>
