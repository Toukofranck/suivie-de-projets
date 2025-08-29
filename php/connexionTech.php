<?php
session_start();
try {
    $connexion = new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo 'Erreur : ' . $e->getMessage();
    echo 'N° : ' . $e->getCode();
    die();
}

if(isset($_POST['id']) && isset($_POST['email'])){
    $id = htmlspecialchars($_POST['id']);
    $email = htmlspecialchars($_POST['email']);
    $stmt = $connexion->prepare("SELECT * FROM technicien WHERE idTech = ?");
    $stmt->execute(array($id));
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if($user){
        if($email== $user['emailTech']){
          
            $_SESSION['technicien'] = $user;
            header('Location: ../sneat-1.0.0/html/dashboardTech.php');
            
        } else {
    var_dump($user['passwordTech']);

            // header('Location:connexionTech.php?error=2');

        }
    } else {
        header('Location:connexionTech.php?error=1');
    }
}
?>