-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 02 fév. 2025 à 11:14
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `tcheumagam`
--

-- --------------------------------------------------------

--
-- Structure de la table `demande`
--

DROP TABLE IF EXISTS `demande`;
CREATE TABLE IF NOT EXISTS `demande` (
  `id_demande` int NOT NULL AUTO_INCREMENT,
  `nature_demande` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `description_demande` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `superficie_terrain` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `id_utilisateur` int NOT NULL,
  PRIMARY KEY (`id_demande`),
  KEY `id_utilisateur` (`id_utilisateur`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `demande`
--

INSERT INTO `demande` (`id_demande`, `nature_demande`, `date_debut`, `date_fin`, `description_demande`, `superficie_terrain`, `id_utilisateur`) VALUES
(1, 'franck', '2024-08-02', '2024-08-10', 'hjvezbfjkogu', '5675436', 1),
(2, 'construction de r+2', '2024-08-06', '2024-08-31', 'un r+2 de 9 chambre au totale donc 5 en bas et 4 au dessus', '5675436', 1),
(3, 'construction de ', '2024-08-16', '2024-08-31', 'hgccufyhoiouguicyfyfv', '4000', 1);

-- --------------------------------------------------------

--
-- Structure de la table `facture`
--

DROP TABLE IF EXISTS `facture`;
CREATE TABLE IF NOT EXISTS `facture` (
  `id_facture` int NOT NULL AUTO_INCREMENT,
  `nom_facture` int NOT NULL,
  `prix_projet` int NOT NULL,
  `id_projet` int NOT NULL,
  PRIMARY KEY (`id_facture`),
  KEY `id_projet` (`id_projet`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `historique_connexion`
--

DROP TABLE IF EXISTS `historique_connexion`;
CREATE TABLE IF NOT EXISTS `historique_connexion` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `adresse_ip` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `navigateur` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `reply_to` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `projet`
--

DROP TABLE IF EXISTS `projet`;
CREATE TABLE IF NOT EXISTS `projet` (
  `id_projet` int NOT NULL AUTO_INCREMENT,
  `nature_projet` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cout_projet` float NOT NULL,
  `date_debut_projet` date NOT NULL,
  `date_fin_projet` date NOT NULL,
  `description_projet` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `id_utilisateur` int NOT NULL,
  `fiche_plan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `superficie` float NOT NULL,
  `type_projet` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `idTech` int DEFAULT NULL,
  PRIMARY KEY (`id_projet`),
  KEY `id_client` (`id_utilisateur`),
  KEY `fk_idTech` (`idTech`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `projet`
--

INSERT INTO `projet` (`id_projet`, `nature_projet`, `cout_projet`, `date_debut_projet`, `date_fin_projet`, `description_projet`, `id_utilisateur`, `fiche_plan`, `superficie`, `type_projet`, `idTech`) VALUES
(21, 'construction de r+2', 6000, '2024-08-24', '2024-09-08', 'amenagement d&#039;un appatement meubler', 2, '', 5675440, 'ammenagement', 6),
(22, 'construction de r+2', 6000, '2024-08-24', '2024-09-08', 'getyiugzshdigccdzhicjhsu', 2, '', 5675440, 'ammenagement', 1),
(25, 'construction de r+2', 8000000, '2025-01-22', '2025-02-28', 'bonjour je suis la description du projet', 2, '', 4000, 'ammenagement', NULL),
(30, 'construction de r+5', 8000000, '2025-01-03', '2025-01-31', 'bonjour je suis la description du projet de monsieur touko et consor', 6, 'Capture d\'écran 2024-10-20 163917.png', 4000, 'ammenagement', NULL),
(31, 'construction de r+5', 8000000, '2024-12-31', '2025-01-31', 'bonjour je suis la description du projet de monsieuryanick et consor', 7, 'Capture d\'écran 2024-10-21 220019.png', 4000, 'reabilitation', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `reset_tokens`
--

DROP TABLE IF EXISTS `reset_tokens`;
CREATE TABLE IF NOT EXISTS `reset_tokens` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_utilisateur` int NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `expiration` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_utilisateur` (`id_utilisateur`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reset_tokens`
--

INSERT INTO `reset_tokens` (`id`, `id_utilisateur`, `token`, `expiration`) VALUES
(1, 2, '41e0225ebd0b2372ae4ff22c70ee4587', '2025-01-27 10:24:48'),
(2, 2, '0d9a617f3d891a0347b5410042445efd', '2025-01-27 10:56:27'),
(3, 2, 'acaeb124a325bc89b949844363aa138f', '2025-01-30 07:54:26');

-- --------------------------------------------------------

--
-- Structure de la table `service`
--

DROP TABLE IF EXISTS `service`;
CREATE TABLE IF NOT EXISTS `service` (
  `id_service` int NOT NULL AUTO_INCREMENT,
  `nom_service` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `chef_service` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_service`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `service_utilisateur`
--

DROP TABLE IF EXISTS `service_utilisateur`;
CREATE TABLE IF NOT EXISTS `service_utilisateur` (
  `id_service` int NOT NULL,
  `id_technicien` int NOT NULL,
  KEY `id_service` (`id_service`),
  KEY `id_technicien` (`id_technicien`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `tache`
--

DROP TABLE IF EXISTS `tache`;
CREATE TABLE IF NOT EXISTS `tache` (
  `id_tache` int NOT NULL AUTO_INCREMENT,
  `libele_tache` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `date_debut_tache` date NOT NULL,
  `date_fin_tache` date NOT NULL,
  `id_projet` int NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'En attente',
  PRIMARY KEY (`id_tache`),
  KEY `id_projet` (`id_projet`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tache`
--

INSERT INTO `tache` (`id_tache`, `libele_tache`, `date_debut_tache`, `date_fin_tache`, `id_projet`, `status`) VALUES
(4, 'fondation', '2025-01-29', '2025-02-09', 0, 'En cours'),
(5, 'elevation', '2025-01-24', '2025-01-25', 0, 'En attente'),
(6, 'elevation', '2025-01-24', '2025-01-25', 0, 'Terminé'),
(7, 'elevation', '2025-01-31', '2025-02-28', 0, 'En attente'),
(8, 'elevation', '2025-01-31', '2025-02-28', 0, 'En attente'),
(9, 'crepissage ', '2025-01-01', '2025-01-30', 0, 'En attente'),
(10, 'crepissage ', '2025-01-01', '2025-01-30', 0, 'En attente'),
(11, 'fondation', '2025-01-01', '2025-01-31', 0, 'En attente'),
(12, 'fondation', '2025-01-01', '2025-01-31', 0, 'En attente'),
(13, 'carrelage', '2025-02-01', '2025-02-08', 0, 'En cours');

-- --------------------------------------------------------

--
-- Structure de la table `technicien`
--

DROP TABLE IF EXISTS `technicien`;
CREATE TABLE IF NOT EXISTS `technicien` (
  `idTech` int NOT NULL AUTO_INCREMENT,
  `nomTech` varchar(50) NOT NULL,
  `prenomTech` varchar(50) NOT NULL,
  `emailTech` varchar(100) NOT NULL,
  `passwordTech` varchar(50) NOT NULL,
  `numTech` int NOT NULL,
  PRIMARY KEY (`idTech`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `technicien`
--

INSERT INTO `technicien` (`idTech`, `nomTech`, `prenomTech`, `emailTech`, `passwordTech`, `numTech`) VALUES
(1, 'franck', 'franck', 'franck@gmail.com', '$2y$10$Q6TglCCS1kj4Qo7Q41RHReGWBGp8GdHJRZdrzxg8g3u', 6794949),
(2, 'franck', 'franck', 'franck@gmail.com', '$2y$10$7Qb2KP3XtlhF7nYZrG1xS.Ur73cblE6TSHQ1zGbYWno', 6794949),
(3, 'franck', 'franck', 'franck@gmail.com', '$2y$10$0ESTc/4A6pq7xHyjoXQ/MONfERBBFfcr3iOCMstC7CV', 6794949),
(4, 'franck', 'franck', 'franck@gmail.com', '$2y$10$JFDe9qrF4pq4heSnLAMg7O.0AamzGh4FxvrTD9ZmXPM', 6794949),
(5, 'franck', 'franck', 'franck@gmail.com', '$2y$10$D7UMg5cPuO/QWS7tIykG9uB0leoVLFVnGBeEDIe8zLq', 6794949),
(6, 'jaudel', 'merl', 'jaudel@gmail.com', '$2y$10$MG9xoYUmQxbLLtD.VwP/nOfwZHiX3Ove3kE3GhvybIp', 650090589);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `id_utilisateur` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `pass_word` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `telephone` int NOT NULL,
  `status_utilisateur` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_utilisateur`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_utilisateur`, `nom`, `prenom`, `email`, `pass_word`, `telephone`, `status_utilisateur`) VALUES
(1, 'touko', 'franck', 'francktouko04@gmail.com', 'c3d767ff086c3a18dfe29232e3d9357a861f7baf', 686450678, 'admin'),
(2, 'touko', 'franck', 'francktouko04@gmail.com', '5048a708f027d3928f92f5c6aef0d4effe123e07', 656194714, 'client'),
(6, 'geremie', 'abdel', 'jorel@gmail.com', '9d4e1e23bd5b727046a9e3b4b7db57bd8d6ee684', 678986796, 'client'),
(7, 'patrik', 'jams', 'gr@gmail.com', 'e5984fa5198e622e4d4f68682e0cbddc478a8fce', 2147483647, 'client'),
(9, 'ivan', 'junior', 'junior3@gmail.com', 'bd5e5eb049f3907175f54f5a571ba6b9fdea36ab', 656453213, 'client'),
(10, 'olivier', 'renard', 'olivier@gmail.com', 'a705da0cd6bd4d36c7eb4b2d929ea063ffa32968', 678987654, 'client'),
(11, 'fotsa', 'yan', 'YAN@gmail.com', '5e90eaa6f47b19e26e16d2964746ee6a9178e7bc', 654432312, 'client'),
(12, 'FOTSO', 'YANICK', 'FOTSO@gmail.com', '5751b808f3ee322674770d66d209ff66bb2892e3', 654238799, 'client'),
(13, 'nathan', 'joen', 'nathan@gmail.com', '77c3c4e2e0af8de4cb6e5f3926fe7fff228112e0', 698800976, 'technicient'),
(14, 'ulriche', 'loic', 'ulriche@gmail.com', '320098128710a6a199a2354267a2f7fed2fa3675', 675578465, 'client'),
(50, 'franck', 'lebron', 'lebron@gmail.com', '7654321', 677872292, 'admin'),
(51, 'franck', 'franck', 'franck@gmail.com', '6a5810b27035f980ef8adc0e8007b098fdd1d9d8', 6794949, 'technicient'),
(52, 'franck', 'franck', 'franck@gmail.com', '6a5810b27035f980ef8adc0e8007b098fdd1d9d8', 6794949, 'technicient');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur_tache`
--

DROP TABLE IF EXISTS `utilisateur_tache`;
CREATE TABLE IF NOT EXISTS `utilisateur_tache` (
  `id_technicien` int NOT NULL,
  `id_tache` int NOT NULL,
  KEY `id_tache` (`id_tache`),
  KEY `id_technicien` (`id_technicien`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `demande`
--
ALTER TABLE `demande`
  ADD CONSTRAINT `demande_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `facture`
--
ALTER TABLE `facture`
  ADD CONSTRAINT `facture_ibfk_1` FOREIGN KEY (`id_projet`) REFERENCES `projet` (`id_projet`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `projet`
--
ALTER TABLE `projet`
  ADD CONSTRAINT `fk_idTech` FOREIGN KEY (`idTech`) REFERENCES `technicien` (`idTech`);

--
-- Contraintes pour la table `reset_tokens`
--
ALTER TABLE `reset_tokens`
  ADD CONSTRAINT `reset_tokens_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
