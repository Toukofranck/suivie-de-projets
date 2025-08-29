<?php
session_start();
$connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");

$idUser = $_SESSION['utilisateur']['id_utilisateur'];
$stmt = $connexion->prepare("SELECT * FROM `projet`
 WHERE id_utilisateur = :idUser
 ORDER BY date_fin_projet ASC");
$stmt->bindParam(':idUser', $idUser);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>| b-construction SARL Historique des Projets</title>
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
        <h1 class="mb-4">Historique des demandes</h1>
        <button onclick="window.location.href='../sneat-1.0.0/html/dashbordclient.php'"
            style="background-color:rgb(63, 102, 130); color: white; padding: 10px 20px; border: none; cursor: pointer; font-size: 16px; border-radius: 5px; margin:7px; text-align: center;">
            Retour 
        </button>
        <tr class="table-danger">
            <td>Numéro</td>
            <td>Nature</td>
            <td>Coût</td>
            <td>Date de Début</td>
            <td>Date de Fin</td>
            <td>Description</td>
            <td>Superficie</td>
            <td>Type de Projet</td>
            <td>Statut</td>
            <td>Action</td>
        </tr>
        <?php
        if ($stmt->rowCount() != 0) {
            $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($projects as $project) {
        ?>
                <tr>
                    <td><?php echo htmlspecialchars($project['id_projet']); ?></td>
                    <td><?php echo htmlspecialchars($project['nature_projet']); ?></td>
                    <td><?php echo htmlspecialchars($project['cout_projet']); ?></td>
                    <td><?php echo htmlspecialchars($project['date_debut_projet']); ?></td>
                    <td><?php echo htmlspecialchars($project['date_fin_projet']); ?></td>
                    <td><?php echo htmlspecialchars($project['description_projet']); ?></td>
                    <td><?php echo htmlspecialchars($project['superficie']); ?></td>
                    <td><?php echo htmlspecialchars($project['type_projet']); ?></td>
                    <td><?php echo htmlspecialchars($project['status_projet']); ?></td>
                    <td data-label="option">
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="edit.php?id=<?php echo htmlspecialchars($project['id_projet']); ?>">✏ Modifier</a>
                                <a class="dropdown-item" href="delete.php?id=<?php echo htmlspecialchars($project['id_projet']); ?>">🗑 Supprimer</a>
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
