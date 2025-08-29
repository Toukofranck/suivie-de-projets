<?PHP
session_start();
$connexion =  new PDO("mysql:host=localhost;dbname=tcheumagam", "root", "");

if(isset($_POST['nom'])  && isset($_POST['email']) && isset($_POST['password'])){

$nom = htmlspecialchars($_POST['nom']);
$email = htmlspecialchars($_POST['email']);
$prenom = htmlspecialchars($_POST['prenom']);
$password = htmlspecialchars($_POST['password']);
$numero = htmlspecialchars($_POST['numero']);
$password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $connexion->prepare("SELECT * FROM technicien WHERE emailTech = ?");
$stmt->execute(array($email));
$count = $stmt->rowCount();
if($count > 0){
    header('Location: ../page/ajoutepersonnel.php?error=1');
    exit();
}
else{
$stmt = $connexion->prepare("INSERT INTO technicien (nomTech,prenomTech,emailTech,passwordTech,numTech)VALUES(?,?,?,?,?)");
$stmt ->execute(array($nom,$prenom,$email,$password,$numero));

header('Location: ../page/ajoutepersonnel.php?success=1');
}
}
?>