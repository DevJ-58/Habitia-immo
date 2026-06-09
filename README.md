# Habitia Immobilier — Application web

Une application PHP/MySQL simple pour gérer un catalogue de biens immobiliers (vente, location), interface publique et panneau d'administration.

---

**Aperçu**

- **Stack** : PHP 7.4+ / MySQL / HTML5 / CSS3 / JavaScript
- **Environnement recommandé** : WAMP (Windows), MAMP (macOS) ou LAMP (Linux)
- **But** : site public (catalogue, contact) + administration (gestion des biens, commentaires, messages, comptes)

---

**Démo locale rapide**

1. Cloner le dépôt :

```bash
git clone https://github.com/DevJ-58/Habitia-immo.git
cd Habitia-immo
```

2. Copier le projet dans le répertoire de votre serveur local (ex : `C:/wamp64/www/`)

3. Importer la base de données (via phpMyAdmin ou MySQL CLI) :

```sql
-- depuis le dossier du projet
mysql -u root -p < database.sql
```

4. Configurer la connexion PDO dans `site_officiel/includes/init.php` et `catalogue/includes/charger_bien.php` si besoin (hôte, nom de base, utilisateur, mot de passe).

5. Démarrer WAMP/Apache & MySQL puis ouvrir :

- Site public : `http://localhost/APP_2/site_officiel/`
- Catalogue : `http://localhost/APP_2/catalogue/`
- Administration : `http://localhost/APP_2/admin/`

---

**Fichiers importants**

- [database.sql](database.sql) — script de création et d'insertions initiales pour la base.
- [site_officiel/index.php](site_officiel/index.php) — page d'entrée publique du site.
- [catalogue/index.php](catalogue/index.php) — catalogue public des biens.
- [admin/](admin/) — interface d'administration (login, gestion des biens, commentaires, messages).
- [uploads/](uploads/) — répertoire pour les photos; ignoré par `.gitignore`.

---

**Structure rapide**

- `site_officiel/` : page publique, formulaire contact, aperçu des biens.
- `catalogue/` : listing complet des biens, recherche et filtres.
- `admin/` : pages `biens.php`, `commentaires.php`, `compte.php`, `messages.php`, `login.php`, `logout.php`.
- `includes/` (plusieurs dossiers) : fichiers partagés, initialisation PDO, traitement des formulaires.

---

**Configuration recommandée (.env / constantes)**

Créez un fichier de configuration local (ou éditez les fichiers `includes/init.php`) :

```ini
DB_HOST=127.0.0.1
DB_NAME=agence_immo
DB_USER=root
DB_PASS=
UPLOADS_DIR=uploads/
```

Assurez-vous que le dossier `uploads/` est accessible en écriture par le serveur web.

---

**Base de données**

Le schéma principal est dans `database.sql` — il crée les tables `administrateur`, `bien`, `photo`, `commentaire`, `message_contact`.

Mot de passe admin par défaut (hash) : `admin@agence-immo.ci` / mot de passe à réinitialiser après import.

---

**Bonnes pratiques & sécurité**

- Ne pas pousser les fichiers contenant des secrets (`.env`) — ils sont listés dans `.gitignore`.
- Changez le mot de passe administrateur après l'import.
- Protégez le dossier `admin/` (SSL, htaccess, ou IP whitelist) en production.
- Validez et échappez toujours les entrées utilisateur (déjà utilisé `htmlspecialchars()` dans les vues).

---

**Contribution**

1. Forkez le projet
2. Créez une branche feature: `git checkout -b feat/ma-fonctionnalite`
3. Committez vos changements: `git commit -m "feat: description courte"`
4. Ouvrez une pull request

---

**Améliorations possibles**

- Ajouter tests unitaires / PHP Unit
- Mettre en place CI (GitHub Actions) pour lint et déploiement
- Ajouter système d'authentification plus robuste (ex : gestion des rôles)
- Interface d'upload d'images plus conviviale et génération de miniatures

---

**Contact / Auteur**

Pour toute question : contact@habitia-immobilier.ci

---

Merci d'avoir utilisé Habitia Immobilier — je peux ajouter des captures d'écran, un guide d'installation Windows détaillé, ou un workflow GitHub Actions si vous voulez. 
