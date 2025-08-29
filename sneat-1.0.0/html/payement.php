<?php
// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tcheumagam";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    // Définir le mode d'erreur de PDO sur Exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $fullName = $_POST['fullName'];
        $address = $_POST['address'];
        $city = $_POST['city'];
        $postalCode = $_POST['postalCode'];
        $country = $_POST['country'];
        $cardName = $_POST['cardName'];
        $cardNumber = $_POST['cardNumber'];
        $expirationDate = $_POST['expirationDate'];
        $cvv = $_POST['cvv'];
        $totalAmount = 35.00; // Exemple de montant total, vous pouvez récupérer cela dynamiquement

        // Insertion du paiement dans la base de données
        $sql = "INSERT INTO payments (fullName, address, city, postalCode, country, cardName, cardNumber, expirationDate, cvv, totalAmount)
                VALUES (:fullName, :address, :city, :postalCode, :country, :cardName, :cardNumber, :expirationDate, :cvv, :totalAmount)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':fullName', $fullName);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':city', $city);
        $stmt->bindParam(':postalCode', $postalCode);
        $stmt->bindParam(':country', $country);
        $stmt->bindParam(':cardName', $cardName);
        $stmt->bindParam(':cardNumber', $cardNumber);
        $stmt->bindParam(':expirationDate', $expirationDate);
        $stmt->bindParam(':cvv', $cvv);
        $stmt->bindParam(':totalAmount', $totalAmount);

        if ($stmt->execute()) {
            $paymentId = $conn->lastInsertId();
            header("Location: generate_invoice.php?paymentId=$paymentId");
        } else {
            echo "Erreur lors de l'insertion du paiement.";
        }
    }
} catch(PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de Paiement</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .header {
            width: 100%;
            background-color: #232f3e;
            padding: 10px 0;
            text-align: center;
        }

        .header .logo img {
            width: 120px;
        }

        .payment-container {
            background-color: white;
            width: 400px;
            padding: 20px;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .payment-container h2 {
            color: #232f3e;
            margin-bottom: 20px;
            text-align: center;
        }

        .section {
            margin-bottom: 20px;
        }

        h3 {
            color: #232f3e;
            margin-bottom: 15px;
        }

        .form {
            display: flex;
            flex-direction: column;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .order-summary {
            background-color: #f9f9f9;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .order-summary p {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }

        .order-summary hr {
            border: 0;
            border-top: 1px solid #ddd;
            margin: 10px 0;
        }

        .payment-button {
            background-color: rgb(105, 123, 222);
            color: white;
            padding: 15px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }

        .payment-button:hover {
            background-color: rgb(74, 107, 168);
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">
            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a9/orange_logo.svg" alt="orange Logo">
        </div>
    </header>
    <main class="payment-container">
        <h2>Paiement</h2>
        <form action="" method="POST" class="form">
            <div class="section">
                <h3>Adresse de livraison</h3>
                <div class="form-group">
                    <label for="fullName">Nom complet</label>
                    <input type="text" id="fullName" name="fullName" required>
                </div>
                <div class="form-group">
                    <label for="address">Adresse</label>
                    <input type="text" id="address" name="address" required>
                </div>
                <div class="form-group">
                    <label for="city">Ville</label>
                    <input type="text" id="city" name="city" required>
                </div>
                <div class="form-group">
                    <label for="postalCode">Code postal</label>
                    <input type="text" id="postalCode" name="postalCode" required>
                </div>
                <div class="form-group">
                    <label for="country">Pays</label>
                    <input type="text" id="country" name="country" required>
                </div>
            </div>
            <div class="section">
                <h3>Mode de paiement</h3>
                <div class="form-group">
                    <label for="cardName">Nom sur la carte</label>
                    <input type="text" id="cardName" name="cardName" required>
                </div>
                <div class="form-group">
                    <label for="cardNumber">Numéro de carte</label>
                    <input type="text" id="cardNumber" name="cardNumber" required>
                </div>
                <div class="form-group">
                    <label for="expirationDate">Date d'expiration</label>
                    <input type="text" id="expirationDate" name="expirationDate" placeholder="MM/AA" required>
                </div>
                <div class="form-group">
                    <label for="cvv">Code de sécurité (CVV)</label>
                    <input type="text" id="cvv" name="cvv" required>
                </div>
            </div>
            <div class="section">
                <button type="submit" name="payer" class="payment-button">envoyer</button>
            </div>
        </form>
    </main>
</body>
</html>
