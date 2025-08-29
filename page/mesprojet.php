<?php
session_start();
$connexion =  new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");

// $datas=[];

$stmt = $connexion->prepare("SELECT * FROM utilisateur INNER JOIN projet  ON utilisateur.id_utilisateur = projet.id_utilisateur  ");
$stmt->execute();





?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/listeclient.css">
    <link rel="stylesheet" href="../css/listedemand.css">
</head>

<body>

    <div class="touko">
        <div>
            <img src="../image/logo bridge contruction.jpg" alt="">
        </div>
        <div class="th">
            <h1>Dashboard</h1>
        </div>

        <input type="search" placeholder=" recherche...">

        <img id="jph" src="../image/photo_2024-08-08_01-00-13.jpg" alt="profil">

    </div>

    <?php
    // $datas=[];

    ?>

    <table>
        <tr class="ptg">
            <td>
                id_projet
            </td>
            <td>
                id_utilisateur
            </td>
            <td>
                nature_projet
            </td>
            <td>
                cout_projet
            </td>

            <td>
                date_debut
            </td>
            <td>
                date_fin
            </td>
            <td>
                description
            </td>
            <td>
                fichier
            </td>
            <td>
                superficie
            </td>
            <td>
                type_projet
            </td>
            <td>
                option
            </td>

        </tr>

        <?php


        if ($stmt->rowCount() != 0) {
            $datas = $stmt->fetchAll(PDO::FETCH_ASSOC);


            foreach ($datas as $key => $data) {
        ?>
                <tr>

                    <td><?php echo ($data['id_projet']) ?></td>
                    <td><?php echo ($data['id_utilisateur']) ?></td>
                    <td><?php echo ($data['nature_projet']) ?></td>
                    <td><?php echo ($data['cout_projet']) ?></td>
                    <td><?php echo ($data['date_debut_projet']) ?></td>
                    <td><?php echo ($data['date_fin_projet']) ?></td>
                    <td><?php echo ($data['description_projet']) ?></td>
                    <td><?php echo ($data['fiche_plan']) ?></td>
                    <td><?php echo ($data['superficie']) ?></td>
                    <td><?php echo ($data['type_projet']) ?></td>
                    <!-- <td><?php echo ($data['option']) ?></td> -->

                    <td> Supprimer</td>

                </tr>
        <?php
            }
        }

        ?>





    </table>

    </table>

</body>

</html>