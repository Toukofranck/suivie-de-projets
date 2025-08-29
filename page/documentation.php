<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentation de l'Application - Gestion de Suivi de Projet</title>
    <style>
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Times New Roman', Times, serif;
    background-color: #f0f0f0;
    line-height: 1.6;
}

.header {
    background-color:rgb(106, 122, 203);
    color: white;
    padding: 20px;
    text-align: center;
}

.header h1 {
    font-size: 3rem;
    font-family: algerian
}

.nav {
    background-color:rgb(106, 122, 203);
    padding: 15px;
    text-align: center;
}

.nav ul {
    list-style-type: none;
    margin: 0 auto;
    padding: 0;
    display: flex;
    justify-content: center;
}

.nav ul li {
    margin: 0 15px;
}

.nav ul li a {
    color: white;
    text-decoration: none;
    font-size: 18px;
}

main {
    padding: 20px;
    max-width: 1200px;
    margin: 20px auto;
}

.section {
    background-color: #fff;
    padding: 30px;
    margin-bottom: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.block {
    background-color: #e9f7ef;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    transition: transform 0.2s, box-shadow 0.2s;
}

.block:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

h3 {
    color:rgb(106, 122, 203);
    margin-bottom: 15px;
    font-size: 40px;
}

h4 {
    color:rgb(106, 122, 203);
    margin-top: 20px;
    margin-bottom: 10px;
    font-size: 40px;
}

ul {
    list-style-type: disc;
    padding-left: 20px;
    margin-bottom: 20px;
}

ul li {
    margin-bottom: 10px;
}

footer {
    background-color:rgb(106, 122, 203);
    color: white;
    text-align: center;
    padding: 10px;
    position: fixed;
    bottom: 0;
    width: 100%;
}

@media (max-width: 768px) {
    .header h1 {
        font-size: 2rem;
    }

    .nav ul {
        flex-direction: column;
    }

    .nav ul li {
        margin: 10px 0;
    }

    main {
        padding: 10px;
    }

    .section {
        padding: 20px;
    }

    .block {
        padding: 15px;
    }
}

    </style>
</head>
<body>

    <header class="header">
    <button onclick="window.location.href='../sneat-1.0.0/html/dashbordclient.php'"
            style="background-color:rgb(63, 102, 130); color: white; padding: 10px 20px; border: none; cursor: pointer; font-size: 16px; border-radius: 5px; margin:7px; text-align: center;">
            Retour 
        </button>
        <h1>Documentation de l'Application</h1>
        <h2>Gestion de Suivi de Projet</h2>
    </header>
    <nav class="nav">
        <ul>
            <li><a href="#introduction">Introduction</a></li>
            <li><a href="#fonctionnalites">Fonctionnalités</a></li>
            <li><a href="#utilisation">Utilisation</a></li>
            <li><a href="#conclusion">Conclusion</a></li>
        </ul>
    </nav>
    <main>
        <section id="introduction" class="section">
            <div class="block">
                <h3>Introduction</h3>
                <p>L'application de gestion de suivi de projet est conçue pour les entreprises du secteur du bâtiment et des travaux publics (BTP). Elle offre des outils pour planifier, suivre et gérer les projets de manière efficace.</p>
            </div>
        </section>
        <section id="fonctionnalites" class="section">
            <div class="block">
                <h3>Fonctionnalités</h3>
                <ul>
                    <li>Gestion des Projets</li>
                    <li>Gestion des Tâches</li>
                    <li>Gestion des Ressources</li>
                    <li>Communication et Collaboration</li>
                    <li>Rapports et Analyse</li>
                </ul>
            </div>
        </section>
        <section id="utilisation" class="section">
            <div class="block">
                <h3>Utilisation</h3>
                <h4>Gestion des Projets</h4>
                <p><strong>Création de projets :</strong> Accédez à la section "Projets" et cliquez sur "Ajouter un projet". Remplissez les informations requises et cliquez sur "Enregistrer".</p>
                <p><strong>Suivi de l'avancement :</strong> Accédez à la section "Projets", sélectionnez un projet pour voir l'avancement et les indicateurs de statut.</p>
                <p><strong>Statut des projets :</strong> Consultez la section "Projets" pour voir le statut (en cours, terminé, en attente) de chaque projet.</p>
            </div>
            <div class="block">
                <h4>Gestion des Tâches</h4>
                <p><strong>Assignation des tâches :</strong> Ouvrez un projet, cliquez sur "Ajouter une tâche", entrez les détails et assignez la tâche à un membre de l'équipe.</p>
                <p><strong>Suivi des tâches :</strong> Accédez à la section "Tâches", filtrez les tâches par projet ou par membre de l'équipe pour voir l'avancement.</p>
                <p><strong>Priorisation des tâches :</strong> Modifiez la priorité des tâches en cliquant sur une tâche et en sélectionnant la priorité (élevée, moyenne, basse).</p>
            </div>
            <div class="block">
                <h4>Gestion des Ressources</h4>
                <p><strong>Planification des ressources :</strong> Ajoutez des ressources en accédant à la section "Ressources" et en cliquant sur "Ajouter une ressource".</p>
                <p><strong>Suivi des ressources :</strong> Consultez la liste des ressources disponibles dans la section "Ressources".</p>
                <p><strong>Historique des ressources :</strong> Sélectionnez une ressource pour voir l'historique d'utilisation dans les différents projets.</p>
            </div>
            <div class="block">
                <h4>Communication et Collaboration</h4>
                <p><strong>Messages et notifications :</strong> Utilisez la section "Messages" pour envoyer des messages et consulter les notifications.</p>
                <p><strong>Documents partagés :</strong> Partagez des documents dans la zone de partage de fichiers des projets.</p>
                <p><strong>Commentaires et notes :</strong> Ajoutez des commentaires ou des notes sur les tâches et projets pour fournir des mises à jour.</p>
            </div>
            <div class="block">
                <h4>Rapports et Analyse</h4>
                <p><strong>Rapports de performance :</strong> Générez des rapports de performance dans la section "Rapports".</p>
                <p><strong>Analyse des données :</strong> Utilisez les outils d'analyse pour identifier les tendances et les opportunités d'amélioration.</p>
                <p><strong>Export des données :</strong> Exportez les données et rapports en différents formats depuis la section "Rapports".</p>
            </div>
        </section>
        <section id="conclusion" class="section">
            <div class="block">
                <h3>Conclusion</h3>
                <p>Cette application de gestion de suivi de projet offre une solution complète pour améliorer l'efficacité et la productivité des entreprises du BTP. Utilisez cette documentation pour maîtriser les fonctionnalités et tirer le meilleur parti de l'application.</p>
            </div>
        </section>
    </main>
    <footer class="footer">
        <p>&copy; 2025 Gestion de Suivi de Projet - BTP</p>
    </footer>
</body>
</html>
