# Cahier des Charges : Application de Gestion des Cotisations

Ce document définit les spécifications fonctionnelles et techniques pour l'application de gestion des cotisations au sein d'une classe.

## 1. Contexte et Objectif

L'objectif est de mettre en place une plateforme permettant de gérer et suivre de manière transparente les cotisations financières des apprenants d'une classe. La formation durant 10 mois, le système doit gérer deux grands types de cotisations :
- **Les cotisations hebdomadaires fixes** (récurrentes tout au long des 10 mois).
- **Les cotisations ponctuelles** (soumises à des règles spécifiques selon le type d'événement, comme les anniversaires ou les décès).

## 2. Acteurs du Système

1. **Gérant (Apprenant responsable)** : Administrateur au quotidien. Collecte les fonds, enregistre les paiements, gère les semaines et les événements, et relance les retardataires.
2. **Coach Superviseur** : Supervision globale. S'assure du bon déroulement de la collecte et de la transparence financière via des tableaux de bord (lecture seule et audit).
3. **Apprenants** : Contributeurs. Paient leurs cotisations et ont accès à leur historique et à leur avancement.

## 3. Fonctionnalités Spécifiques

### 3.1. Gestion des Cotisations Hebdomadaires (Gérant)
- Définir le montant fixe hebdomadaire.
- **Délai de paiement** : La date limite pour payer la cotisation de la semaine est fixée au **samedi à 00h00** (au plus tard). Au-delà, l'apprenant est marqué en retard.
- Suivre l'état de paiement semaine par semaine (environ 40 semaines sur 10 mois).
- **Ventilation automatique** : Lors d'un versement important, le système valide automatiquement les semaines consécutives non payées.

### 3.2. Gestion des Inscriptions
- **Flexibilité d'inscription** : L'ajout d'apprenants peut se faire via auto-inscription (formulaire), ajout manuel par le Gérant, ou via l'importation d'un fichier Excel/CSV.

### 3.3. Gestion des Cotisations Ponctuelles
Le système doit gérer des règles d'affaires spécifiques pour les événements ponctuels :
- **Anniversaires** : 
  - Ces cotisations sont collectées lors de la dernière semaine de chaque mois.
  - Le montant de la participation est **fixe** pour chaque apprenant.
- **Cas sociaux / Décès** : 
  - La campagne est ouverte pour un délai strict d'**une semaine** (7 jours).
  - Le montant de la participation n'est **pas fixe** (montant libre selon la volonté et les moyens de chaque apprenant).
- **Autres événements** (matériel, sorties...) : Possibilité de créer une campagne classique avec un montant défini et une date limite paramétrable.

### 3.4. Saisie des Paiements (Gérant)
- **Saisie Manuelle (Déclarative)** : Aucune intégration d'API externe n'est requise. Le gérant saisit manuellement le paiement après réception des fonds.
- Enregistrer un paiement d'un apprenant en ciblant précisément :
  - Soit des semaines de cotisation hebdomadaire.
  - Soit une cotisation d'anniversaire du mois en cours.
  - Soit un don libre pour un cas social (Décès).

### 3.5. Suivi et Tableaux de Bord
- **Avancement Hebdomadaire** : Tableau croisé (Apprenants vs Semaines) avec code couleur (Vert/Rouge).
- **Bilan Ponctuel** : Pour les anniversaires, vérifier que chacun a payé le montant fixe. Pour les décès, afficher le total collecté sans obligation d'atteindre un quota par personne.
- **Statistiques Globales** : Vue d'ensemble de la trésorerie.

### 3.6. Reprise des Données (Passifs)
- Le système doit gérer les **passifs**, c'est-à-dire permettre l'enregistrement et l'intégration des paiements, dettes et historiques antérieurs à la mise en place de l'application.

## 4. Phase de Modélisation

Cette phase consiste à traduire les besoins du cahier des charges en diagrammes techniques UML afin de préparer l'implémentation.

### 4.1. Diagramme des Cas d'Utilisation (Use Case)
Il définira visuellement les interactions de chaque acteur avec le système (ex: Le Gérant enregistre un paiement, le Coach consulte les statistiques, l'Apprenant voit son solde).

### 4.2. Diagramme de Classe
Modélisation des entités manipulées par le système (Apprenant, Campagne, Paiement) et stockées en session PHP (`$_SESSION`), illustrant leurs relations (ex: un apprenant effectue un paiement lié à une campagne).

### 4.3. Diagrammes de Séquence
Ils détailleront chronologiquement les interactions entre les acteurs et le système pour les processus les plus importants :
- **Séquence de création d'une campagne "Décès"** (avec le déclenchement de la limite d'une semaine).
- **Séquence d'enregistrement d'un paiement hebdomadaire** (avec la ventilation sur les semaines).
- **Séquence de gestion des anniversaires** (déclenchement à la dernière semaine du mois).
- **Séquences de Notification** : 
  - Notification de création de nouveaux événements (alerte aux apprenants).
  - Détection et notification de retard de cotisation.
  - Envoi des relances de cotisation (automatique ou par le gérant).

### 4.4. Maquettes et Prototypes par Acteur
Conception visuelle des interfaces clés (HTML/CSS) pour chaque profil : 
- **Gérant** : Tableau de bord croisé interactif (gestion des semaines) et interface de saisie de paiement.
- **Coach Superviseur** : Tableau de bord global (statistiques de recouvrement, audit en lecture seule).
- **Apprenant** : Espace personnel (statut de ses propres cotisations, historique des paiements, notifications).

## 5. Contraintes Techniques

- **Design et Ergonomie** : L'application doit être conçue selon l'approche **Mobile First** (interface optimisée pour smartphone avant d'être adaptée aux écrans plus larges).
- **Environnement et Technologies** : Application Web utilisant le langage **PHP**.
- **Architecture MVC Spécifique** : Développée sans framework (Vanilla PHP) avec un point d'entrée unique et adaptée pour la session :
  - **`public/`** : Point d'entrée de l'application (Front Controller `index.php`) et assets (CSS, JS, images).
  - **`app/core/`** : Composants système (Routeur simple, et un `SessionManager` pour sécuriser et abstraire les appels à `$_SESSION`).
  - **`app/models/`** : Entités et logique d'accès aux données (ex: `ApprenantModel`). Ils lisent et écrivent exclusivement dans les tableaux de la session.
  - **`app/controllers/`** : Logique métier et aiguillage selon l'acteur (ex: `GerantController`, `AuthController`).
  - **`app/views/`** : Templates d'affichage organisés par profil (`/gerant`, `/apprenant`, `/coach`) avec un gabarit (`layout`) partagé.
- **Stockage des Données** : Pas de base de données (MySQL, etc.). Toutes les données (utilisateurs, cotisations, paiements) doivent être **stockées de manière persistante dans la session PHP** (`$_SESSION`).
- **Sécurité** : 
  - Contrôle d'accès strict (Authentification et Autorisation) selon les rôles (Gérant, Coach, Apprenant).
  - Sécurisation contre les failles Web (ex: failles XSS via l'échappement des affichages `htmlspecialchars`, protection CSRF).
  - Validation robuste de toutes les données entrées dans les formulaires (côté serveur).
- **Logique Métier** : 
  - Clôture automatique des campagnes "Décès" après 7 jours.
  - Programmation des campagnes "Anniversaire" uniquement sur la dernière semaine du mois.

### 5.1. Structure des URLs (Routing)
Le routage (via le Front Controller `index.php`) adoptera des URLs propres selon le modèle de nommage suivant : `/{acteur}/{ressource}/{action}`.
- **Authentification** : 
  - `/login` : Formulaire de connexion (GET) et traitement (POST).
  - `/logout` : Déconnexion (GET).
- **Gérant** : 
  - `/gerant/dashboard` : Vue principale et suivi croisé des cotisations.
  - `/gerant/paiements/create` : Saisie d'un paiement.
  - `/gerant/campagnes/create` : Création d'une cotisation ponctuelle.
  - `/gerant/apprenants` : Gestion (CRUD) de la classe.
- **Apprenant** : 
  - `/apprenant/dashboard` : Espace personnel, historique et alertes.
- **Coach Superviseur** : 
  - `/coach/dashboard` : Statistiques globales et audit (lecture seule).

## 6. Stratégie de Versionning (Git)
Pour assurer un suivi rigoureux du code et faciliter les évolutions, le projet utilisera Git avec la stratégie de branches suivante :
- **`main`** (ou `master`) : Branche de production. Ne contient que du code testé, stable et validé.
- **`develop`** : Branche principale de développement où toutes les fonctionnalités sont intégrées et testées ensemble avant la mise en production.
- **`feature/*`** (ex: `feature/login`, `feature/paiement-hebdo`) : Branches dédiées pour chaque nouvelle fonctionnalité. Une fois terminée, la branche est fusionnée (merge) dans `develop`.
- **Conventions de Commits** : Utilisation de messages clairs et structurés pour décrire les changements (ex: `feat: ajout du tableau de bord`, `fix: correction ventilation paiement`).

## 7. Gestion de Projet (Approche en Cascade / Waterfall)
Le développement suivra une méthode séquentielle en cascade modifiée. Les phases d'analyse globale et de tests globaux sont retirées. Le projet s'articule autour des phases suivantes :

1. **Phase 1 : Conception et Modélisation** (Diagrammes UML et architecture).
2. **Phase 2 : Maquettage** (Prototypage UI/UX des vues HTML/CSS).
3. **Phase 3 : Réalisation Globale (découpée en Incréments Fonctionnels)** : Développement de tout le code PHP MVC.
4. **Phase 4 : Déploiement Final** (Fusion sur la branche `main` et livraison du projet).

**Découpage de la Phase 3 (Incréments par Acteur) :**
- **Incrément 1 : Acteur Gérant** (Socle MVC, Authentification globale, Paramétrage des cotisations hebdos/ponctuelles, Saisie des paiements, Ventilation, Tableau de bord croisé).
- **Incrément 2 : Acteur Apprenant** (Espace personnel, Historique des cotisations, Suivi des retards, Notifications).
- **Incrément 3 : Acteur Coach Superviseur** (Tableau de bord global, Audit des recettes, Statistiques).

**Planification (Deadlines) :**
- *Phase 1 (Conception/Modélisation) et Phase 2 (Maquettage)* : Au plus tard le 11/07 à 20h00
- *Phase 3 - Livraison Incrément 1 (Acteur Gérant)* : 13/07 à 04h00 du matin
- *Phase 3 - Livraisons Incréments 2 et 3 (Apprenant / Coach)* : Dans le courant de la semaine du 13/07
- *Phase 4 - Déploiement Final* : Dans le courant de la semaine du 13/07
