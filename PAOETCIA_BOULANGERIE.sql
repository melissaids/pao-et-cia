-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : db
-- Généré le : ven. 27 fév. 2026 à 08:40
-- Version du serveur : 10.11.16-MariaDB-ubu2204
-- Version de PHP : 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `PAOETCIA_BOULANGERIE`
--
CREATE DATABASE IF NOT EXISTS `PAOETCIA_BOULANGERIE` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `PAOETCIA_BOULANGERIE`;

-- --------------------------------------------------------

--
-- Structure de la table `ALLERGENE`
--

CREATE TABLE `ALLERGENE` (
  `id_allergene` int(11) NOT NULL,
  `nom_allergene` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `ALLERGENE`
--

INSERT INTO `ALLERGENE` (`id_allergene`, `nom_allergene`) VALUES
(4, 'Fruits à coque'),
(1, 'Gluten'),
(2, 'Lactose'),
(7, 'Lupin'),
(6, 'Sésame'),
(5, 'Sulfites'),
(3, 'Œufs');

-- --------------------------------------------------------

--
-- Structure de la table `CATEGORIE`
--

CREATE TABLE `CATEGORIE` (
  `id_categorie` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `CATEGORIE`
--

INSERT INTO `CATEGORIE` (`id_categorie`, `nom`, `description`) VALUES
(1, 'Pains', 'Pains artisanaux au levain naturel'),
(2, 'Viennoiseries', 'Douceurs feuilletées au beurre de baratte'),
(3, 'Spécialités Fusion', 'Le meilleur du savoir-faire franco-portugais');

-- --------------------------------------------------------

--
-- Structure de la table `COMMANDE`
--

CREATE TABLE `COMMANDE` (
  `id_commande` int(11) NOT NULL,
  `date_commande` datetime DEFAULT current_timestamp(),
  `statut` varchar(50) DEFAULT 'En attente',
  `id_utilisateur` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `COMMANDE`
--

INSERT INTO `COMMANDE` (`id_commande`, `date_commande`, `statut`, `id_utilisateur`) VALUES
(4, '2026-02-25 20:41:35', 'En attente', 5),
(5, '2026-02-25 21:23:02', 'Prête', 7),
(6, '2026-02-26 11:26:08', 'Livrée', 7);

-- --------------------------------------------------------

--
-- Structure de la table `LIGNE_COMMANDE`
--

CREATE TABLE `LIGNE_COMMANDE` (
  `id_ligne` int(11) NOT NULL,
  `id_commande` int(11) NOT NULL,
  `id_produit` int(11) NOT NULL,
  `quantite` int(11) NOT NULL DEFAULT 1,
  `prix_unitaire` decimal(5,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `LIGNE_COMMANDE`
--

INSERT INTO `LIGNE_COMMANDE` (`id_ligne`, `id_commande`, `id_produit`, `quantite`, `prix_unitaire`) VALUES
(5, 4, 33, 1, 2.60),
(6, 4, 47, 1, 4.90),
(7, 4, 37, 1, 1.40),
(8, 5, 36, 1, 3.50),
(9, 5, 46, 1, 4.50),
(10, 5, 28, 1, 2.10),
(11, 6, 44, 1, 5.50),
(12, 6, 36, 1, 3.50);

-- --------------------------------------------------------

--
-- Structure de la table `PRODUIT`
--

CREATE TABLE `PRODUIT` (
  `id_produit` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `description_boutique` varchar(255) NOT NULL,
  `ingredients` text DEFAULT NULL,
  `prix` decimal(5,2) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `id_categorie` int(11) NOT NULL,
  `selection_accueil` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `PRODUIT`
--

INSERT INTO `PRODUIT` (`id_produit`, `nom`, `description`, `description_boutique`, `ingredients`, `prix`, `photo`, `id_categorie`, `selection_accueil`) VALUES
(1, 'Le Pão-t-âgé', 'Pain de campagne à l’ancienne, longue fermentation.', '0', 'Farine T110, levain de seigle, eau, sel', 4.50, 'paotage.png', 1, 0),
(2, 'L’Alente-joie', 'Pain de seigle dense inspiré de l’Alentejo.', '0', 'Seigle, blé, eau, sel, mélasse', 4.80, 'alentejoie.png', 1, 0),
(3, 'Le Baguett-O-Porto', 'Baguette tradition aux raisins macérés au Porto.', '0', 'Blé, eau, sel, raisins, Porto', 1.80, 'baguettoporto.png', 1, 0),
(4, 'Maïs-tre de Soi', 'Pain de maïs Broa de Milho, cœur moelleux.', '0', 'Maïs, seigle, eau bouillante, sel', 3.50, 'maistredesoi.png', 1, 1),
(5, 'Le Chouri-Chaud', 'Pain fendu fourré au chorizo portugais.', '0', 'Blé, eau, sel, chorizo', 2.50, 'chourichaud.png', 1, 0),
(6, 'Le Cereal-Kill’Azores', 'Pain multi-céréales riche en graines.', '0', 'Blé, seigle, lin, tournesol, sésame', 4.20, 'cerealkillazores.png', 1, 0),
(7, 'Le Douro-doux', 'Pain de mie à l’huile d’olive du Douro.', '0', 'Blé, lait, huile d’olive, sucre, sel', 3.90, 'dourodoux.png', 1, 0),
(8, 'Le Pão-ser l’ancre', 'Pain iodé aux algues et fleur de sel.', '0', 'Blé, algues séchées, fleur de sel', 4.00, 'paoserancre.png', 1, 0),
(9, 'Le Saint-Vinc-Pain', 'Pain de seigle noir robuste.', '0', 'Seigle, malt d’orge, eau, sel', 4.60, 'saintvincpain.png', 1, 0),
(10, 'L’Intré-Pão', 'Pain à la farine de châtaigne et noix.', '0', 'Blé, châtaigne, noix, sel', 5.20, 'intrepao.png', 1, 0),
(11, 'Le Pavot-rtugal', 'Pain blanc parsemé de graines de pavot.', '0', 'Blé, pavot bleu, sel, eau', 1.30, 'pavotrtugal.png', 1, 0),
(12, 'Le Figu-hier', 'Pain rustique aux figues et éclats d’amandes.', '0', 'Blé, figues sèches, amandes', 4.50, 'figuhier.png', 1, 0),
(13, 'Le Pão-mme de Terre', 'Pain moelleux incorporant de la pomme de terre.', '0', 'Blé, purée de pomme de terre, sel', 3.20, 'paommedeterre.png', 1, 0),
(14, 'Le Batard-o', 'Bâtard aux olives de pays et romarin.', '0', 'Blé, olives Galega, romarin', 3.80, 'batardo.png', 1, 0),
(15, 'Le Complet-ment fou', 'Pain 100% complet riche en fibres.', '0', 'Blé intégral T150, eau, sel', 4.10, 'completmentfou.png', 1, 0),
(16, 'Le Courge-ageux', 'Pain au potiron et graines de courge.', '0', 'Blé, potimarron, graines de courge', 4.30, 'courgeageux.png', 1, 0),
(17, 'Le Pão-pulaire', 'La miche de base croûtée et alvéolée.', '0', 'Farine T65, eau, sel, levure', 2.80, 'paopulaire.png', 1, 0),
(18, 'L’Épeautre-it d’esprit', 'Pain au petit épeautre, digeste.', '0', 'Petit épeautre, eau, sel', 5.50, 'epeautreilesprit.png', 1, 0),
(19, 'Le From-Agit', 'Pain brioché au fromage de brebis.', '0', 'Blé, fromage de brebis, sel, œufs', 5.90, 'fromagit.png', 1, 0),
(20, 'Le Pain-son de Voix', 'Petit pain individuel très croustillant.', '0', 'Blé, eau, sel, levure', 0.90, 'painsondevoix.png', 1, 0),
(21, 'Le Croissant-de-Lune', 'Croissant classique brossé au sirop vanillé.', '0', 'Farine, beurre, lait, sucre, œufs', 1.50, 'croissantdelune.png', 2, 0),
(22, 'L’Escarg-O-Porto', 'Pain aux raisins avec glaçage au Porto.', '0', 'Farine, beurre, lait, raisins, Porto', 2.20, 'escargoporto.png', 2, 0),
(23, 'Le Brioche-Tejo', 'Brioche tressée ultra-beurrée au gros sucre.', '0', 'Farine, beurre, œufs, sucre grain', 4.50, 'briochetejo.png', 2, 0),
(24, 'Le Choco-Lisbonne', 'Pain au chocolat intense et fleur de sel.', '0', 'Farine, beurre, chocolat 65%, sel', 1.70, 'chocolisbonne.png', 2, 0),
(25, 'La Feuill-Estrela', 'Chausson aux pommes et cannelle en étoile.', '0', 'Farine, beurre, pommes, cannelle', 2.40, 'feuillestrela.png', 2, 0),
(26, 'Le Palm-Algarve', 'Palmier géant au miel et orange.', '0', 'Farine, beurre, miel, orange', 2.50, 'palmalgarve.png', 2, 0),
(27, 'Le Cru-ffin d’Aveiro', 'Mix croissant-muffin fourré crème d’œuf.', '0', 'Farine, beurre, jaunes d’œufs, sucre', 3.80, 'cruffinaveiro.png', 2, 1),
(28, 'La Nan-t-aise', 'Brioche aux éclats de lupin grillés.', '0', 'Farine, beurre, lupin, œufs', 2.10, 'nantaise.png', 2, 0),
(29, 'Le Suisse-Bonne', 'Pain suisse crème vanille et chocolat.', '0', 'Farine, beurre, lait, chocolat, œufs', 2.30, 'suissebonne.png', 2, 0),
(30, 'Le Bostock-O-Noix', 'Brioche crème d’amande et noix de Madère.', '0', 'Brioche, amande, noix, sirop', 3.20, 'bostockonoix.png', 2, 0),
(31, 'Le Kouign-Amann-e', 'Kouign-Amann au sel de l’Atlantique.', '0', 'Farine, beurre, sucre, sel marin', 3.50, 'kouignamanne.png', 2, 0),
(32, 'Le Beign-Est', 'Bola de Berlim fourré crème de marron.', '0', 'Farine, œufs, lait, crème de marron', 2.80, 'beignest.png', 2, 0),
(33, 'La Coquille de Sintra', 'Brioche coquille parfumée à la cannelle.', '0', 'Farine, beurre, œufs, cannelle', 2.60, 'coquilledesintra.png', 2, 0),
(34, 'Le Or-Ange Mécanique', 'Roulé marmelade d’orange et pignons.', '0', 'Farine, beurre, orange, pignons', 2.90, 'orangemecanique.png', 2, 0),
(35, 'Le Tors-Ados', 'Torsade pépites de chocolat et crème.', '0', 'Farine, beurre, chocolat, lait, œufs', 2.20, 'torsados.png', 2, 0),
(36, 'La Brioche du Roi-Soleil', 'Mini Bolo Rei aux fruits confits.', '0', 'Farine, beurre, fruits confits, amandes', 3.50, 'briocheduroisoleil.png', 2, 0),
(37, 'Le Petit-Déj-O-Lait', 'Pain au lait fondant aux éclats de caramel.', '0', 'Farine, lait, beurre, caramel', 1.40, 'petitdejolait.png', 2, 0),
(38, 'Le Chauss-On-Se-Calme', 'Chausson abricots et amandes effilées.', '0', 'Farine, beurre, abricot, amandes', 2.60, 'chausseonsecalme.png', 2, 0),
(39, 'La Dan-Oise', 'Feuilleté aux fruits rouges et crème légère.', '0', 'Farine, beurre, fruits rouges, lait', 3.10, 'danoise.png', 2, 0),
(40, 'Le Sacristain-du-Sud', 'Torsade feuilletée sucre glace et amandes.', '0', 'Feuilletage, œufs, sucre, amandes', 2.00, 'sacristaindusud.png', 2, 0),
(41, 'Le Pastel de N-Île', 'Mix entre Pastel de Nata et flan parisien.', '0', 'Lait, œufs, sucre, cannelle, citron', 3.50, 'pasteldenile.png', 3, 1),
(42, 'L’Éclair de Génie-S', 'Éclair à la crème de café portugais (Bica).', '0', 'Eau, beurre, farine, œufs, café', 4.20, 'eclairdegenies.png', 3, 0),
(43, 'Le Macar-On-Din', 'Macaron ganache cerise Ginja.', '0', 'Amande, blanc d’œuf, sucre, cerise', 1.90, 'macarondin.png', 3, 0),
(44, 'La Paris-Brest-Lisbonne', 'Pâte à choux praliné et confiture de lait.', '0', 'Noisette, lait, beurre, lait concentré', 5.50, 'parisbrestlisbonne.png', 3, 0),
(45, 'Le Baba-O-Madère', 'Baba imbibé au vin de Madère.', '0', 'Farine, œufs, vin de Madère, crème', 5.80, 'babaomadere.png', 3, 0),
(46, 'La Tart-O-Citron-Vert', 'Tartelette citron vert et biscuit Maria.', '0', 'Biscuit Maria, citron vert, œufs', 4.50, 'tartocitronvert.png', 3, 0),
(47, 'Le Mille-F-Ouille', 'Mille-feuille crème diplomate cannelle.', '0', 'Beurre, lait, crème, cannelle', 4.90, 'millefouille.png', 3, 0),
(48, 'Le Religie-O-Sucre', 'Religieuse crème amande amère.', '0', 'Farine, œufs, lait, amande amère', 4.50, 'religieosucre.png', 3, 0),
(49, 'La Madeleine de Fatima', 'Madeleine miel et zeste citron vert.', '0', 'Beurre, miel, citron, farine, œufs', 1.20, 'madeleinedefatima.png', 3, 0),
(50, 'Le Financier du Douro', 'Financier amande et chocolat noir 70%.', '0', 'Beurre noisette, amande, chocolat', 2.80, 'financierdudouro.png', 3, 0),
(51, 'L’Opér-Algarve', 'Biscuit amande, café et ganache caroube.', '0', 'Amande, café, chocolat, caroube', 5.20, 'operalgarve.png', 3, 0),
(52, 'Le Saint-Honoré-S', 'Feuilletage, choux et crème vanille.', '0', 'Lait, œufs, sucre, vanille, beurre', 6.00, 'sainthonores.png', 3, 0),
(53, 'La Tropéz-Y-Amis', 'Brioche crème fleur d’oranger.', '0', 'Farine, beurre, crème, fleur d’oranger', 4.80, 'tropezyamis.png', 3, 0),
(54, 'Le Flan-boyant', 'Flan lait de coco et coco râpée.', '0', 'Lait de coco, lait, œufs, coco râpée', 3.90, 'flanboyant.png', 3, 0),
(55, 'Le Cookie-Porto', 'Cookie noix, chocolat et raisins au Porto.', '0', 'Farine, chocolat, noix, Porto', 3.00, 'cookieporto.png', 3, 0),
(56, 'Le Trianon-Tejo', 'Entremets chocolat et croustillant praliné.', '0', 'Chocolat, amande, crêpe dentelle', 5.80, 'trianontejo.png', 3, 0),
(57, 'Le Paris-Sintra', 'Chou craquelin fromage frais et cannelle.', '0', 'Fromage frais, sucre, œufs, cannelle', 4.00, 'parissintra.png', 3, 0),
(58, 'La Mering-O-Soleil', 'Meringue mangue et passion.', '0', 'Blancs d’œufs, sucre, mangue, passion', 2.50, 'meringosoleil.png', 3, 0),
(59, 'Le Cake-O-Fruits', 'Cake de voyage fruits confits et amandes.', '0', 'Farine, œufs, beurre, fruits confits', 12.00, 'cakeofruits.png', 3, 0),
(60, 'L’Amand-In-Love', 'Tartelette amandes et caramel salé.', '0', 'Amandes, beurre, sucre, crème', 4.20, 'amandinlove.png', 3, 0);

-- --------------------------------------------------------

--
-- Structure de la table `PRODUIT_ALLERGENES`
--

CREATE TABLE `PRODUIT_ALLERGENES` (
  `id_p` int(11) NOT NULL,
  `id_a` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `PRODUIT_ALLERGENES`
--

INSERT INTO `PRODUIT_ALLERGENES` (`id_p`, `id_a`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(10, 4),
(11, 1),
(12, 1),
(12, 4),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 2),
(21, 3),
(22, 2),
(22, 3),
(23, 2),
(23, 3),
(24, 2),
(24, 3),
(25, 2),
(25, 3),
(26, 2),
(26, 3),
(27, 2),
(27, 3),
(28, 2),
(28, 3),
(29, 2),
(29, 3),
(30, 2),
(30, 3),
(31, 2),
(31, 3),
(32, 2),
(32, 3),
(33, 2),
(33, 3),
(34, 2),
(34, 3),
(35, 2),
(35, 3),
(36, 2),
(36, 3),
(37, 2),
(37, 3),
(38, 2),
(38, 3),
(39, 2),
(39, 3),
(40, 2),
(40, 3);

-- --------------------------------------------------------

--
-- Structure de la table `UTILISATEUR`
--

CREATE TABLE `UTILISATEUR` (
  `id_utilisateur` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'client'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `UTILISATEUR`
--

INSERT INTO `UTILISATEUR` (`id_utilisateur`, `nom`, `prenom`, `email`, `mot_de_passe`, `role`) VALUES
(5, 'IDS', 'Melissa', 'melissadossantosderi@gmail.com', 'adminpaneltestmel', 'admin'),
(6, 'paocia', 'paocia', 'paociaadmin@email.com', '$2y$10$hbYnb5Msp1p56B84ldyIgOB7DblK2XLgZcq/z38HVrhFmGAxdKfYG', 'admin'),
(7, 'Gentil', 'eleonor', 'eleonor.gentil@email.com', '$2y$10$HuIV/Iao2QM6DnwozyusCODDp7OOuZ2NXP8PAwTtLLeOFnWGIRpxK', 'client');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `ALLERGENE`
--
ALTER TABLE `ALLERGENE`
  ADD PRIMARY KEY (`id_allergene`),
  ADD UNIQUE KEY `nom_allergene` (`nom_allergene`);

--
-- Index pour la table `CATEGORIE`
--
ALTER TABLE `CATEGORIE`
  ADD PRIMARY KEY (`id_categorie`);

--
-- Index pour la table `COMMANDE`
--
ALTER TABLE `COMMANDE`
  ADD PRIMARY KEY (`id_commande`),
  ADD KEY `id_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `LIGNE_COMMANDE`
--
ALTER TABLE `LIGNE_COMMANDE`
  ADD PRIMARY KEY (`id_ligne`),
  ADD KEY `id_commande` (`id_commande`),
  ADD KEY `id_produit` (`id_produit`);

--
-- Index pour la table `PRODUIT`
--
ALTER TABLE `PRODUIT`
  ADD PRIMARY KEY (`id_produit`),
  ADD KEY `id_categorie` (`id_categorie`);

--
-- Index pour la table `PRODUIT_ALLERGENES`
--
ALTER TABLE `PRODUIT_ALLERGENES`
  ADD PRIMARY KEY (`id_p`,`id_a`),
  ADD KEY `id_a` (`id_a`);

--
-- Index pour la table `UTILISATEUR`
--
ALTER TABLE `UTILISATEUR`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `ALLERGENE`
--
ALTER TABLE `ALLERGENE`
  MODIFY `id_allergene` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `CATEGORIE`
--
ALTER TABLE `CATEGORIE`
  MODIFY `id_categorie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `COMMANDE`
--
ALTER TABLE `COMMANDE`
  MODIFY `id_commande` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `LIGNE_COMMANDE`
--
ALTER TABLE `LIGNE_COMMANDE`
  MODIFY `id_ligne` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `PRODUIT`
--
ALTER TABLE `PRODUIT`
  MODIFY `id_produit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT pour la table `UTILISATEUR`
--
ALTER TABLE `UTILISATEUR`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `COMMANDE`
--
ALTER TABLE `COMMANDE`
  ADD CONSTRAINT `COMMANDE_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `UTILISATEUR` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `LIGNE_COMMANDE`
--
ALTER TABLE `LIGNE_COMMANDE`
  ADD CONSTRAINT `LIGNE_COMMANDE_ibfk_1` FOREIGN KEY (`id_commande`) REFERENCES `COMMANDE` (`id_commande`) ON DELETE CASCADE,
  ADD CONSTRAINT `LIGNE_COMMANDE_ibfk_2` FOREIGN KEY (`id_produit`) REFERENCES `PRODUIT` (`id_produit`) ON DELETE CASCADE;

--
-- Contraintes pour la table `PRODUIT`
--
ALTER TABLE `PRODUIT`
  ADD CONSTRAINT `PRODUIT_ibfk_1` FOREIGN KEY (`id_categorie`) REFERENCES `CATEGORIE` (`id_categorie`) ON DELETE CASCADE;

--
-- Contraintes pour la table `PRODUIT_ALLERGENES`
--
ALTER TABLE `PRODUIT_ALLERGENES`
  ADD CONSTRAINT `PRODUIT_ALLERGENES_ibfk_1` FOREIGN KEY (`id_p`) REFERENCES `PRODUIT` (`id_produit`) ON DELETE CASCADE,
  ADD CONSTRAINT `PRODUIT_ALLERGENES_ibfk_2` FOREIGN KEY (`id_a`) REFERENCES `ALLERGENE` (`id_allergene`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
