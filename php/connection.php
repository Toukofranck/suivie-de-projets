<?php session_start();
 $connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", ""); 
if (isset($_POST['connexion'])) {
     $login = $_POST['login']; $password = $_POST['password'];
      $user = $_SESSION['id_utilisateur'];
       $stmt = $connexion->prepare("SELECT * FROM utilisateur WHERE nom =:login");
        $stmt->execute(['login' => $login]);
        
        $id_utilisateur = $_SESSION["utilisateur"]['status_utilisateur'];
         $user = $stmt->fetch(PDO::FETCH_ASSOC);
          if(strlen ($password ) <8){
             header('Location:../sneat-1.0.0/html/indexe.php'); 
             exit(); 
            }else{ 
            
                header('Location: ../products-dashboard-ui/dist/index.html ');
            } 

     
 exit(); 
  }
 
    ?>


