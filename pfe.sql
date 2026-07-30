-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 27 juil. 2026 à 23:39
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `pfe`
--

-- --------------------------------------------------------

--
-- Structure de la table `calendrier`
--

CREATE TABLE `calendrier` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `type_event` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `date_deb` datetime NOT NULL,
  `date_event` datetime DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `chat`
--

CREATE TABLE `chat` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `groupe_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `etudiant`
--

CREATE TABLE `etudiant` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `groupe_id` bigint(20) UNSIGNED DEFAULT NULL,
  `matricule` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `events`
--

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `date_debut` datetime NOT NULL,
  `date_fin` datetime NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `events`
--

INSERT INTO `events` (`id`, `titre`, `date_debut`, `date_fin`, `type`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Soutenance de la première vague', '2026-08-06 00:00:00', '2026-08-13 00:00:00', 'Soutenance', 'Cette soutenance concerne seulement les étudiants de la première vague et ce n\'est pas interdit aussi autres étudiants de participées à la soutenance.', '2026-07-25 06:41:32', '2026-07-25 06:41:32'),
(2, 'Dépôt des mémoires', '2026-07-27 00:00:00', '2026-08-03 00:00:00', 'Livrables', 'Aucun retard n\'est toléré.', '2026-07-25 06:43:23', '2026-07-25 06:43:23'),
(3, 'SORTIE', '2026-07-27 00:00:00', '2026-07-29 00:00:00', 'PÉDAGOGIQUE', 'TRES IMPORTANT POUR TOUT LE MONDE', '2026-07-26 04:16:38', '2026-07-26 04:16:38'),
(4, 'Dépôt des mémoires', '2026-08-03 00:00:00', '2026-08-04 00:00:00', 'Soutenance', 'Pour un bon déroulement de la soutenance des projets de fin d\'année, nous invitons les étudiant(es) à respecter ce programme pour ne pas être étonné(es) après.', '2026-07-26 15:45:16', '2026-07-26 15:45:16');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `groupes`
--

CREATE TABLE `groupes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `chef_id` bigint(20) UNSIGNED NOT NULL,
  `statut` enum('en_attente','verrouille') NOT NULL DEFAULT 'en_attente',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `encadrant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sujet_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `groupes`
--

INSERT INTO `groupes` (`id`, `nom`, `description`, `chef_id`, `statut`, `created_at`, `updated_at`, `encadrant_id`, `sujet_id`) VALUES
(3, 'Savoir', NULL, 19, 'en_attente', '2026-07-26 16:30:11', '2026-07-26 16:30:11', 11, 6);

-- --------------------------------------------------------

--
-- Structure de la table `invitation_groups`
--

CREATE TABLE `invitation_groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `livrables`
--

CREATE TABLE `livrables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `groupe_id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(255) DEFAULT NULL,
  `fichier_path` varchar(255) DEFAULT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'depose',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `livrables`
--

INSERT INTO `livrables` (`id`, `groupe_id`, `titre`, `fichier_path`, `statut`, `created_at`, `updated_at`) VALUES
(1, 3, 'Rapport provisoire', 'livrables/kB6TWTKTS7aaOPPbrOTQvOE7B3ThP0Bp23kyvdJ4.pdf', 'déposé', '2026-07-27 18:51:09', '2026-07-27 18:51:09');

-- --------------------------------------------------------

--
-- Structure de la table `message`
--

CREATE TABLE `message` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `contient` text NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `groupe_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `message`
--

INSERT INTO `message` (`id`, `contient`, `sender_id`, `groupe_id`, `created_at`, `updated_at`) VALUES
(1, 'Bonjour chers étudiants', 11, 3, '2026-07-27 05:53:07', '2026-07-27 05:53:07'),
(2, 'oui oui madame comment vous allez?', 19, 3, '2026-07-27 17:56:56', '2026-07-27 17:56:56');

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2020_7_18_00007_create_Sujet_table', 1),
(6, '20219_7_18_00008_create_Groupe_table', 1),
(7, '2026_07_21_133534_create_invitation_groups_table', 1),
(8, '2026_07_23_104643_add_encadrant_id_to_groupes_table', 1),
(9, '2026_07_23_113034_add_statut_to_sujets_table', 1),
(10, '2026_07_23_114551_create_livrables_table', 1),
(11, '2026_07_23_120035_create_soutenances_table', 1),
(12, '2026_07_23_120703_create_rapports_table', 1),
(13, '2026_07_25_071142_create_events_table', 1),
(14, '2026_7_18_000009_create_Etudiant_table', 1),
(15, '2026_7_18_00001_create_Calendrier_table', 1),
(16, '2026_7_18_00002_create_Chat_table', 1),
(17, '2026_7_18_00003_create_Livrable_table', 1),
(18, '2026_7_18_00004_create_Message_tabl', 1),
(19, '2026_7_18_00005_create_Notification_table', 1),
(20, '2026_7_18_00006_create_Rapport_table', 1),
(21, '2026_07_25_101327_add_cible_to_notifications_table', 2),
(22, '2026_07_26_084234_add_sujet_id_to_groupes_table', 3);

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `cible` varchar(255) NOT NULL DEFAULT 'tous',
  `type` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `titre`, `message`, `cible`, `type`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 2, 'Notification Générale', 'Pour la bonne gestion des projets de fin années, nous invitons les enseignants comme les étudiants à une réunion le vendredi prochain à 9h dans la salle C1.', 'tous', NULL, 0, '2026-07-25 08:10:24', '2026-07-25 08:10:24'),
(2, 2, 'Notification Générale', 'Pour les dépôts de mémoire de soutenance nous invitons tous les étudiants prêtes de venir une formulaire à l\'école le vendredi prochain.', 'tous', NULL, 0, '2026-07-26 15:49:28', '2026-07-26 15:49:28'),
(3, 2, 'Notification Générale', 'Il y aura une sensibilisation à l\'école le lundi prochain concernant les informations de nos départements et leurs fonctionnalités.', 'tous', NULL, 0, '2026-07-26 15:52:12', '2026-07-26 15:52:12');

-- --------------------------------------------------------

--
-- Structure de la table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `rapport`
--

CREATE TABLE `rapport` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `chemin_fichier` varchar(255) NOT NULL,
  `date_creation` datetime NOT NULL,
  `groupe_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `rapports`
--

CREATE TABLE `rapports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `groupe_id` bigint(20) UNSIGNED DEFAULT NULL,
  `titre` varchar(255) DEFAULT NULL,
  `fichier_path` varchar(255) DEFAULT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'en_attente',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `soutenances`
--

CREATE TABLE `soutenances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `groupe_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date_soutenance` date DEFAULT NULL,
  `salle` varchar(255) DEFAULT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'programmee',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `sujets`
--

CREATE TABLE `sujets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'disponible',
  `description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'disponible',
  `type` varchar(255) DEFAULT NULL,
  `niveau` varchar(255) DEFAULT NULL,
  `mot_cle` varchar(255) DEFAULT NULL,
  `date_limite` date DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `encadrant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `sujets`
--

INSERT INTO `sujets` (`id`, `titre`, `statut`, `description`, `status`, `type`, `niveau`, `mot_cle`, `date_limite`, `user_id`, `encadrant_id`, `created_at`, `updated_at`) VALUES
(4, 'installation linux', 'disponible', 'Très important pour tous les étudiants.', 'disponible', NULL, NULL, NULL, NULL, NULL, 11, '2026-07-26 15:55:21', '2026-07-26 16:03:34'),
(5, 'Gestion des projets de fin d\'année', 'refuse', 'Un sujet très intéressant et permet à l\'administration d\'une école de bien gérer ces projets de fin d\'année.', 'disponible', NULL, NULL, NULL, NULL, NULL, 11, '2026-07-26 15:57:55', '2026-07-26 16:03:31'),
(6, 'Installation de laravel', 'disponible', 'C\'est un sujet plus intéressant surtout pour les étudiants en programmation. Ce sujet vous permettra de maîtriser correctement laravel et ses fonctionnalités.', 'disponible', NULL, NULL, NULL, NULL, NULL, 11, '2026-07-26 16:02:16', '2026-07-26 16:03:27'),
(7, 'Création d\'un site Web pour la gestion des médicaments à la pharmacie', 'refuse', 'Ce site permettra de savoir à tout moment de savoir les médicaments disponibles, vendus, leurs prix ainsi que que les ventes journalières', 'disponible', NULL, NULL, NULL, NULL, NULL, 7, '2026-07-26 16:10:41', '2026-07-26 16:15:10'),
(8, 'Création d\'un site Web pour la gestion de vente des produit en ligne', 'disponible', 'Gérer les livraisons en même les types de produits disponibles par catégorie et toutes autres informations concernant le produit.', 'disponible', NULL, NULL, NULL, NULL, NULL, 7, '2026-07-26 16:14:45', '2026-07-26 16:14:58'),
(9, 'Architecture des ordinateurs', 'disponible', 'Ce projets permettra de citer les types architecture d\'ordinateurs et leurs fonctionnalité.', 'disponible', NULL, NULL, NULL, NULL, NULL, 13, '2026-07-26 16:22:59', '2026-07-26 16:33:24'),
(10, 'Installation d\'un réseau WLAN', 'disponible', 'On tiendra compte de ces généralités.', 'disponible', NULL, NULL, NULL, NULL, NULL, 13, '2026-07-26 16:24:35', '2026-07-26 16:33:29');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'etudiant',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `groupe_id` bigint(20) UNSIGNED DEFAULT NULL,
  `invitation_groupe_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`, `groupe_id`, `invitation_groupe_id`) VALUES
(2, 'Chef Département Test', 'chef@eneam.bj', NULL, '$2y$10$Kw.UNL5kp4NMJps1xTiOdeafziegtlGUsZQJqmr18u.tEVwD5DlS2', 'chef', NULL, '2026-07-25 06:32:22', '2026-07-25 06:32:22', NULL, NULL),
(7, 'Dr.KODJO Célestin', 'celestin@etud.eneam.bj', NULL, '$2y$10$MBdWq6AvUSjP6vqC5eTsN.0WMSioK5MJ8WfR006LK/PBvid5ZSlFe', 'encadrant', NULL, '2026-07-26 15:10:01', '2026-07-26 15:10:01', NULL, NULL),
(10, 'Dr.IROKO Damienne', 'damienne@etud.eneam.bj', NULL, '$2y$10$RMvXhw7PHsCNKXtL4ESh1uTcvhdkoZ7Ed.m0hIOVYpCOar/wlByDO', 'encadrant', NULL, '2026-07-26 15:27:42', '2026-07-26 15:27:42', NULL, NULL),
(11, 'Dr.ABBALO Merveille', 'merveille@etud.eneam.bj', NULL, '$2y$10$GkIw6VKLs4lBGlgySe0qleU9Af2JWNRzqvCRTc6VSWbCXnQ2wPQdy', 'encadrant', NULL, '2026-07-26 15:28:53', '2026-07-26 15:28:53', 3, NULL),
(12, 'Dr.KOSSI Abel', 'abel@etud.eneam.bj', NULL, '$2y$10$MXrwu2SeLzn/Au1ZyD5fBO5YsNla9XIemGZDr1QTO1u9y9LJ6ms5i', 'encadrant', NULL, '2026-07-26 15:29:48', '2026-07-26 15:29:48', NULL, NULL),
(13, 'Mme.SODJINOU Rufine', 'rufine@etud.eneam.bj', NULL, '$2y$10$QvJOzMqPB5M9tCvhd9cjyOhF7vy9vCAmZNkzslzdjSgJ4Lk2QTire', 'encadrant', NULL, '2026-07-26 15:30:55', '2026-07-26 15:30:55', NULL, NULL),
(14, 'Dr.SOGLO Boris', 'boris@etud.eneam.bj', NULL, '$2y$10$ynM7T8CB37ErfEXmcTRWyOKSnWI06OGxbCivmwTeRj/UxevtKTOwK', 'encadrant', NULL, '2026-07-26 15:35:02', '2026-07-26 15:35:02', NULL, NULL),
(15, 'Dr.KOSSI Emmanuel', 'emmanuel@etud.eneam.bj', NULL, '$2y$10$Uqb9tm.YOorc4sGtoh.VdOQZx5B32zCNcLBs1UI5SwgGDHlvWZGOy', 'encadrant', NULL, '2026-07-26 15:37:00', '2026-07-26 15:37:00', NULL, NULL),
(16, 'Dr.DOSSOU Michel', 'michel@etud.eneam.bj', NULL, '$2y$10$DqYcqmvIbZMKcK60OhBH0OtVpLQjpZFmVRmQlB9TvgbKYgs0Bw70W', 'encadrant', NULL, '2026-07-26 15:38:47', '2026-07-26 15:38:47', NULL, NULL),
(17, 'Mme. AZONGNIMON Christy', 'christy@etud.eneam.bj', NULL, '$2y$10$H.HKfPZ4Wy7pHxwjXvgVAuFe1Vo57EQXdqpZx/R22mAuV2FM3rDjC', 'encadrant', NULL, '2026-07-26 15:39:45', '2026-07-26 15:39:45', NULL, NULL),
(18, 'Dr.HAGBE Caleb', 'caleb@etud.eneam.bj', NULL, '$2y$10$F28Xnf3Lzfpcprqwb5PHWO2xA9Mw4FJvAe4f36GjqOHziOT52Obsu', 'encadrant', NULL, '2026-07-26 15:41:08', '2026-07-26 15:41:08', NULL, NULL),
(19, 'AZONGNIMON Christian', 'christian@etud.eneam.bj', NULL, '$2y$10$GInzfXcNRR/l2t2WMT..Mu.yTOfdTbPc9ltbMac1KV65C49KBY0vW', 'etudiant', NULL, '2026-07-26 16:26:03', '2026-07-26 16:30:12', 3, NULL),
(20, 'DOFONSOUHOU Martiale', 'martiale@etud.eneam.bj', NULL, '$2y$10$6aiAHguPjoAYWuAI94tfr.LBI/0Na6/3JCVoqMww7IAHsZ2sSuBoW', 'etudiant', NULL, '2026-07-26 16:28:53', '2026-07-26 16:30:12', 3, NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `calendrier`
--
ALTER TABLE `calendrier`
  ADD PRIMARY KEY (`id`),
  ADD KEY `calendrier_user_id_foreign` (`user_id`);

--
-- Index pour la table `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chat_groupe_id_foreign` (`groupe_id`);

--
-- Index pour la table `etudiant`
--
ALTER TABLE `etudiant`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `etudiant_matricule_unique` (`matricule`),
  ADD KEY `etudiant_user_id_foreign` (`user_id`),
  ADD KEY `etudiant_groupe_id_foreign` (`groupe_id`);

--
-- Index pour la table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `groupes`
--
ALTER TABLE `groupes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `groupes_chef_id_foreign` (`chef_id`),
  ADD KEY `groupes_encadrant_id_foreign` (`encadrant_id`),
  ADD KEY `groupes_sujet_id_foreign` (`sujet_id`);

--
-- Index pour la table `invitation_groups`
--
ALTER TABLE `invitation_groups`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `livrables`
--
ALTER TABLE `livrables`
  ADD PRIMARY KEY (`id`),
  ADD KEY `livrables_groupe_id_foreign` (`groupe_id`);

--
-- Index pour la table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`),
  ADD KEY `message_sender_id_foreign` (`sender_id`),
  ADD KEY `message_groupe_id_foreign` (`groupe_id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`);

--
-- Index pour la table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Index pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Index pour la table `rapport`
--
ALTER TABLE `rapport`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rapport_groupe_id_foreign` (`groupe_id`);

--
-- Index pour la table `rapports`
--
ALTER TABLE `rapports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rapports_groupe_id_foreign` (`groupe_id`);

--
-- Index pour la table `soutenances`
--
ALTER TABLE `soutenances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `soutenances_groupe_id_foreign` (`groupe_id`);

--
-- Index pour la table `sujets`
--
ALTER TABLE `sujets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sujets_user_id_foreign` (`user_id`),
  ADD KEY `sujets_encadrant_id_foreign` (`encadrant_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_groupe_id_foreign` (`groupe_id`),
  ADD KEY `users_invitation_groupe_id_foreign` (`invitation_groupe_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `calendrier`
--
ALTER TABLE `calendrier`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `chat`
--
ALTER TABLE `chat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `etudiant`
--
ALTER TABLE `etudiant`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `groupes`
--
ALTER TABLE `groupes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `invitation_groups`
--
ALTER TABLE `invitation_groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `livrables`
--
ALTER TABLE `livrables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `message`
--
ALTER TABLE `message`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `rapport`
--
ALTER TABLE `rapport`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `rapports`
--
ALTER TABLE `rapports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `soutenances`
--
ALTER TABLE `soutenances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `sujets`
--
ALTER TABLE `sujets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `calendrier`
--
ALTER TABLE `calendrier`
  ADD CONSTRAINT `calendrier_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `chat`
--
ALTER TABLE `chat`
  ADD CONSTRAINT `chat_groupe_id_foreign` FOREIGN KEY (`groupe_id`) REFERENCES `groupes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `etudiant`
--
ALTER TABLE `etudiant`
  ADD CONSTRAINT `etudiant_groupe_id_foreign` FOREIGN KEY (`groupe_id`) REFERENCES `groupes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `etudiant_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `groupes`
--
ALTER TABLE `groupes`
  ADD CONSTRAINT `groupes_chef_id_foreign` FOREIGN KEY (`chef_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `groupes_encadrant_id_foreign` FOREIGN KEY (`encadrant_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `groupes_sujet_id_foreign` FOREIGN KEY (`sujet_id`) REFERENCES `sujets` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `livrables`
--
ALTER TABLE `livrables`
  ADD CONSTRAINT `livrables_groupe_id_foreign` FOREIGN KEY (`groupe_id`) REFERENCES `groupes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `message`
--
ALTER TABLE `message`
  ADD CONSTRAINT `message_groupe_id_foreign` FOREIGN KEY (`groupe_id`) REFERENCES `groupes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `message_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `rapport`
--
ALTER TABLE `rapport`
  ADD CONSTRAINT `rapport_groupe_id_foreign` FOREIGN KEY (`groupe_id`) REFERENCES `groupes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `rapports`
--
ALTER TABLE `rapports`
  ADD CONSTRAINT `rapports_groupe_id_foreign` FOREIGN KEY (`groupe_id`) REFERENCES `groupes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `soutenances`
--
ALTER TABLE `soutenances`
  ADD CONSTRAINT `soutenances_groupe_id_foreign` FOREIGN KEY (`groupe_id`) REFERENCES `groupes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `sujets`
--
ALTER TABLE `sujets`
  ADD CONSTRAINT `sujets_encadrant_id_foreign` FOREIGN KEY (`encadrant_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sujets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_groupe_id_foreign` FOREIGN KEY (`groupe_id`) REFERENCES `groupes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_invitation_groupe_id_foreign` FOREIGN KEY (`invitation_groupe_id`) REFERENCES `groupes` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
