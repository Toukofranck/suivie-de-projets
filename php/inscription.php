<?php


    
    // try {
        $connexion =  new PDO("mysql:host=localhost;dbname=tcheumagam","root","");
    
        
    if(isset($_POST['send'])) {              
      $nom = htmlspecialchars($_POST['nom']);
      $prenom = htmlspecialchars($_POST['prenom']);
      $email = htmlspecialchars($_POST['email']);
      $password = sha1($_POST['password']);
      $telephone= trim($_POST['numero']);
      $stmt = $connexion->prepare("INSERT INTO utilisateur (nom, prenom, email,pass_word,telephone,status_utilisateur) VALUES (?,?,?,?,?,?)");
      $stmt ->execute(array($nom,$prenom,$email,$pass_word,$telephone,$status));

    }

   
    ?>