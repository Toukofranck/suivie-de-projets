<?PHP
$connexion =  new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");
             session_start();
if (isset($_POST['send'])) {
   $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
    $password=password_hash($password,PASSWORD_DEFAULT);
    $telephone = trim($_POST['numero']);
    $status='client';
    $stmt = $connexion->prepare("INSERT INTO utilisateur (nom,prenom,email,pass_word,telephone, status_utilisateur) VALUES (?,?,?,?,?,?)");
    $stmt->execute(array($nom, $prenom, $email, $password, $telephone, $status));
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>new personnels</title>
    <link rel="stylesheet" href="../css/inscription.css">
</head>
<body>
    <div class="lo">
        <form action="" method="POST">
          <div>
          <h1> INSCRIPTION</h1>
                <hr>
        </div>
        <div class="word">
            <label for="login"> nom</label>
            
            <input type="text" name="nom"   placeholder=" votre nom" required>
          </div>
          <div class="word">
          <label for="login"> prenom</label>
          
          <input type="text" name="prenom" placeholder="mot de login" required>
        </div>
        <div class="word">
            <label for="login"> numero</label>
            
            <input type="number" name="numero" placeholder="entrez votre numero" required>
          </div>

        <div class="word">
            <label for="login"> E-mail</label>
            
            <input type="email" name="email" placeholder=" votre nom" required>
          </div>
          <div class="word">
            <label for="login">password</label>
            <input type="password" name="password" placeholder="mot de passe" required>
    
             <!--<img src="" id="eyes" onclick="changer(ValidityState)"> -->
          </div>
         
          <button type="submit" name="send" class="btn" > valider </button> 
    </div> 
            
</body>
</html>