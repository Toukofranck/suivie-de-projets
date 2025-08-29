<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/connection.css">
    <link rel="stylesheet" href="image/portfolio_bg.jpg">
</head>
<body>

  <div class="co">

  

    <form action="php/connection.php" method="post">
      <div>

         <!-- #region 
          
        -->
        <h1 id="pin"> Bienvenue chez bidge CONSTRUCTION</h1>

      <h1>LOGIN</h1>
      <hr>
    </div>
      <div class="word">
      <label for="login"> NOM</label>
      
      <input type="text" name="login" placeholder="entrez votre login" required>
    </div>
      <div class="word">
        <label for="login">password</label>
        <input type="password" name="password" placeholder="mot de passe" required>

         <!--<img src="" id="eyes" onclick="changer(ValidityState)"> -->
      </div>
      <button class="btn" type="submit" name="connexion"> se connecter</button> 
      
      <div class="footer">
        <a href="page/inscription.php">CREE UN COMPTE...!</a>
    </div>
    </form>
  </div>
    
    
      <!-- <script src="js/chargement.js"></script> -->
</body>
</html>
