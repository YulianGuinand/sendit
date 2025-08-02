## 🏠 **Page d’Aperçu (Overview)**

### 🔹 **1. Résumé rapide / Widgets principaux**

Affichés sous forme de **cartes / widgets** en haut de page :

- **📁 Transferts en cours** : Nombre de rafts encore actifs
- **📅 Expirations à venir** : Nombre de rafts qui expirent dans les 3 ou 7 jours
- **⬇️ Téléchargements ce mois-ci** : Nombre total de téléchargements
- **📊 Bande passante utilisée** : (optionnel) Mois en cours

➡️ _Chaque widget peut être cliquable pour ouvrir une vue filtrée correspondante._

---

### 🗂️ **2. Derniers transferts**

Un tableau synthétique avec les **5 à 10 derniers transferts**, affichant :

| Nom du raft      | Statut   | Date d’envoi | Expiration | Téléchargements |
| ---------------- | -------- | ------------ | ---------- | --------------- |
| Rapport_juin.pdf | ✅ Actif | 22/07/25     | 05/08/25   | 3               |

➡️ _Bouton :_ `Voir tous les transferts` → redirige vers la vue complète avec filtres

---

### 🚨 **3. Alertes / Actions à faire**

Liste rapide des éléments qui nécessitent une attention :

- 🔔 `3 rafts expirent dans les 2 prochains jours`
- 🔐 `1 raft sans mot de passe`
- 📥 `Nouveau téléchargement détecté sur "photos_mariage.zip"`

➡️ _Inclure des liens rapides pour :_ renouveler, supprimer, modifier un raft directement.

---

### ➕ **5. Créer un nouveau transfert (CTA rapide)**

Zone bien visible, bouton principal ou encadré :

`+ Nouveau transfert` → ouvre un mini-formulaire intégré ou redirige vers l’onglet d’envoi

---

### ⚙️ **6. Raccourcis utiles / Paramètres**

- 🎛️ Modifier les préférences d’expiration par défaut
- 🧑 Voir mon profil
- 🌐 Changer la langue / le thème

---

## ✨ Astuce de design UX/UI

- Utilise des **icônes claires**, des **couleurs pour différencier les statuts** (vert = actif, rouge = expiré…)
- La page overview doit **se charger vite**, donc tu peux précharger uniquement les dernières infos et chiffres clés
- Responsive : attention à bien adapter le layout sur mobile, avec des **widgets empilés** plutôt qu'en grille

---

### 📂 **1. Vue d’ensemble des transferts (rafts)**

#### **À afficher :**

- Liste des transferts récents (avec tri et filtres)

  - Nom du raft ou des fichiers
  - Date d’envoi
  - Statut (actif, expiré, supprimé, téléchargé, partiellement téléchargé)
  - Nombre de téléchargements
  - Date d’expiration
  - Taille totale

- Barre de recherche pour retrouver un fichier/raft spécifique

#### **Actions possibles :**

- Supprimer un raft
- Prolonger la durée d’expiration (si autorisé)
- Copier à nouveau le lien
- Voir ou masquer le mot de passe
- Télécharger à nouveau les fichiers
- Voir les logs ou l’historique de téléchargement (qui a téléchargé, quand – si tracking activé)

---

### **2. Gestion de la sécurité et des accès**

#### **À afficher :**

- Rafts protégés par mot de passe
- Rafts avec restrictions (téléchargement unique, expiration personnalisée)

#### **Actions possibles :**

- Modifier le mot de passe
- Activer/désactiver l’expiration après premier téléchargement
- Ajouter un mot de passe si non défini

---

### **3. Statistiques et insights**

#### **À afficher :**

- Nombre total de fichiers envoyés ce mois-ci
- Bande passante utilisée
- Fichiers les plus téléchargés
- Répartition par type de fichier (PDF, images, vidéos, etc.)
- Graphiques d’activité (uploads / downloads dans le temps)

---

### **4. Profil utilisateur / paramètres**

#### **À afficher :**

- Informations du compte (email, abonnement, etc.)
- Préférences par défaut (durée d’expiration, mot de passe, thème clair/sombre)

#### **Actions possibles :**

- Changer mot de passe
- Gérer les préférences d’envoi
- Passer à un compte pro (si modèle freemium)
- Choisir la langue, fuseau horaire, etc.

---

### **5. Envoi rapide / nouveau transfert**

#### **À intégrer dans le dashboard :**

- Formulaire de création de nouveau transfert intégré directement
- Glisser-déposer de fichiers
- Choix des options (expiration, mot de passe, email vs lien, message personnalisé)

---

### **6. Notifications et rappels**

#### **À afficher :**

- Alertes pour les transferts qui vont bientôt expirer
- Notifications de téléchargement par les destinataires
- Rappels pour renouveler ou supprimer les transferts

---
