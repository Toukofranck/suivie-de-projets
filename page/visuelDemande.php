<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Statistiques Dynamiques</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        *{
            margin:0;
            padding:0;
        }
        body {
            font-family: Arial, sans-serif;
            background-color:rgb(113, 111, 111);
        }
        header {
            text-align: center;
            padding: 20px;
            background-color:rgb(72, 129, 189);
            color: white;
            font-family: time 'Times New Roman', Times, serif;
        }
        .chart-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            padding: 20px;
        }
        .chart-card {
            width: 35%;
           
            min-width: 250px;
            background:whitesmoke;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(229, 221, 221, 0.98);
            padding: 20px;
            text-align: center;
        }
        .chart-card h2 {
            color: #007bff;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

    <header>
        <h1>Tableau de Bord - Statistiques Dynamiques</h1>
    </header>

    <div class="chart-container">
        <div class="chart-card">
            <h2>Réservations</h2>
            <canvas id="reservationsChart"></canvas>
        </div>
        <div class="chart-card">
            <h2>Répartition des Projets</h2>
            <canvas id="projectsChart"></canvas>
        </div>
        <div class="chart-card">
            <h2>Revenu Mensuel</h2>
            <canvas id="monthlyRevenueChart"></canvas>
        </div>
        <div class="chart-card">
            <h2>Répartition Géographique</h2>
            <canvas id="geoChart"></canvas>
        </div>
        <div class="chart-card">
            <h2>Statistiques des utilisateurs</h2>
            <canvas id="clientsChart"></canvas>
        </div>
        <div class="chart-card">
            <h2>Statistiques des Demandes</h2>
            <canvas id="demandesStatsChart"></canvas>
        </div>
        <div class="chart-card">
            <h2>Récapitulatif Annuel</h2>
            <canvas id="annualSummaryChart"></canvas>
        </div>
    </div>

    <?php
    // Connexion à la base de données
    $host = 'localhost';
    $dbname = 'tcheumagam';
    $username = 'root';
    $password = '';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Récupération des données pour chaque graphique
        $stmtReservations = $pdo->prepare("SELECT MONTHNAME(date_debut) as month, COUNT(*) as total FROM demande GROUP BY MONTH(date_debut)");
        $stmtReservations->execute();
        $reservationsData = $stmtReservations->fetchAll(PDO::FETCH_ASSOC);

        $stmtProjects = $pdo->prepare("SELECT type_projet, COUNT(*) as total FROM projet GROUP BY type_projet");
        $stmtProjects->execute();
        $projectsData = $stmtProjects->fetchAll(PDO::FETCH_ASSOC);

        $stmtRevenue = $pdo->prepare("SELECT MONTHNAME(date_debut_projet) as month, SUM(cout_projet) as revenue FROM projet GROUP BY MONTH(date_debut_projet)");
        $stmtRevenue->execute();
        $revenueData = $stmtRevenue->fetchAll(PDO::FETCH_ASSOC);

        $stmtClients = $pdo->prepare("SELECT status_utilisateur, COUNT(*) as total FROM utilisateur GROUP BY status_utilisateur");
        $stmtClients->execute();
        $clientsData = $stmtClients->fetchAll(PDO::FETCH_ASSOC);

        $stmtDemandes = $pdo->prepare("SELECT status_demande, COUNT(*) as total FROM demande GROUP BY status_demande");
        $stmtDemandes->execute();
        $demandesData = $stmtDemandes->fetchAll(PDO::FETCH_ASSOC);

        $stmtAnnualSummary = $pdo->prepare("SELECT MONTHNAME(date_debut) as month, COUNT(*) as total FROM demande GROUP BY MONTH(date_debut)");
        $stmtAnnualSummary->execute();
        $annualData = $stmtAnnualSummary->fetchAll(PDO::FETCH_ASSOC);

        $geoData = [
            ["region" => "Région littoral", "total" => 200],
            ["region" => "Région l'est", "total" => 150],
            ["region" => "Région l'ouest", "total" => 300]
        ];

    } catch (PDOException $e) {
        echo "<p style='text-align: center; color: red;'>Erreur : " . $e->getMessage() . "</p>";
        die();
    }
    ?>

    <script>
        // Récupération des données PHP
        const reservations = <?php echo json_encode($reservationsData); ?>;
        const projects = <?php echo json_encode($projectsData); ?>;
        const revenue = <?php echo json_encode($revenueData); ?>;
        const clients = <?php echo json_encode($clientsData); ?>;
        const demandes = <?php echo json_encode($demandesData); ?>;
        const annualSummary = <?php echo json_encode($annualData); ?>;
        const geo = <?php echo json_encode($geoData); ?>;

        // Réservations
        new Chart(document.getElementById('reservationsChart'), {
            type: 'bar',
            data: {
                labels: reservations.map(item => item.month),
                datasets: [{
                    label: 'Réservations',
                    data: reservations.map(item => item.total),
                    backgroundColor: 'rgba(8, 63, 202, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });

        // Répartition des Projets
        new Chart(document.getElementById('projectsChart'), {
            type: 'pie',
            data: {
                labels: projects.map(item => item.type_projet),
                datasets: [{
                    data: projects.map(item => item.total),
                    backgroundColor: ['rgba(255, 99, 132, 0.6)', 'rgba(54, 162, 235, 0.6)', 'rgba(255, 206, 86, 0.6)']
                }]
            },
            options: { responsive: true }
        });

        // Revenus mensuels
        new Chart(document.getElementById('monthlyRevenueChart'), {
            type: 'line',
            data: {
                labels: revenue.map(item => item.month),
                datasets: [{
                    data: revenue.map(item => item.revenue),
                    borderColor: 'rgba(75, 192, 192, 1)',
                    fill: true,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)'
                }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });

        // Statistiques des Clients
        new Chart(document.getElementById('clientsChart'), {
            type: 'pie',
            data: {
                labels: clients.map(item => item.status_utilisateur),
                datasets: [{
                    data: clients.map(item => item.total),
                    backgroundColor: ['rgba(255, 99, 132, 0.7)', 'rgba(54, 162, 235, 0.7)', 'rgba(255, 206, 86, 0.7)']
                }]
            },
            options: { responsive: true }
        });

        // Statistiques des Demandes
        new Chart(document.getElementById('demandesStatsChart'), {
            type: 'bar',
            data: {
                labels: demandes.map(item => item.status_demande),
                datasets: [{
                    data: demandes.map(item => item.total),
                    backgroundColor: 'rgba(255, 159, 64, 0.7)'
                }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });

        // Récapitulatif Annuel
        new Chart(document.getElementById('annualSummaryChart'), {
            type: 'line',
            data: {
                labels: annualSummary.map(item => item.month),
                datasets: [{
                    data: annualSummary.map(item => item.total),
                    borderColor: 'rgba(153, 102, 255, 1)',
                    fill: true,
                    backgroundColor: 'rgba(153, 102, 255, 0.2)'
                }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });

        // Répartition Géographique
                // Répartition Géographique
                new Chart(document.getElementById('geoChart'), {
            type: 'doughnut',
            data: {
                labels: geo.map(item => item.region),
                datasets: [{
                    data: geo.map(item => item.total),
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(75, 192, 192, 0.7)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(75, 192, 192, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: { responsive: true }
        });
    </script>
</body>
</html>
