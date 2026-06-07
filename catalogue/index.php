<?php
require_once __DIR__ . '/../connexion.php';

$filters = [
    'type_bien'     => $_GET['type_bien'] ?? '',
    'localisation'  => $_GET['localisation'] ?? '',
    'statut_filtre' => $_GET['statut_filtre'] ?? '',
    'prix_range'    => $_GET['prix_range'] ?? '',
];

$conditions = [];
$params = [];

if ($filters['type_bien'] !== '') {
    $conditions[] = 'type_bien = :type_bien';
    $params[':type_bien'] = $filters['type_bien'];
}

if ($filters['localisation'] !== '') {
    $conditions[] = 'localisation = :localisation';
    $params[':localisation'] = $filters['localisation'];
}

if ($filters['statut_filtre'] !== '') {
    $conditions[] = 'statut = :statut_filtre';
    $params[':statut_filtre'] = $filters['statut_filtre'];
} else {
    $conditions[] = "statut = 'disponible'";
}

$prixMin = isset($_GET['prix_min']) ? (float) $_GET['prix_min'] : null;
$prixMax = isset($_GET['prix_max']) ? (float) $_GET['prix_max'] : null;

if ($prixMin === null && $prixMax === null && !empty($filters['prix_range'])) {
    switch ($filters['prix_range']) {
        case '0-50000000':
            $prixMin = 0;
            $prixMax = 50000000;
            break;
        case '50000001-100000000':
            $prixMin = 50000001;
            $prixMax = 100000000;
            break;
        case '100000001-200000000':
            $prixMin = 100000001;
            $prixMax = 200000000;
            break;
        case '200000001-9999999999':
            $prixMin = 200000001;
            $prixMax = 9999999999;
            break;
    }
}

if ($prixMin !== null && $prixMax !== null) {
    $conditions[] = 'prix BETWEEN :prix_min AND :prix_max';
    $params[':prix_min'] = $prixMin;
    $params[':prix_max'] = $prixMax;
}

$query = 'SELECT bien.*, (SELECT chemin_fichier FROM photo WHERE bien_id = bien.id ORDER BY ordre ASC LIMIT 1) AS photo_principale FROM bien';
if (!empty($conditions)) {
    $query .= ' WHERE ' . implode(' AND ', $conditions);
}
$query .= ' ORDER BY bien.id DESC';

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$biens = $stmt->fetchAll();

$typeStmt = $pdo->prepare("SELECT DISTINCT type_bien FROM bien WHERE type_bien IS NOT NULL AND type_bien <> '' ORDER BY type_bien");
$typeStmt->execute();
$types = $typeStmt->fetchAll(PDO::FETCH_COLUMN);

$localisationStmt = $pdo->prepare("SELECT DISTINCT localisation FROM bien WHERE localisation IS NOT NULL AND localisation <> '' ORDER BY localisation");
$localisationStmt->execute();
$localisations = $localisationStmt->fetchAll(PDO::FETCH_COLUMN);

function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function formatPrice($price) {
    return number_format((float) $price, 0, ',', ' ') . ' FCFA';
}

function statusClass($statut) {
    $class = 'status-badge';
    if ($statut === 'disponible') {
        $class .= ' status-disponible';
    } elseif ($statut === 'vendu') {
        $class .= ' status-vendu';
    } elseif ($statut === 'loue') {
        $class .= ' status-loue';
    }
    return $class;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Catalogue Habitia Immobilier — Trouvez votre bien disponible." />
  <title>Catalogue — Habitia Immobilier</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/catalogue.css" />
</head>
<body>
<nav id="navbar">
  <div class="container nav-inner">
    <a href="../site_officiel/index.php" class="nav-logo">
      <div class="nav-logo-icon">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M3 9.5L12 2l9 7.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z" />
          <path d="M9 21V12h6v9" fill="rgba(255,255,255,0.3)" />
        </svg>
      </div>
      Habitia Immobilier
    </a>

    <div class="nav-actions">
      <a href="../site_officiel/index.php" class="btn btn-glass">← Retour au site</a>
    </div>
  </div>
</nav>

<main class="catalogue-layout">

  <!-- SIDEBAR GAUCHE : recherche + filtres -->
  <aside class="catalogue-sidebar" id="catalogue-sidebar">

    <div class="sidebar-search">
      <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
      </svg>
      <input type="text" id="search-input" placeholder="Rechercher un bien…" autocomplete="off" />
    </div>

    <form method="get" id="filter-form">

      <div class="sidebar-section">
        <h4 class="sidebar-section-title">Type de bien</h4>
        <select name="type_bien" class="sidebar-select">
          <option value="">Tous les types</option>
          <?php foreach ($types as $type): ?>
            <option value="<?= escape($type) ?>" <?= $filters['type_bien'] === $type ? 'selected' : '' ?>><?= escape($type) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="sidebar-section">
        <h4 class="sidebar-section-title">Localisation</h4>
        <select name="localisation" class="sidebar-select">
          <option value="">Toutes les localisations</option>
          <?php foreach ($localisations as $localisation): ?>
            <option value="<?= escape($localisation) ?>" <?= $filters['localisation'] === $localisation ? 'selected' : '' ?>><?= escape($localisation) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="sidebar-section">
        <h4 class="sidebar-section-title">Statut</h4>
        <div class="sidebar-radio-group">
          <label class="sidebar-radio">
            <input type="radio" name="statut_filtre" value="" <?= $filters['statut_filtre'] === '' ? 'checked' : '' ?> />
            <span>Tous</span>
          </label>
          <label class="sidebar-radio">
            <input type="radio" name="statut_filtre" value="disponible" <?= $filters['statut_filtre'] === 'disponible' ? 'checked' : '' ?> />
            <span>Disponible</span>
          </label>
          <label class="sidebar-radio">
            <input type="radio" name="statut_filtre" value="vendu" <?= $filters['statut_filtre'] === 'vendu' ? 'checked' : '' ?> />
            <span>Vendu</span>
          </label>
          <label class="sidebar-radio">
            <input type="radio" name="statut_filtre" value="loue" <?= $filters['statut_filtre'] === 'loue' ? 'checked' : '' ?> />
            <span>Loué</span>
          </label>
        </div>
      </div>

      <div class="sidebar-section">
        <h4 class="sidebar-section-title">Fourchette de prix</h4>
        <select name="prix_range" class="sidebar-select">
          <option value="">Toutes les tranches</option>
          <option value="0-50000000" <?= $filters['prix_range'] === '0-50000000' ? 'selected' : '' ?>>0 – 50 000 000 FCFA</option>
          <option value="50000001-100000000" <?= $filters['prix_range'] === '50000001-100000000' ? 'selected' : '' ?>>50M – 100M FCFA</option>
          <option value="100000001-200000000" <?= $filters['prix_range'] === '100000001-200000000' ? 'selected' : '' ?>>100M – 200M FCFA</option>
          <option value="200000001-9999999999" <?= $filters['prix_range'] === '200000001-9999999999' ? 'selected' : '' ?>>200M+ FCFA</option>
        </select>
      </div>

      <div class="sidebar-actions">
        <button type="submit" class="btn btn-primary sidebar-btn">Filtrer</button>
        <a href="index.php" class="btn btn-outline sidebar-btn">Réinitialiser</a>
      </div>

    </form>
  </aside>

  <!-- CENTRE : header page + grille biens -->
  <section class="catalogue-center">
    <div class="catalogue-center-header">
      <div>
        <span class="badge">Catalogue</span>
        <h1 class="page-title">Nos biens disponibles</h1>
        <p class="page-subtitle">Trouvez le bien idéal parmi notre sélection actualisée.</p>
      </div>
      <!-- Bouton toggle sidebar sur mobile -->
      <button class="btn btn-glass sidebar-toggle-btn" id="sidebar-toggle-btn" type="button">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
          <path d="M4 6h16M4 12h10M4 18h7"/>
        </svg>
        Filtres
      </button>
    </div>

    <div class="biens-grid" id="biens-grid">
      <?php if (!empty($biens)): ?>
        <?php foreach ($biens as $bien): ?>
          <?php $statutClass = statusClass($bien['statut'] ?? ''); ?>
          <article class="bien-card" onclick="ouvrirModal(<?= (int) $bien['id'] ?>)" role="button" tabindex="0" data-titre="<?= escape(strtolower($bien['titre'] ?? '')) ?>">
            <?php if (!empty($bien['photo_principale'])): ?>
              <div class="bien-card-image">
                <img src="../uploads/<?= escape($bien['photo_principale']) ?>" alt="<?= escape($bien['titre'] ?? '') ?>" loading="lazy" />
              </div>
            <?php else: ?>
              <div class="bien-placeholder">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="36" height="36">
                  <path d="M3 9.5L12 2l9 7.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                </svg>
              </div>
            <?php endif; ?>
            <div class="bien-card-body">
              <span class="badge badge-type"><?= escape($bien['type_bien'] ?? '') ?></span>
              <h2 class="bien-title"><?= escape($bien['titre'] ?? '') ?></h2>
              <p class="bien-location"><?= escape($bien['localisation'] ?? '') ?></p>
              <p class="bien-price"><?= formatPrice($bien['prix'] ?? 0) ?></p>
              <span class="<?= $statutClass ?>"><?= ucfirst(escape($bien['statut'] ?? '')) ?></span>
            </div>
          </article>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty-state">
          <p>Aucun bien ne correspond à ces critères.</p>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- DROITE : barre de scroll flottante -->
  <div class="scroll-track" id="scroll-track" aria-hidden="true">
    <div class="scroll-thumb" id="scroll-thumb"></div>
  </div>

</main>

<div id="modal-bien" class="modal-overlay hidden" aria-hidden="true">
  <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="modal-bien-title">
    <button type="button" class="modal-close" aria-label="Fermer la fenêtre" onclick="fermerModal()">×</button>
    <div class="modal-body">
      <div class="modal-gallery">
        <div class="modal-main-photo" id="modal-main-photo"></div>
        <div class="modal-thumbnails" id="modal-thumbnails"></div>
      </div>
      <div class="modal-details">
        <div class="modal-meta">
          <span class="badge badge-type" id="modal-type"></span>
          <span class="status-badge" id="modal-statut"></span>
        </div>
        <h2 id="modal-bien-title"></h2>
        <p class="modal-localisation" id="modal-localisation"></p>
        <p class="modal-prix" id="modal-prix"></p>
        <p class="modal-description" id="modal-description"></p>
        <a id="modal-whatsapp" class="btn whatsapp-btn" target="_blank" rel="noopener">Contacter sur WhatsApp</a>
      </div>
      <section class="modal-comments">
        <h3>Commentaires</h3>
        <div id="modal-comments-list" class="comment-list"></div>
        <form id="comment-form" class="comment-form" novalidate>
          <input type="hidden" name="bien_id" id="comment-bien-id" />
          <div class="form-row">
            <label class="form-group">
              <span>Votre nom</span>
              <input type="text" name="nom_visiteur" id="comment-nom" required />
            </label>
          </div>
          <div class="form-group">
            <span>Votre message</span>
            <textarea name="message" id="comment-message" rows="4" required></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Envoyer le commentaire</button>
          <div id="comment-feedback" class="comment-feedback"></div>
        </form>
      </section>
    </div>
  </div>
</div>

<script src="assets/js/catalogue.js"></script>
</body>
</html>
