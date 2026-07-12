# CotiPro - Plateforme de Gestion des Cotisations (Prototype Frontend Statique)

Ce projet est un prototype d'interface utilisateur en pur HTML/CSS pour une application de gestion des cotisations au sein d'une classe. L'interface a été conçue en **Mobile First** et optimisée pour tous les formats d'écran.

## 🚀 Déploiement Statique
Ce prototype est prêt à être hébergé directement sur **GitHub Pages** (ou tout autre hébergeur de fichiers statiques) à partir de la branche `frontend-static`.

- **Page d'entrée (Landing)** : [index.html](index.html) (Page de Connexion)

---

## 🎨 Vues et Profils Intégrés

### 1. Page de Connexion ([index.html](index.html))
- Interface moderne avec effets de flou d'arrière-plan (glassmorphism) et sélections interactives.
- **Raccourcis de connexion rapide** : Des boutons permettent de pré-remplir instantanément les identifiants pour les trois profils de test (Apprenant, Gérant, Coach) et redirigent vers le tableau de bord correspondant lors du clic sur le bouton de connexion.

### 2. Espace Gérant ([gerant.html](gerant.html))
Le responsable de classe accède à un tableau de bord complet avec quatre onglets dynamiques :
- **Aperçu Général** : Statistiques de la caisse, des retards de paiement cumulés, et journal d'activités en temps réel.
- **Annuaire des Apprenants** : Liste de la classe avec indicateurs d'état de paiement, filtre de recherche par nom, et possibilité d'ajouter des apprenants via un modal.
- **Saisie de Versement** : Formulaire interactif avec **simulateur de ventilation automatique** qui répartit le montant sur les semaines de retard de l'apprenant sélectionné, avec enregistrement simulé dans la session.
- **Gestion des Campagnes** : Suivi des collectes ponctuelles actives (décès, anniversaires) et archives des anciennes campagnes.

### 3. Espace Apprenant ([apprenant.html](apprenant.html))
L'élève suit sa situation personnelle :
- **État du compte** : Un bloc d'alerte affiche visuellement l'état financier (Vert "À jour" / Rouge "En retard").
- **Simulateur d'état** : Un interrupteur dans le menu permet de basculer instantanément l'interface entre l'état "À jour" et l'état "En retard" pour observer les changements de design.
- **Progression Annuelle** : Représentation visuelle de l'avancement des cotisations sous forme de blocs de semaines interactifs au survol.
- **Justificatifs** : Accès complet à l'historique avec possibilité d'ouvrir un reçu de paiement imprimable sous forme de facture.

### 4. Espace Coach Superviseur ([coach.html](coach.html))
Le superviseur accède à une interface d'audit exclusive en **lecture seule** :
- **Indicateurs financiers** : Trésorerie globale, taux de recouvrement de la classe, pourcentage de retardataires.
- **Visualisations graphiques** : Graphique d'évolution mensuelle en SVG et diagramme circulaire de ventilation par type.
- **Audit de ventilation** : Visualisation globale de l'allocation des fonds par étudiant avec rapports détaillés sans aucune action de modification.

---

## 🛠️ Technologies Utilisées
- **HTML5** sémantique.
- **Tailwind CSS** (via CDN de développement) pour l'intégration responsive.
- **FontAwesome v6** pour les icônes d'interface.
- **Vanilla JavaScript (ES6)** pour toute l'interactivité du prototype sans dépendance lourde (simulations, onglets, filtres et modals).

---

## 📂 Structure des Fichiers
```text
├── index.html            # Page de connexion
├── gerant.html           # Tableau de bord Gérant
├── apprenant.html        # Espace Apprenant
├── coach.html            # Espace Coach
├── README.md             # Guide d'utilisation et de déploiement
└── docs/
    └── uml/              # Diagrammes de modélisation UML
```
