<?php
session_start();
$connexion =  new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");

// $idUser= $_SESSION['utilisateur']['id_utilisateur'];
$stmt = $connexion->prepare("SELECT * FROM `demande`  ");
$stmt->execute();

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

    <title>| b-construction SARL liste des technicient Enregistrés</title>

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
    <?php
    // $datas=[];

    ?>

    <table class="table card-table">
    <h1 class="mb-4">liste des demandes enregistres </h1>
    <button onclick="window.location.href='../sneat-1.0.0/html/indexe.php'"
         style="background-color:rgb(63, 102, 130); 
         color: white; padding: 10px 20px; border: none;
          cursor: pointer; font-size: 16px; border-radius: 5px;
          margin:7px;
           text-align: center;">
            Retour 
        </button>
        <tr class="table-danger">
            <td>
                numero
            </td>
            <td>
             nature
            </td>
            
            <td>
                date de debut
            </td>
            <td>
               date de fin
            </td>
            
            <td>
               description
            </td>
            <td>
               superficie
            </td>
            <td>
               status
            </td>
            <td>
                 cout du projet
            </td>
            <td id="opt">
                Action
            </td>
        </tr>

        <?php


        if ($stmt->rowCount() != 0) {
            $datas = $stmt->fetchAll(PDO::FETCH_ASSOC);


            foreach ($datas as $key => $data) {
        ?>
                <tr>

                <td><?php echo ($data['id_demande']) ?></td>
                    <td><?php echo ($data['nature_demande']) ?></td>
                     <td><?php echo ($data['date_debut']) ?></td> 
                    <td><?php echo ($data['date_fin']) ?></td>
                     <td><?php echo ($data['description_demande']) ?></td> 
                     <td><?php echo ($data['superficie_terrain']) ?></td>
                     <td><?php echo ($data['status_demande']) ?></td> 
                     <td><?php echo ($data['cout_demande']) ?></td>
                    <td data-label="option">

<div class="dropdown">
         <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
           <i class="bx bx-dots-vertical-rounded"></i>
         </button>
         <div class="dropdown-menu">

         <a class="dropdown-item" href="editedem.php?id=<?php echo htmlspecialchars($data['id_demande']) ?>">✏ modifier</a>
         <a class="dropdown-item" href="delete.php?id=<?php echo htmlspecialchars($data['id_demande']) ?>">🗑 supprimer</a>
         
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

   <!-- <script>
    function modifiertableau(){
        var nom=document.getElementById('nom').value;
        var prenom=document.getElementById('prenom').value;
        var email=document.getElementById('email').value;
        var password=document.getElementById('password').value;
        var telephone=document.getElementById('telephone').value;
        var status_utilisateur=document.getElementById('status_utilisateur').value;
        var xhr=new XMLHttpRequest();


        xhr.open('POST','modifiertableau.php',true);
        
    }
   </script> -->
   <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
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