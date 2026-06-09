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
  <link rel="icon" href="../site_officiel/assets/habitia.PNG" type="image/png" />


</head>
<body>
<nav id="navbar">
  <div class="container nav-inner">
    <a href="../site_officiel/index.php" class="nav-logo">
      <img src="../site_officiel/assets/habitia.PNG"
           alt="Habitia Immobilier"
           style="height:48px; width:auto; display:block;" />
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
  <div class="modal-box" role="dialog" aria-modal="true">
    <button type="button" class="modal-close" onclick="fermerModal()">×</button>

    <div class="modal-body">

      <!-- Gauche : galerie -->
      <div class="modal-gallery">
        <div class="modal-main-photo" id="modal-main-photo"></div>
        <div class="modal-thumbnails" id="modal-thumbnails"></div>
      </div>

      <!-- Droite : header fixe + onglets scrollables -->
      <div class="modal-right-col">

        <!-- Header fixe : méta, titre, prix -->
        <div class="modal-right-header">
          <div class="modal-meta">
            <span class="badge badge-type" id="modal-type"></span>
            <span class="status-badge" id="modal-statut"></span>
          </div>
          <h2 id="modal-bien-title"></h2>
          <p class="modal-localisation" id="modal-localisation"></p>
          <div class="modal-prix-bloc">
            <span class="modal-prix-label">PRIX</span>
            <p class="modal-prix" id="modal-prix"></p>
          </div>
        </div>

        <!-- Onglets -->
        <div class="modal-tabs">
          <button class="modal-tab active" data-tab="details">Détails</button>
          <button class="modal-tab" data-tab="visite">Réserver une visite</button>
          <button class="modal-tab" data-tab="commentaires">Commentaires</button>
        </div>

        <!-- Onglet Détails -->
        <div class="modal-tab-panel active" id="tab-details">
          <p class="modal-description" id="modal-description"></p>
          <a id="modal-whatsapp" class="btn whatsapp-btn" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" width="18" height="18" style="fill:white;flex-shrink:0"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Contacter sur WhatsApp
          </a>
        </div>

        <!-- Onglet Réservation -->
        <div class="modal-tab-panel" id="tab-visite">
          <form id="form-reservation" novalidate>
            <input type="hidden" name="bien_id" id="resa-bien-id"/>
            <div class="resa-row">
              <div class="resa-field">
                <label for="resa-nom">Nom complet *</label>
                <input type="text" id="resa-nom" name="nom" placeholder="Kouadio Fréjus" required/>
              </div>
              <div class="resa-field">
                <label for="resa-tel">Téléphone *</label>
                <input type="tel" id="resa-tel" name="telephone" placeholder="+225 07 00 00 00" required/>
              </div>
            </div>
            <div class="resa-row">
              <div class="resa-field">
                <label for="resa-email">Email *</label>
                <input type="email" id="resa-email" name="email" placeholder="vous@email.com" required/>
              </div>
              <div class="resa-field">
                <label for="resa-date">Date souhaitée *</label>
                <input type="date" id="resa-date" name="date_visite" required/>
              </div>
            </div>
            <div class="resa-field">
              <label for="resa-message">Message (optionnel)</label>
              <textarea id="resa-message" name="message" rows="3" placeholder="Précisez vos disponibilités…"></textarea>
            </div>
            <div id="resa-feedback" class="comment-feedback"></div>
            <button type="submit" class="btn btn-primary resa-submit">
              Confirmer la demande de visite
            </button>
          </form>
        </div>

        <!-- Onglet Commentaires -->
        <div class="modal-tab-panel" id="tab-commentaires">
          <div id="modal-comments-list" class="comment-list"></div>
          <form id="comment-form" class="comment-form" novalidate>
            <input type="hidden" name="bien_id" id="comment-bien-id"/>
            <div class="resa-field">
              <label for="comment-nom">Votre nom</label>
              <input type="text" id="comment-nom" name="nom_visiteur" required/>
            </div>
            <div class="resa-field">
              <label for="comment-message">Votre message</label>
              <textarea id="comment-message" name="message" rows="3" required></textarea>
            </div>
            <div id="comment-feedback" class="comment-feedback"></div>
            <button type="submit" class="btn btn-primary" style="font-size:.82rem;padding:.6rem 1.2rem;align-self:flex-start;">
              Envoyer
            </button>
          </form>
        </div>

      </div>
    </div>
  </div>
</div>

<div class="lightbox-overlay" id="lightbox-overlay">
  <button class="lightbox-close" onclick="document.getElementById('lightbox-overlay').classList.remove('open')">×</button>
  <button class="lightbox-nav lightbox-prev" id="lb-prev">‹</button>
  <img class="lightbox-img" id="lightbox-img" src="" alt=""/>
  <button class="lightbox-nav lightbox-next" id="lb-next">›</button>
  <span class="lightbox-counter" id="lb-counter"></span>
</div>

<script src="assets/js/catalogue.js"></script>
</body>
</html>
