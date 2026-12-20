-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : jeu. 03 déc. 2026 à 19:56
-- Version du serveur : 5.7.24
-- Version de PHP : 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `colorcorp`
--

-- --------------------------------------------------------

--
-- Structure de la table `articles`
--

CREATE TABLE `articles` (
  `id_art` int(11) NOT NULL,
  `nom` varchar(255) DEFAULT NULL,
  `quantite` int(11) DEFAULT NULL,
  `prix` float DEFAULT NULL,
  `url_photo` varchar(255) DEFAULT NULL,
  `description` text,
  `ID_STRIPE` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `articles`
--

INSERT INTO `articles` (`id_art`, `nom`, `quantite`, `prix`, `url_photo`, `description`, `ID_STRIPE`) VALUES
(1, 'Chromapen Noir', 24, 79.99, 'images/stylonoir.png', 'Stylo intelligent capable de scanner une couleur et de la reproduire pour écrire.', NULL),
(2, 'Chromapen Blanc', 18, 79.99, 'images/styloblanc.png', 'Stylo intelligent capable de scanner une couleur et de la reproduire pour écrire.', NULL),
(3, 'Chromapen Bleu', 20, 79.99, 'images/stylobleu.png', 'Stylo intelligent capable de scanner une couleur et de la reproduire pour écrire.', NULL),
(4, 'Chromapen Feutre', 20, 89.99, 'images/feutre.png', 'Version feutre du Chromapen capable de scanner une couleur et de la reproduire avec une pointe feutre.', NULL),
(5, 'Chromapen Marqueur', 14, 94.99, 'images/marqueur.png', 'Version marqueur du Chromapen conçue pour reproduire les couleurs scannées avec un trait plus large.', NULL),
(6, 'Encre Magique', 30, 24.99, 'images/encre.png', 'Encre intelligente permettant de reproduire différentes couleurs à partir des couleurs détectées.', NULL),
(7, 'Mini Imprimante IA', 9, 129.99, 'images/imprimante.png', 'Mini imprimante intelligente utilisant une IA pour analyser et reproduire des couleurs et des créations.', NULL),
(8, 'ColorPad IA', 11, 69.99, 'images/colorpad.png', 'Palette intelligente capable de proposer des associations de couleurs grâce à une intelligence artificielle.', NULL),
(9, 'ColorScan', 18, 59.99, 'images/colorscan.png', 'Scanner de couleur permettant d analyser une teinte et de transmettre sa couleur aux appareils ColorCorp.', NULL),
(10, 'SmartBook', 25, 39.99, 'images/smartbook.png', 'Carnet intelligent compatible avec les produits ColorCorp permettant de numériser ses créations et ses notes.', NULL),
(11, 'ColorMix', 10, 149.99, 'images/color-mix.png', 'Mélange automatiquement plusieurs peintures pour créer une nouvelle teinte.', NULL),
(12, 'ColorInject', 15, 49.99, 'images/color-inject.png', 'Ajoute du pigment goutte par goutte pour ajuster la teinte de la peinture.', NULL),
(13, 'ColorRVB', 14, 79.99, 'images/color-rvb.png', 'Scanne une teinte et affiche ses pourcentages de rouge, vert et bleu pour la reproduire sur écran.', NULL),
(14, 'ColorDock', 20, 29.99, 'images/color-dock.png', 'Station de recharge de bureau pour le Chromapen.', NULL),
(15, 'ColorLight', 12, 69.99, 'images/color-light.png', 'Compare une même peinture sous une lumière chaude et une lumière froide.', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `id_client` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `adresse` text NOT NULL,
  `numero` int(11) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `mdp` varchar(255) NOT NULL,
  `ID_STRIPE` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id_client`, `nom`, `prenom`, `adresse`, `numero`, `mail`, `mdp`, `ID_STRIPE`) VALUES
(1, 'Demo 1', 'Client', 'Adresse fictive', 0, 'demo1@example.invalid', '$2y$12$3g5XTvkFVOyDgiM5yMn7VuaHW0TfniJjDFv8jk3WD8WFIW7WCkyx6', NULL),
(2, 'Demo 2', 'Client', 'Adresse fictive', 0, 'demo2@example.invalid', '$2y$12$g8eAQBgGzUQ7nqOVVAFQpuEvvQPbwD88QYi4JSrnTd3Vis.TjJ8Fu', NULL),
(3, 'Demo 3', 'Client', 'Adresse fictive', 0, 'demo3@example.invalid', '$2y$12$LIWjO8wc5nKX9Uxt.d5buO2ekbZH06GNJKR/VDp89qskNKgUFhvJq', NULL),
(4, 'Demo 4', 'Client', 'Adresse fictive', 0, 'demo4@example.invalid', '$2y$12$H1e8katS0g2lufA.ctnq2O2LH/VErQmsopNZgd5uSYGF9lQCOlOei', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

CREATE TABLE `commande` (
  `id_commande` int(11) NOT NULL,
  `id_art` int(11) NOT NULL,
  `id_client` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `envoie` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `commande`
--

INSERT INTO `commande` (`id_commande`, `id_art`, `id_client`, `quantite`, `envoie`) VALUES
(1, 1, 2, 1, 0),
(2, 2, 2, 1, 0),
(3, 7, 2, 1, 0),
(4, 2, 3, 1, 0),
(5, 8, 4, 1, 0),
(6, 5, 4, 1, 0);

-- --------------------------------------------------------

--
-- Structure de la table `commentaires`
--

CREATE TABLE `commentaires` (
  `id_commentaire` int(11) NOT NULL,
  `id_client` int(11) NOT NULL,
  `id_art` int(11) NOT NULL,
  `commentaire` text NOT NULL,
  `note` int(11) NOT NULL,
  `date_commentaire` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `likes`
--

CREATE TABLE `likes` (
  `id_like` int(11) NOT NULL,
  `id_client` int(11) NOT NULL,
  `id_commentaire` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id_message` int(11) NOT NULL,
  `id_client` int(11) NOT NULL,
  `message` varchar(256) NOT NULL,
  `date_message` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `questions`
--

CREATE TABLE `questions` (
  `id_question` int(11) NOT NULL,
  `id_client` int(11) NOT NULL,
  `id_art` int(11) NOT NULL,
  `question` text NOT NULL,
  `date_question` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `questions`
--

INSERT INTO `questions` (`id_question`, `id_client`, `id_art`, `question`, `date_question`) VALUES
(1, 3, 2, 'Message de demonstration', '2026-12-02 16:53:34'),
(2, 3, 2, 'Message de demonstration', '2026-12-02 16:59:45');

-- --------------------------------------------------------

--
-- Structure de la table `reponses`
--

CREATE TABLE `reponses` (
  `id_reponse` int(11) NOT NULL,
  `id_question` int(11) NOT NULL,
  `id_client` int(11) NOT NULL,
  `id_reponse_parent` int(11) DEFAULT NULL,
  `reponse` text NOT NULL,
  `date_reponse` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `reponses`
--

INSERT INTO `reponses` (`id_reponse`, `id_question`, `id_client`, `id_reponse_parent`, `reponse`, `date_reponse`) VALUES
(1, 1, 3, NULL, 'Message de demonstration', '2026-12-02 16:53:42'),
(2, 1, 3, NULL, 'Message de demonstration', '2026-12-02 16:53:55');

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

CREATE TABLE `reservations` (
  `id_reservation` int(11) NOT NULL,
  `id_client` int(11) NOT NULL,
  `id_art` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `date_reservation` datetime NOT NULL,
  `date_expiration` datetime NOT NULL,
  `statut` varchar(10) NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`id_reservation`, `id_client`, `id_art`, `quantite`, `date_reservation`, `date_expiration`, `statut`) VALUES
(1, 2, 7, 1, '2026-10-17 15:37:22', '2026-10-17 15:42:22', 'expiree'),
(2, 2, 2, 19, '2026-10-17 15:37:40', '2026-10-17 15:42:40', 'expiree'),
(3, 2, 2, 1, '2026-10-17 15:46:17', '2026-10-17 15:51:17', 'expiree'),
(4, 2, 2, 1, '2026-10-21 11:44:00', '2026-10-21 11:49:00', 'expiree'),
(5, 2, 1, 1, '2026-10-21 12:18:08', '2026-10-21 12:23:08', 'expiree'),
(6, 2, 6, 1, '2026-10-21 12:18:35', '2026-10-21 12:23:35', 'expiree'),
(7, 2, 2, 1, '2026-10-21 12:30:41', '2026-10-21 12:35:41', 'expiree'),
(8, 2, 7, 1, '2026-10-21 13:08:41', '2026-10-21 13:13:41', 'validee'),
(9, 3, 2, 1, '2026-11-20 00:27:11', '2026-11-20 00:32:11', 'validee'),
(10, 4, 8, 1, '2026-12-03 00:00:56', '2026-12-03 00:05:56', 'validee'),
(11, 4, 5, 1, '2026-12-03 00:01:08', '2026-12-03 00:06:08', 'validee');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id_art`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id_client`);

--
-- Index pour la table `commande`
--
ALTER TABLE `commande`
  ADD PRIMARY KEY (`id_commande`),
  ADD KEY `fk_commande_article` (`id_art`),
  ADD KEY `fk_commande_client` (`id_client`);

--
-- Index pour la table `commentaires`
--
ALTER TABLE `commentaires`
  ADD PRIMARY KEY (`id_commentaire`),
  ADD KEY `id_client` (`id_client`),
  ADD KEY `id_art` (`id_art`);

--
-- Index pour la table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id_like`),
  ADD UNIQUE KEY `id_client` (`id_client`,`id_commentaire`),
  ADD KEY `id_commentaire` (`id_commentaire`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id_message`),
  ADD KEY `fk_message_client` (`id_client`);

--
-- Index pour la table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id_question`),
  ADD KEY `id_client` (`id_client`),
  ADD KEY `id_art` (`id_art`);

--
-- Index pour la table `reponses`
--
ALTER TABLE `reponses`
  ADD PRIMARY KEY (`id_reponse`),
  ADD KEY `id_question` (`id_question`),
  ADD KEY `id_client` (`id_client`),
  ADD KEY `id_reponse_parent` (`id_reponse_parent`);

--
-- Index pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id_reservation`),
  ADD KEY `fk_reservation_client` (`id_client`),
  ADD KEY `fk_reservation_article` (`id_art`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `client`
--
ALTER TABLE `client`
  MODIFY `id_client` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `commande`
--
ALTER TABLE `commande`
  MODIFY `id_commande` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `commentaires`
--
ALTER TABLE `commentaires`
  MODIFY `id_commentaire` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `likes`
--
ALTER TABLE `likes`
  MODIFY `id_like` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id_message` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT pour la table `questions`
--
ALTER TABLE `questions`
  MODIFY `id_question` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `reponses`
--
ALTER TABLE `reponses`
  MODIFY `id_reponse` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id_reservation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commande`
--
ALTER TABLE `commande`
  ADD CONSTRAINT `fk_commande_article` FOREIGN KEY (`id_art`) REFERENCES `articles` (`id_art`),
  ADD CONSTRAINT `fk_commande_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`);

--
-- Contraintes pour la table `commentaires`
--
ALTER TABLE `commentaires`
  ADD CONSTRAINT `commentaires_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`),
  ADD CONSTRAINT `commentaires_ibfk_2` FOREIGN KEY (`id_art`) REFERENCES `articles` (`id_art`);

--
-- Contraintes pour la table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`),
  ADD CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`id_commentaire`) REFERENCES `commentaires` (`id_commentaire`);

--
-- Contraintes pour la table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_message_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`);

--
-- Contraintes pour la table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`),
  ADD CONSTRAINT `questions_ibfk_2` FOREIGN KEY (`id_art`) REFERENCES `articles` (`id_art`);

--
-- Contraintes pour la table `reponses`
--
ALTER TABLE `reponses`
  ADD CONSTRAINT `reponses_ibfk_1` FOREIGN KEY (`id_question`) REFERENCES `questions` (`id_question`),
  ADD CONSTRAINT `reponses_ibfk_2` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`),
  ADD CONSTRAINT `reponses_ibfk_3` FOREIGN KEY (`id_reponse_parent`) REFERENCES `reponses` (`id_reponse`);

--
-- Contraintes pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `fk_reservation_article` FOREIGN KEY (`id_art`) REFERENCES `articles` (`id_art`),
  ADD CONSTRAINT `fk_reservation_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
