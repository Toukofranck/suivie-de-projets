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

    if (isset($_GET['paymentId'])) {
        $paymentId = $_GET['paymentId'];

        // Récupération des détails du paiement
        $sql = "SELECT * FROM payments WHERE id = :paymentId";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':paymentId', $paymentId);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $payment = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            echo "Aucun paiement trouvé avec cet ID.";
            exit;
        }
    } else {
        echo "Aucun ID de paiement fourni.";
        exit;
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
    <title>Facture</title>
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

        .invoice-container {
            background-color: white;
            width: 600px;
            padding: 20px;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #232f3e;
            text-align: center;
            margin-bottom: 20px;
        }

        .invoice-details {
            margin-bottom: 20px;
        }

        .invoice-details p {
            margin: 5px 0;
        }

        .total-amount {
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
        }

        .print-button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
        }

        .print-button:hover {
            background-color: #45a049;
        }

        @media print {
            .print-button {
                display: none;
            }
        }
    </style>
    <script>
        function printInvoice() {
            window.print();
        }
    </script>
</head>
<body>
    <div class="invoice-container">
        <h2>Facture</h2>
        <div class="invoice-details">
            <p><strong>Nom :</strong> <?php echo htmlspecialchars($payment['fullName']); ?></p>
            <p><strong>Adresse :</strong> <?php echo htmlspecialchars($payment['address']); ?></p>
            <p><strong>Ville :</strong> <?php echo htmlspecialchars($payment['city']); ?></p>
            <p><strong>Code postal :</strong> <?php echo htmlspecialchars($payment['postalCode']); ?></p>
            <p><strong>Pays :</strong> <?php echo htmlspecialchars($payment['country']); ?></p>
            <p><strong>Nom sur la carte :</strong> <?php echo htmlspecialchars($payment['cardName']); ?></p>
            <p><strong>Numéro de carte :</strong> <?php echo str_repeat('*', strlen($payment['cardNumber']) - 4) . substr($payment['cardNumber'], -4); ?></p>
            <p><strong>Date d'expiration :</strong> <?php echo htmlspecialchars($payment['expirationDate']); ?></p>
            <p class="total-amount"><strong>Montant total :</strong> $<?php echo number_format($payment['totalAmount'], 2); ?></p>
        </div>
        <button class="print-button" onclick="printInvoice()">Imprimer la facture</button>
    </div>
</body>
</html>
